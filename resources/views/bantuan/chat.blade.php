@extends('layouts.bantuan')
<meta name="csrf-token" content="{{ csrf_token() }}">
@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-md-6">
            <div class="card shadow-sm border-0 rounded-lg overflow-hidden">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-headset me-2"></i>Pusat Bantuan Kendaraan Harau</h4>
                </div>
                <div class="card-body p-0 chat-container" id="chatContainer">
                    <div class="chat-messages p-3" id="chatMessages">
                        <div class="message bot">
                            <div class="message-content">
                                <i class="fas fa-robot me-2 text-primary"></i>
                                Selamat datang di Pusat Bantuan Kendaraan Harau. Jelaskan masalah kendaraan Anda, dan saya akan bantu mencari solusi serta bengkel terdekat.
                            </div>
                        </div>
                    </div>
                    <div class="chat-input-container p-3">
                        <form id="chatForm">
                            @csrf
                            <div class="input-group">
                                <input type="text" class="form-control" id="messageInput" placeholder="Jelaskan masalah kendaraan Anda..." required>
                                <button class="btn btn-primary" type="submit">
                                    <i class="fas fa-paper-plane"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm border-0 rounded-lg overflow-hidden">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0"><i class="fas fa-map-marked-alt me-2"></i>Peta Bengkel di Harau</h4>
                </div>
                <div class="card-body p-0">
                    <div id="bengkelMap" style="height: 400px;"></div>
                    <div class="bengkel-list p-3" id="bengkelList">
                        <div class="text-center py-4 text-muted">
                            <i class="fas fa-tools fa-3x mb-3"></i>
                            <p>Bengkel akan ditampilkan setelah Anda menjelaskan masalah kendaraan</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Review Bengkel -->
<div class="modal fade" id="reviewModal" tabindex="-1" aria-labelledby="reviewModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="reviewModalLabel">Review Bengkel</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="reviewForm">
                    @csrf
                    <input type="hidden" id="bengkel_id" name="bengkel_id">
                    
                    <div class="mb-3">
                        <label class="form-label">Bengkel</label>
                        <input type="text" class="form-control" id="bengkel_name" readonly>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Rating</label>
                        <div class="star-rating">
                            <div class="star-input">
                                <input type="radio" name="rating" id="rating-5" value="5">
                                <label for="rating-5" class="fas fa-star"></label>
                                <input type="radio" name="rating" id="rating-4" value="4">
                                <label for="rating-4" class="fas fa-star"></label>
                                <input type="radio" name="rating" id="rating-3" value="3">
                                <label for="rating-3" class="fas fa-star"></label>
                                <input type="radio" name="rating" id="rating-2" value="2">
                                <label for="rating-2" class="fas fa-star"></label>
                                <input type="radio" name="rating" id="rating-1" value="1">
                                <label for="rating-1" class="fas fa-star"></label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="comment" class="form-label">Komentar</label>
                        <textarea class="form-control" id="comment" name="comment" rows="3" required placeholder="Bagikan pengalaman Anda dengan bengkel ini..."></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="submitReview">Kirim Review</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Success -->
<div class="modal fade" id="successModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body text-center py-4">
                <div class="mb-3 text-success">
                    <i class="fas fa-check-circle fa-4x"></i>
                </div>
                <h5>Review Berhasil Dikirim!</h5>
                <p>Terima kasih atas feedback Anda.</p>
                <button type="button" class="btn btn-success mt-2" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection

<!-- Include Leaflet CSS and JS for OpenStreetMap -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>

