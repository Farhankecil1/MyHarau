<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\ModelPayment;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderPaymentConfirmed;
use App\Mail\OrderShipmentConfirmed;
use App\Mail\OrderCompleted;

class EmailNotificationController extends Controller
{
    public function sendPaymentConfirmationEmail($paymentId)
    {
        $payment = ModelPayment::with(['product', 'user'])->find($paymentId);
        
        if (!$payment || !$payment->user || !$payment->user->email) {
            \Log::warning('Gagal kirim email pembayaran: data tidak lengkap.');
            return false;
        }

        try {
            Mail::to($payment->user->email)->send(new OrderPaymentConfirmed($payment));
            \Log::info('Email pembayaran terkirim ke: ' . $payment->user->email);
            return true;
        } catch (\Exception $e) {
            \Log::error('Error kirim email pembayaran: ' . $e->getMessage());
            return false;
        }
    }

    public function sendShipmentConfirmationEmail($paymentId)
    {
        $payment = ModelPayment::with(['product', 'user'])->find($paymentId);

        if (!$payment || !$payment->user || !$payment->user->email) {
            \Log::warning('Gagal kirim email pengiriman: data tidak lengkap.');
            return false;
        }

        try {
            Mail::to($payment->user->email)->send(new OrderShipmentConfirmed($payment));
            \Log::info('Email pengiriman terkirim ke: ' . $payment->user->email);
            return true;
        } catch (\Exception $e) {
            \Log::error('Error kirim email pengiriman: ' . $e->getMessage());
            return false;
        }
    }

    public function sendOrderCompletedEmail($paymentId)
    {
        $payment = ModelPayment::with(['product', 'user'])->find($paymentId);

        if (!$payment || !$payment->user || !$payment->user->email) {
            \Log::warning('Gagal kirim email selesai: data tidak lengkap.');
            return false;
        }

        try {
            Mail::to($payment->user->email)->send(new OrderCompleted($payment));
            \Log::info('Email pesanan selesai terkirim ke: ' . $payment->user->email);
            return true;
        } catch (\Exception $e) {
            \Log::error('Error kirim email selesai: ' . $e->getMessage());
            return false;
        }
    }
}
