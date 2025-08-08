@component('mail::message')
# Pesanan Anda Sedang Dikirim

Halo {{ $user->name }},  
Pesanan Anda untuk produk **{{ $product->product_name }}** sedang dalam perjalanan ke alamat Anda.

@component('mail::button', ['url' => url('/')])
Lacak Pengiriman
@endcomponent

Terima kasih,<br>
{{ config('app.name') }}
@endcomponent