<script>
    let map;
    let markers = [];
    let bengkelData = @json([]);
    
    function initMap() {
        // Koordinat default Harau
        const harauCoordinates = [-0.1016, 100.6666];
        
        // Inisialisasi peta dengan Leaflet
        map = L.map('bengkelMap').setView(harauCoordinates, 12);
        
        // Tambahkan layer OpenStreetMap
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
            maxZoom: 19
        }).addTo(map);
        
        // Marker lokasi Harau
        L.marker(harauCoordinates, {
            title: "Harau",
            icon: L.icon({
                iconUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/images/marker-icon.png',
                iconSize: [25, 41],
                iconAnchor: [12, 41],
                popupAnchor: [1, -34],
                shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/images/marker-shadow.png',
                shadowSize: [41, 41]
            })
        }).addTo(map)
          .bindPopup("<b>Harau</b><br>Lokasi Anda").openPopup();
          
        // Sesuaikan ukuran peta saat container diresize
        setTimeout(function() {
            map.invalidateSize();
        }, 100);
    }
    
    function clearMarkers() {
        for (let marker of markers) {
            map.removeLayer(marker);
        }
        markers = [];
    }
    
    function showBengkelsOnMap(bengkels) {
        clearMarkers();
        
        if (bengkels.length === 0) return;
        
        const bounds = L.latLngBounds();
        
        bengkels.forEach(bengkel => {
            const latLng = [parseFloat(bengkel.latitude), parseFloat(bengkel.longitude)];
            
            const bengkelIcon = L.icon({
                iconUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/images/marker-icon-red.png',
                iconSize: [25, 41],
                iconAnchor: [12, 41],
                popupAnchor: [1, -34],
                shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/images/marker-shadow.png',
                shadowSize: [41, 41]
            });
            
            const marker = L.marker(latLng, {
                title: bengkel.name,
                icon: bengkelIcon
            }).addTo(map);
            
            marker.bindPopup(`
                <div class="info-window">
                    <h5 class="fw-bold">${bengkel.name}</h5>
                    <div class="rating text-warning">
                        ${'★'.repeat(bengkel.rating)}${'☆'.repeat(5-bengkel.rating)}
                    </div>
                    <p><i class="fas fa-map-marker-alt text-danger me-1"></i>${bengkel.address}</p>
                    <p><i class="fas fa-phone text-success me-1"></i>${bengkel.phone}</p>
                    <p><i class="fas fa-clock text-primary me-1"></i>Jam Buka: ${bengkel.opening_hours}</p>
                    <p><i class="fas fa-tools text-dark me-1"></i>Spesialisasi: ${bengkel.specialization}</p>
                    <button class="btn btn-sm btn-primary mt-2" onclick="showReviewModal(${bengkel.id}, '${bengkel.name}')">
                        <i class="fas fa-star me-1"></i> Beri Rating & Review
                    </button>
                </div>
            `);
            
            markers.push(marker);
            bounds.extend(latLng);
        });
        
        // Set view to include all markers
        if (bengkels.length > 1) {
            map.fitBounds(bounds, { padding: [50, 50] });
        } else {
            map.setView(
                [parseFloat(bengkels[0].latitude), parseFloat(bengkels[0].longitude)], 
                15
            );
        }
    }
    
    function updateBengkelList(bengkels) {
        const bengkelListContainer = document.getElementById('bengkelList');
        
        if (bengkels.length === 0) {
            bengkelListContainer.innerHTML = `
                <div class="text-center py-4 text-muted">
                    <i class="fas fa-exclamation-circle fa-3x mb-3"></i>
                    <p>Tidak ada bengkel yang sesuai dengan masalah Anda</p>
                </div>
            `;
            return;
        }
        
        let listHTML = '<div class="list-group list-group-flush">';
        
        bengkels.forEach(bengkel => {
            listHTML += `
                <div class="list-group-item list-group-item-action hover-shadow" onclick="focusBengkel(${bengkel.latitude}, ${bengkel.longitude})">
                    <div class="d-flex w-100 justify-content-between align-items-center">
                        <h5 class="mb-1 fw-bold">${bengkel.name}</h5>
                        <span class="badge bg-warning text-dark">${'★'.repeat(bengkel.rating)}</span>
                    </div>
                    <p class="mb-1 small">
                        <i class="fas fa-map-marker-alt text-danger me-1"></i> ${bengkel.address}
                    </p>
                    <p class="mb-1 small">
                        <i class="fas fa-phone text-success me-1"></i> ${bengkel.phone}
                    </p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="badge bg-light text-dark">
                            <i class="fas fa-tools me-1"></i> ${bengkel.specialization}
                        </span>
                        <button class="btn btn-sm btn-outline-primary" onclick="event.stopPropagation(); showReviewModal(${bengkel.id}, '${bengkel.name}')">
                            <i class="fas fa-star me-1"></i> Review
                        </button>
                    </div>
                </div>
            `;
        });
        
        listHTML += '</div>';
        bengkelListContainer.innerHTML = listHTML;
    }
    
    function focusBengkel(lat, lng) {
        map.setView([parseFloat(lat), parseFloat(lng)], 16);
        // Find and open the marker popup
        markers.forEach(marker => {
            const position = marker.getLatLng();
            if (position.lat === parseFloat(lat) && position.lng === parseFloat(lng)) {
                marker.openPopup();
            }
        });
    }
    function showReviewModal(bengkelId, bengkelName) {
        // Reset form
        document.getElementById('reviewForm').reset();
        
        // Set bengkel info
        document.getElementById('bengkel_id').value = bengkelId;
        document.getElementById('bengkel_name').value = bengkelName;
        
        // Show modal
        const reviewModal = new bootstrap.Modal(document.getElementById('reviewModal'));
        reviewModal.show();
    }
    
    document.addEventListener('DOMContentLoaded', function() {
        const chatForm = document.getElementById('chatForm');
        const messageInput = document.getElementById('messageInput');
        const chatMessages = document.getElementById('chatMessages');
        
        // Initialize the map
        initMap();
        
        // Handle review form submission
        document.getElementById('submitReview').addEventListener('click', function() {
            const bengkelId = document.getElementById('bengkel_id').value;
            const rating = document.querySelector('input[name="rating"]:checked');
            const comment = document.getElementById('comment').value;
            
            // Validation
            if (!rating) {
                alert('Silakan pilih rating terlebih dahulu');
                return;
            }
            
            if (!comment.trim()) {
                alert('Silakan isi komentar Anda');
                return;
            }
            
            // Submit review
            fetch('/bantuan/bengkel/review', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    bengkel_id: bengkelId,
                    rating: rating.value,
                    comment: comment
                })
            })
            .then(response => response.json())
            .then(data => {
                // Close review modal
                bootstrap.Modal.getInstance(document.getElementById('reviewModal')).hide();
                
                // Show success modal
                const successModal = new bootstrap.Modal(document.getElementById('successModal'));
                successModal.show();
                
                // You could update the bengkel rating in the UI here if needed
                // For example, refresh the bengkel data
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat mengirim review. Silakan coba lagi.');
            });
        });
        
        chatForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const message = messageInput.value.trim();
            if (!message) return;
            
            // Tambahkan pesan user ke chat
            chatMessages.innerHTML += `
                <div class="message user">
                    <div class="message-content">
                        ${message}
                    </div>
                </div>
            `;
            
            // Reset input
            messageInput.value = '';
            
            // Scroll ke bawah
            chatMessages.scrollTop = chatMessages.scrollHeight;
            
            // Tampilkan indikator mengetik
            chatMessages.innerHTML += `
                <div class="message bot typing" id="typingIndicator">
                    <div class="message-content">
                        <div class="typing-indicator">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                    </div>
                </div>
            `;
            chatMessages.scrollTop = chatMessages.scrollHeight;
            
            // Kirim ke server
            fetch('/bantuan/chat/send', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ message: message })
            })
            .then(response => response.json())
            .then(data => {
                // Hapus indikator mengetik
                document.getElementById('typingIndicator').remove();
                
                // Tambahkan respon bot
                chatMessages.innerHTML += `
                    <div class="message bot">
                        <div class="message-content">
                            <i class="fas fa-robot me-2 text-primary"></i>
                            ${data.message}
                        </div>
                    </div>
                `;
                
                // Tampilkan bengkel
                if (data.bengkels && data.bengkels.length > 0) {
                    showBengkelsOnMap(data.bengkels);
                    updateBengkelList(data.bengkels);
                    
                    chatMessages.innerHTML += `
                        <div class="message bot">
                            <div class="message-content">
                                <div class="alert alert-info mb-0">
                                    <i class="fas fa-info-circle me-2"></i> ${data.bengkels.length} bengkel ditemukan sesuai dengan masalah Anda. Lihat di peta.
                                </div>
                            </div>
                        </div>
                    `;
                }
                
                // Scroll ke bawah
                chatMessages.scrollTop = chatMessages.scrollHeight;
            })
            .catch(error => {
                console.error('Error:', error);
                // Hapus indikator mengetik
                document.getElementById('typingIndicator').remove();
                
                // Tampilkan pesan error
                chatMessages.innerHTML += `
                    <div class="message bot">
                        <div class="message-content">
                            <div class="alert alert-danger mb-0">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                Maaf, terjadi kesalahan saat memproses pesan Anda.
                            </div>
                        </div>
                    </div>
                `;
                
                // Scroll ke bawah
                chatMessages.scrollTop = chatMessages.scrollHeight;
            });
        });
    });
