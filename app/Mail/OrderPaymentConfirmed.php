<?php

namespace App\Mail;

use App\Models\ModelPayment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderPaymentConfirmed extends Mailable
{
    use Queueable, SerializesModels;

    public $payment;

    public function __construct(ModelPayment $payment)
    {
        $this->payment = $payment;
    }

    public function build()
    {
        return $this->subject('Konfirmasi Pembayaran')
                    ->view('emails.order_payment_confirmed');
    }
}
