<?php

namespace Modules\Payments\Http\Controllers;

use Illuminate\Routing\Controller;
use Modules\Marketplace\Models\PluginMetadata;
use Modules\Payments\Events\PaymentSuccessful;
use Modules\Payments\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CheckoutController extends Controller
{
    public function show(PluginMetadata $plugin)
    {
        return view('payments::checkout', compact('plugin'));
    }

    public function process(PluginMetadata $plugin)
    {

        if ($plugin->pricing_type === 'free') {
            return back()->withErrors('This plugin is free and does not require payment.');
        }
        
        if (Payment::where('user_id', auth()->id())
                   ->where('plugin_id', $plugin->id)
                   ->where('status', 'paid')
                   ->exists()) {
            return back()->withErrors('You already purchased this plugin.');
        }

        DB::beginTransaction();
        try {
            // TODO: Replace with real payment gateway integration
            $payment = Payment::create([
                'user_id' => auth()->id(),
                'plugin_id' => $plugin->id,
                'pricing_type' => $plugin->pricing_type,
                'amount' => $plugin->price,
                'currency' => $plugin->currency,
                'status' => 'paid',
                'transaction_id' => 'TX-' . uniqid(),
            ]);
    
            DB::commit();
    
            event(new PaymentSuccessful($payment));
    
            return redirect()
                ->route('my-apps.index')
                ->with('success', 'Payment successful! Your plugin is being installed.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Payment failed for plugin ID ' . $plugin->id . ': ' . $e->getMessage());
    
            return back()->withErrors('Payment processing failed. Please try again.');
        }
    }
}
