@component('mail::message')
# Pembayaran Dikonfirmasi

Halo {{ $user->name }},  
Pesanan Anda untuk produk **{{ $product->product_name }}** telah dikonfirmasi dan akan segera diproses pengirimannya.

@component('mail::button', ['url' => url('/')])
Lihat Pesanan
@endcomponent

Terima kasih,<br>
{{ config('app.name') }}
@endcomponent
