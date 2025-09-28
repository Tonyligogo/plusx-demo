<?php

namespace Modules\Inventory\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Modules\Inventory\Models\ItemStock;

class LowStockAlertMail extends Mailable
{
    use Queueable, SerializesModels;

    public $stock;

    public function __construct(ItemStock $stock)
    {
        $this->stock = $stock;
    }

    public function build()
    {
        return $this->subject('Low Stock Alert')
            ->view('inventory::emails.low-stock-alert');
    }
}
