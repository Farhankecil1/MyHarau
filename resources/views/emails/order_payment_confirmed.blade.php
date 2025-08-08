<!-- File: resources/views/emails/payment-confirmed.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pembayaran</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f8f9fa;
        }
        .email-container {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .header {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            padding: 30px 20px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 28px;
        }
        .content {
            padding: 30px;
        }
        .order-info {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        .product-info {
            display: flex;
            align-items: center;
            margin: 15px 0;
            padding: 15px;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            background: white;
        }
        .product-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            margin-right: 15px;
        }
        .status-badge {
            display: inline-block;
            padding: 5px 12px;
            background: #28a745;
            color: white;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        .footer {
            background: #f8f9fa;
            padding: 20px;
            text-align: center;
            border-top: 1px solid #dee2e6;
        }
        .btn {
            display: inline-block;
            padding: 12px 24px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            margin: 10px 0;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            margin: 8px 0;
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }
        .info-row:last-child {
            border-bottom: none;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <h1>✅ Pembayaran Dikonfirmasi</h1>
            <p>Terima kasih atas pembayaran Anda!</p>
        </div>
        
        <div class="content">
            <p>Halo <strong>{{ $user->name }}</strong>,</p>
            
            <p>Kami dengan senang hati mengonfirmasi bahwa pembayaran untuk pesanan Anda telah berhasil diverifikasi dan diterima.</p>
            
            <div class="order-info">
                <h3>📋 Detail Pesanan #{{ $pesanan->id }}</h3>
                
                <div class="product-info">
                    <img src="{{ asset('storage/produk/' . $product->product_img) }}" alt="{{ $product->product_name }}" class="product-img">
                    <div>
                        <h4 style="margin: 0;">{{ $product->product_name }}</h4>
                        <p style="margin: 5px 0; color: #666;">Jumlah: {{ $pesanan->quantity }} item</p>
                        <p style="margin: 5px 0; color: #666;">Harga: Rp {{ number_format($product->product_price, 0, ',', '.') }}</p>
                    </div>
                </div>
                
                <div class="info-row">
                    <span>Metode Pembayaran:</span>
                    <span class="status-badge">{{ ucfirst($pesanan->payment_method) }}</span>
                </div>
                
                <div class="info-row">
                    <span>Status Pembayaran:</span>
                    <span class="status-badge">{{ ucfirst($pesanan->payment_status) }}</span>
                </div>
                
                <div class="info-row">
                    <span>Total Pembayaran:</span>
                    <span style="color: #28a745; font-weight: bold;">Rp {{ number_format($pesanan->total_paid, 0, ',', '.') }}</span>
                </div>
                
                <div class="info-row">
                    <span>Tanggal Pembayaran:</span>
                    <span>{{ \Carbon\Carbon::parse($pesanan->payment_date)->format('d-m-Y H:i') }} WIB</span>
                </div>
            </div>
            
            <div style="background: #e7f3ff; padding: 15px; border-radius: 8px; margin: 20px 0;">
                <h4 style="margin: 0 0 10px 0; color: #0066cc;">📦 Langkah Selanjutnya</h4>
                <p style="margin: 0;">Pesanan Anda sedang dipersiapkan untuk pengiriman. Kami akan mengirimkan notifikasi email lainnya ketika pesanan Anda sudah dikirim beserta informasi tracking-nya.</p>
            </div>
            
            <div style="text-align: center; margin: 30px 0;">
                <p>Butuh bantuan? Hubungi kami:</p>
                <p>📞 +62 812-3456-7890 | ✉️ support@tokoonline.com</p>
            </div>
        </div>
        
        <div class="footer">
            <p style="margin: 0; color: #666;">Email otomatis dari sistem kami</p>
            <p style="margin: 5px 0 0 0; color: #666;">&copy; 2024 Toko Online. Semua hak dilindungi.</p>
        </div>
    </div>
</body>
</html>