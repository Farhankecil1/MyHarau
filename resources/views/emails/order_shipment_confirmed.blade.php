<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Sedang Dikirim</title>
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
            background: linear-gradient(135deg, #17a2b8, #007bff);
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
            background: #17a2b8;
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
        .shipping-progress {
            background: white;
            border: 2px solid #17a2b8;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        .progress-step {
            display: flex;
            align-items: center;
            margin: 10px 0;
        }
        .step-icon {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-weight: bold;
            color: white;
        }
        .step-active {
            background: #17a2b8;
        }
        .step-completed {
            background: #28a745;
        }
        .step-pending {
            background: #6c757d;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <h1>🚚 Pesanan Sedang Dikirim</h1>
            <p>Pesanan Anda sudah dalam perjalanan!</p>
        </div>
        
        <div class="content">
            <p>Halo <strong>{{ $user->name }}</strong>,</p>
            
            <p>Kabar baik! Pesanan Anda telah dipersiapkan dan sekarang sedang dalam perjalanan menuju alamat tujuan.</p>
            
            <div class="order-info">
                <h3>📋 Detail Pesanan #{{ $pesanan->id }}</h3>
                
                <div class="product-info">
                    <img src="{{ asset('storage/produk/' . $product->product_img) }}" alt="{{ $product->product_name }}" class="product-img">
                    <div>
                        <h4 style="margin: 0;">{{ $product->product_name }}</h4>
                        <p style="margin: 5px 0; color: #666;">Jumlah: {{ $pesanan->quantity }} item</p>
                        <p style="margin: 5px 0; color: #666;">Total: Rp {{ number_format($pesanan->total_paid, 0, ',', '.') }}</p>
                    </div>
                </div>
                
                <div class="info-row">
                    <span>Metode Pengiriman:</span>
                    <span class="status-badge">{{ ucfirst($pesanan->delivery_method) }}</span>
                </div>
                
                <div class="info-row">
                    <span>Alamat Tujuan:</span>
                    <span>{{ $user->address }}</span>
                </div>
                
                <div class="info-row">
                    <span>Estimasi Tiba:</span>
                    <span style="color: #17a2b8; font-weight: bold;">1-3 Hari Kerja</span>
                </div>
            </div>
            
            <div class="shipping-progress">
                <h4 style="margin: 0 0 15px 0; color: #17a2b8;">📦 Progress Pengiriman</h4>
                
                <div class="progress-step">
                    <div class="step-icon step-completed">1</div>
                    <span>Pembayaran Dikonfirmasi ✅</span>
                </div>
                
                <div class="progress-step">
                    <div class="step-icon step-completed">2</div>
                    <span>Pesanan Dipersiapkan ✅</span>
                </div>
                
                <div class="progress-step">
                    <div class="step-icon step-active">3</div>
                    <span><strong>Sedang Dikirim 🚚</strong></span>
                </div>
                
                <div class="progress-step">
                    <div class="step-icon step-pending">4</div>
                    <span>Pesanan Tiba</span>
                </div>
            </div>
            
            <div style="background: #fff3cd; padding: 15px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #ffc107;">
                <h4 style="margin: 0 0 10px 0; color: #856404;">⚠️ Penting untuk Diingat</h4>
                <ul style="margin: 0; padding-left: 20px;">
                    <li>Pastikan ada yang menerima di alamat tujuan</li>
                    <li>Siapkan uang pas jika COD</li>
                    <li>Periksa kondisi barang saat diterima</li>
                </ul>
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