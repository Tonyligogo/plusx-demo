<?php

namespace Modules\Payments\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Modules\Payments\Models\Payment;

class PaymentSuccessful
{
    use Dispatchable;
    
    public Payment $payment;

    public function __construct(Payment $payment)
    {
        $this->payment = $payment;
    }
}
