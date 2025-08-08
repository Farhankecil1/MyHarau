<?php

namespace App\Mail;

use App\Models\ModelPayment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderShipmentConfirmed extends Mailable
{
    use Queueable, SerializesModels;

    public $payment;

    public function __construct(ModelPayment $payment)
    {
        $this->payment = $payment;
    }

    public function build()
    {
        return $this->subject('Pesanan Anda Sedang Dikirim')
                    ->view('emails.order_shipment_confirmed');
    }
}