</script>

<style>
    .card {
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }
    
    .card-header {
        font-weight: 600;
        padding: 15px 20px;
        border-bottom: none;
    }
    
    .chat-container {
        display: flex;
        flex-direction: column;
        height: 550px;
    }
    
    .chat-messages {
        flex: 1;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        background-color: #f8f9fa;
    }
    
    .message {
        margin-bottom: 12px;
        max-width: 80%;
        position: relative;
    }
    
    .message.user {
        align-self: flex-end;
    }
    
    .message.bot {
        align-self: flex-start;
    }
    
    .message-content {
        padding: 12px 16px;
        border-radius: 18px;
        box-shadow: 0 1px 2px rgba(0,0,0,0.1);
        font-size: 15px;
        line-height: 1.5;
    }
    
    .user .message-content {
        background-color: #dcf8c6;
        border-bottom-right-radius: 4px;
        color: #000;
    }
    
    .bot .message-content {
        background-color: #ffffff;
        border-bottom-left-radius: 4px;
        color: #333;
    }
    
    .chat-input-container {
        border-top: 1px solid #eee;
        background-color: #fff;
    }
    
    .chat-input-container .form-control {
        border-radius: 24px;
        padding-left: 15px;
        border: 1px solid #ddd;
    }
    
    .chat-input-container .btn {
        border-radius: 50%;
        width: 38px;
        height: 38px;
        padding: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-left: 8px;
    }
    
    /* Typing indicator */
    .typing-indicator {
        display: flex;
        align-items: center;
    }
    
    .typing-indicator span {
        height: 8px;
        width: 8px;
        margin: 0 1px;
        background-color: #9e9ea1;
        display: block;
        border-radius: 50%;
        opacity: 0.4;
        animation: typing 1s infinite;
    }
    
    .typing-indicator span:nth-child(1) {
        animation-delay: 0s;
    }
    
    .typing-indicator span:nth-child(2) {
        animation-delay: 0.2s;
    }
    
    .typing-indicator span:nth-child(3) {
        animation-delay: 0.4s;
    }
    
    @keyframes typing {
        0% {
            transform: translateY(0px);
            opacity: 0.4;
        }
        50% {
            transform: translateY(-5px);
            opacity: 0.9;
        }
        100% {
            transform: translateY(0px);
            opacity: 0.4;
        }
    }
    
    .bengkel-list {
        max-height: 250px;
        overflow-y: auto;
    }
    
    .hover-shadow:hover {
        background-color: #f5f5f5;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    
    /* Tampilan Leaflet popup yang lebih baik */
    .leaflet-popup-content {
        min-width: 200px;
    }
    
    .leaflet-popup-content h5 {
        margin-bottom: 8px;
        color: #0d6efd;
    }
    
    .leaflet-popup-content p {
        margin: 5px 0;
        font-size: 14px;
    }
    
    .info-window .rating {
        margin-bottom: 8px;
        color: #ffc107;
    }
    
    /* Star Rating System */
    .star-rating {
        display: flex;
        flex-direction: row-reverse;
        justify-content: flex-end;
    }
    
    .star-rating input {
        display: none;
    }
    
    .star-rating label {
        cursor: pointer;
        width: 40px;
        font-size: 30px;
        color: #ddd;
        transition: color 0.2s;
    }
    
    .star-rating input:checked ~ label {
        color: #ffc107;
    }
    
    .star-rating label:hover,
    .star-rating label:hover ~ label {
        color: #ffdb70;
    }
    
    .star-rating .star-input {
        display: flex;
        flex-direction: row-reverse;
    }
    
    /* Untuk membuat peta responsif */
    @media (max-width: 767px) {
        #bengkelMap {
            height: 300px;
        }
        
        .chat-container {
            height: 450px;
        }
        
        .star-rating label {
            width: 30px;
            font-size: 24px;
        }
    }
</style>