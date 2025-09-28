<?php

namespace Modules\Payments\Listeners;

use Modules\Payments\Events\PaymentSuccessful;
// use Illuminate\Contracts\Queue\ShouldQueue;
use Modules\Marketplace\Jobs\InstallPluginJob;

class InstallPluginAferPurchase
{
    /**
     * Create the event listener.
     */
    public function __construct() {}

    /**
     * Handle the event.
     */
    public function handle(PaymentSuccessful $event): void {
          InstallPluginJob::dispatch($event->payment->plugin_id, $event->payment->user_id);
    }
}
