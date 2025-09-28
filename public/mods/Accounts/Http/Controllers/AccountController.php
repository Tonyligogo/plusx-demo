<?php

namespace Modules\Accounts\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Accounts\Models\Account;
use Illuminate\Support\Facades\Auth;
use App\Models\Tenant;

class AccountController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Get tenant_id using multiple fallback methods
        $tenantId = $this->getTenantId();
        
        if (!$tenantId) {
            abort(403, 'No tenant context found');
        }

        $accounts = Account::where('tenant_id', $tenantId)->get();
        return view('accounts::accounts.index', compact('accounts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('accounts::accounts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Get tenant_id using multiple fallback methods
        $tenantId = $this->getTenantId();

        logger()->info('Account creation debug', [
            'host' => request()->getHost(),
            'tenant_helper' => tenant()?->id,
            'session_tenant' => session('current_tenant_id'),
            'detected_tenant' => $tenantId,
            'user' => auth()->id(),
            'user_tenant' => auth()->user()?->tenant_id,
        ]);

        if (!$tenantId) {
            return back()->withErrors(['error' => 'No tenant context found. Please login properly.']);
        }

        $validated = $request->validate([
            'account_code' => 'required|string|max:50|unique:accounts,account_code,NULL,id,tenant_id,' . $tenantId,
            'account_name' => 'required|string|max:255',
            'account_type' => 'required|string',
            'account_subtype' => 'nullable|string',
            'description' => 'nullable|string',
            'normal_balance' => 'required|in:debit,credit',
            'is_active' => 'boolean',
        ]);

        // Ensure tenant_id is set
        $validated['tenant_id'] = $tenantId;

        Account::create($validated);

        return redirect()
            ->route('accounts.accounts.index')
            ->with('success', 'Account created successfully!');
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        $tenantId = $this->getTenantId();
        $account = Account::where('tenant_id', $tenantId)->findOrFail($id);
        return view('accounts::accounts.show', compact('account'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $tenantId = $this->getTenantId();
        $account = Account::where('tenant_id', $tenantId)->findOrFail($id);
        return view('accounts::accounts.edit', compact('account'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $tenantId = $this->getTenantId();
        $account = Account::where('tenant_id', $tenantId)->findOrFail($id);

        $validated = $request->validate([
            'account_code' => 'required|string|max:50|unique:accounts,account_code,' . $account->id . ',id,tenant_id,' . $tenantId,
            'account_name' => 'required|string|max:255',
            'account_type' => 'required|string',
            'account_subtype' => 'nullable|string',
            'description' => 'nullable|string',
            'normal_balance' => 'required|in:debit,credit',
            'is_active' => 'boolean',
        ]);

        $account->update($validated);

        return redirect()
            ->route('accounts.accounts.index')
            ->with('success', 'Account updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $tenantId = $this->getTenantId();
        $account = Account::where('tenant_id', $tenantId)->findOrFail($id);
        $account->delete();

        return redirect()
            ->route('accounts.accounts.index')
            ->with('success', 'Account deleted successfully!');
    }

    /**
     * Get tenant ID using multiple fallback methods
     */
    private function getTenantId()
    {
        // Method 1: Try the tenant() helper (works when middleware is properly initialized)
        if (tenant() && tenant()->id) {
            return tenant()->id;
        }

        // Method 2: Try session data
        if (session('current_tenant_id')) {
            return session('current_tenant_id');
        }

        // Method 3: Try to detect from current domain
        $currentDomain = request()->getHost();
        
        // Remove port if present (dobo.localhost:8000 -> dobo.localhost)
        $currentDomain = explode(':', $currentDomain)[0];
        
        // Check if it's a tenant subdomain
        if ($currentDomain && $currentDomain !== 'localhost' && !str_ends_with($currentDomain, '.localhost')) {
            // Extract subdomain (dobo.localhost -> dobo)
            $subdomain = explode('.', $currentDomain)[0];
        } else {
            // For localhost development, the domain might be just "dobo" or "dobo.localhost"
            $subdomain = $currentDomain === 'dobo.localhost' ? 'dobo' : 
                        (str_contains($currentDomain, '.localhost') ? explode('.', $currentDomain)[0] : $currentDomain);
        }

        if ($subdomain) {
            $tenant = Tenant::whereHas('domains', function ($q) use ($subdomain, $currentDomain) {
                $q->where('domain', $subdomain)
                  ->orWhere('domain', $currentDomain);
            })->first();

            if ($tenant) {
                // Store in session for future requests
                session(['current_tenant_id' => $tenant->id]);
                return $tenant->id;
            }
        }

        // Method 4: Try to get from authenticated user's tenant relationships
        if (auth()->check()) {
            $tenantUser = \App\Models\TenantUser::where('user_id', auth()->id())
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