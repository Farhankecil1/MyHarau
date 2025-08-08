<?php

namespace App\Mail;

use App\Models\ModelPayment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PesananDikirim extends Mailable
{
    use Queueable, SerializesModels;

    public $pesanan;

    /**
     * Create a new message instance.
     */
    public function __construct(ModelPayment $pesanan)
    {
        $this->pesanan = $pesanan;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Pesanan Anda Sedang Dikirim')
                    ->markdown('emails.pesanan.dikirim')
                    ->with([
                        'user' => $this->pesanan->user,
                        'product' => $this->pesanan->product,
                        'pesanan' => $this->pesanan,
                    ]);
    }
}
