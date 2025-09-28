<?php

namespace Modules\Journals\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\Journals\Models\JournalEntry;
use App\Models\Tenant;
use App\Models\TenantUser;

class JournalsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tenantId = $this->getTenantId();

        if (!$tenantId) {
            abort(403, 'No tenant context found');
        }

        $journals = JournalEntry::where('tenant_id', $tenantId)->latest()->paginate(20);

        return view('journals::journals.index', compact('journals'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('journals::journals.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $tenantId = $this->getTenantId();

        if (!$tenantId) {
            return back()->withErrors(['error' => 'No tenant context found. Please login properly.']);
        }

        $validated = $request->validate([
            'entry_date'  => 'required|date',
            'description' => 'nullable|string|max:255',
            'reference'   => 'nullable|string|max:100',
        ]);

        $journal = JournalEntry::create([
            'tenant_id'   => $tenantId,
            'user_id'     => Auth::id(),
            'entry_date'  => $validated['entry_date'],
            'description' => $validated['description'] ?? null,
            'reference'   => $validated['reference'] ?? null,
            'status'      => 'draft',
        ]);

        return redirect()->route('journals.journals.show', $journal->id)
            ->with('success', 'Journal entry created successfully.');
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        $tenantId = $this->getTenantId();
        $journal = JournalEntry::where('tenant_id', $tenantId)->findOrFail($id);

        return view('journals::journals.show', compact('journal'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $tenantId = $this->getTenantId();
        $journal = JournalEntry::where('tenant_id', $tenantId)->findOrFail($id);

        return view('journals::journals.edit', compact('journal'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $tenantId = $this->getTenantId();
        $journal = JournalEntry::where('tenant_id', $tenantId)->findOrFail($id);

        $validated = $request->validate([
            'entry_date'  => 'required|date',
            'description' => 'nullable|string|max:255',
            'reference'   => 'nullable|string|max:100',
            'status'      => 'required|in:draft,posted,archived',
        ]);

        $journal->update($validated);

        return redirect()->route('journals.journals.show', $journal->id)
            ->with('success', 'Journal entry updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $tenantId = $this->getTenantId();
        $journal = JournalEntry::where('tenant_id', $tenantId)->findOrFail($id);

        $journal->delete();

        return redirect()->route('journals.journals.index')
            ->with('success', 'Journal entry deleted successfully.');
    }

    /**
     * Get tenant ID using multiple fallback methods
     */
    private function getTenantId()
    {
        // Method 1: Try tenant() helper
        if (tenant() && tenant()->id) {
            return tenant()->id;
        }

        // Method 2: Try session
        if (session('current_tenant_id')) {
            return session('current_tenant_id');
        }

        // Method 3: Domain/subdomain detection
        $currentDomain = request()->getHost();
        $currentDomain = explode(':', $currentDomain)[0]; // remove port

        if ($currentDomain && $currentDomain !== 'localhost' && !str_ends_with($currentDomain, '.localhost')) {
            $subdomain = explode('.', $currentDomain)[0];
        } else {
            $subdomain = $currentDomain === 'dobo.localhost' ? 'dobo' : 
                        (str_contains($currentDomain, '.localhost') ? explode('.', $currentDomain)[0] : $currentDomain);
        }

        if ($subdomain) {
            $tenant = Tenant::whereHas('domains', function ($q) use ($subdomain, $currentDomain) {
                $q->where('domain', $subdomain)
                  ->orWhere('domain', $currentDomain);
            })->first();

            if ($tenant) {
                session(['current_tenant_id' => $tenant->id]);
                return $tenant->id;
            }
        }

        // Method 4: Fallback to TenantUser pivot
        if (auth()->check()) {
            $tenantUser = TenantUser::where('user_id', auth()->id())
                ->where('status', 'active')
                ->first();

            if ($tenantUser) {
                session(['current_tenant_id' => $tenantUser->tenant_id]);
                return $tenantUser->tenant_id;
            }
        }

        return null;
    }
}
