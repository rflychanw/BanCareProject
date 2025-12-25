<?php
include 'header.php';
?>
    <style>
        #map {
            height: 400px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .form-section {
            display: none;
        }

        .form-section.active {
            display: block;
        }

        .emergency-form-content {
            background-color: #fff3cd;
            border-left: 4px solid #DC3545;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
    </style>

    <body>
        <!-- Navigation -->
        <?php include 'navbar.php'; ?>

        <!-- Page Header -->
        <section class="page-header">
            <div class="container">
                <h1>Layanan Kami</h1>
                <p>Solusi lengkap untuk masalah ban Anda</p>
            </div>
        </section>

        <!-- Services Section -->
        <section class="services-detail">
            <div class="container">
                <!-- Service 1: Tambal Ban -->
                <div class="service-detail-card">
                    <div class="service-detail-header">
                        <i class="fas fa-circle-notch"></i>
                        <h2>Tambal Ban</h2>
                    </div>
                    <div class="service-detail-content">
                        <p>Layanan tambal ban profesional untuk semua jenis kendaraan. Tim kami yang berpengalaman siap memperbaiki ban Anda dengan cepat dan aman.</p>

                        <h3>Yang Kami Tawarkan:</h3>
                        <ul class="service-list">
                            <li><i class="fas fa-check"></i> Perbaikan ban bocor</li>
                            <li><i class="fas fa-check"></i> Perbaikan ban kempes</li>
                            <li><i class="fas fa-check"></i> Ganti ban pecah/rusak</li>
                            <li><i class="fas fa-check"></i> Penyeimbangan roda</li>
                            <li><i class="fas fa-check"></i> Rotasi ban</li>
                        </ul>

                        <h3>Harga Layanan:</h3>
                        <div class="price-list">
                            <div class="price-item">
                                <span>Tambal Ban Standar</span>
                                <span class="price">Rp 50.000 - 100.000</span>
                            </div>
                            <div class="price-item">
                                <span>Ganti Ban Baru</span>
                                <span class="price">Sesuai Harga Ban</span>
                            </div>
                            <div class="price-item">
                                <span>Penyeimbangan Roda</span>
                                <span class="price">Rp 75.000 / Set</span>
                            </div>
                        </div>

                        <a href="#booking" class="btn btn-primary">Pesan Sekarang</a>
                    </div>
                </div>

                <!-- Service 2: Ban Darurat 24 Jam -->
                <div class="service-detail-card emergency">
                    <div class="service-detail-header emergency">
                        <i class="fas fa-exclamation-triangle"></i>
                        <h2>Ban Darurat 24 Jam</h2>
                    </div>
                    <div class="service-detail-content">
                        <p class="emergency-highlight">Kami siap membantu Anda kapan saja, siang atau malam! Layanan darurat ban kami tersedia 24 jam setiap hari.</p>

                        <h3>Keuntungan Layanan Darurat:</h3>
                        <ul class="service-list">
                            <li><i class="fas fa-check"></i> Respons cepat dalam 15-30 menit</li>
                            <li><i class="fas fa-check"></i> Teknisi profesional siaga</li>
                            <li><i class="fas fa-check"></i> Dilengkapi peralatan lengkap</li>
                            <li><i class="fas fa-check"></i> Tersedia di area Jakarta dan sekitarnya</li>
                            <li><i class="fas fa-check"></i> Pembayaran fleksibel</li>
                        </ul>

                        <h3>Tarif Layanan Darurat:</h3>
                        <div class="price-list">
                            <div class="price-item">
                                <span>Layanan Darurat Malam (21:00 - 05:00)</span>
                                <span class="price">Rp 150.000 - 300.000</span>
                            </div>
                            <div class="price-item">
                                <span>Layanan Darurat Siang (05:00 - 21:00)</span>
                                <span class="price">Rp 100.000 - 200.000</span>
                            </div>
                            <div class="price-item">
                                <span>Biaya Perjalanan Tambahan</span>
                                <span class="price">Rp 25.000 / Km</span>
                            </div>
                        </div>

                        <a href="tel:02112345678" class="btn btn-primary emergency-btn">
                            <i class="fas fa-phone"></i> Hubungi Sekarang
                        </a>
                    </div>
                </div>

                <!-- Service 3: Perawatan Ban -->
                <div class="service-detail-card">
                    <div class="service-detail-header">
                        <i class="fas fa-check-circle"></i>
                        <h2>Perawatan Ban</h2>
                    </div>
                    <div class="service-detail-content">
                        <p>Perawatan rutin untuk memperpanjang umur ban kendaraan Anda dan memastikan performa optimal.</p>

                        <h3>Program Perawatan:</h3>
                        <ul class="service-list">
                            <li><i class="fas fa-check"></i> Pemeriksaan kondisi ban berkala</li>
                            <li><i class="fas fa-check"></i> Pembersihan dan pelapisan ban</li>
                            <li><i class="fas fa-check"></i> Penyesuaian tekanan angin</li>
                            <li><i class="fas fa-check"></i> Pemeriksaan keausan tapak</li>
                            <li><i class="fas fa-check"></i> Konsultasi gratis tentang ban</li>
                        </ul>

                        <h3>Paket Perawatan:</h3>
                        <div class="price-list">
                            <div class="price-item">
                                <span>Perawatan Bulanan</span>
                                <span class="price">Rp 300.000 / Bulan</span>
                            </div>
                            <div class="price-item">
                                <span>Perawatan 3 Bulan</span>
                                <span class="price">Rp 800.000</span>
                            </div>
                            <div class="price-item">
                                <span>Perawatan Tahunan</span>
                                <span class="price">Rp 2.500.000</span>
                            </div>
                        </div>

                        <a href="#booking" class="btn btn-primary">Daftar Program Perawatan</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Booking Section -->
        <section id="booking" class="booking-section">
            <div class="container">
                <h2 class="section-title">Pesan Layanan</h2>
                <div class="booking-form-container">
                    <form class="booking-form">
                        <div class="form-group">
                            <label for="name">Nama Lengkap</label>
                            <input type="text" id="name" name="name" required>
                        </div>

                        <div class="form-group">
                            <label for="phone">Nomor Telepon</label>
                            <input type="tel" id="phone" name="phone" required>
                        </div>

                        <div class="form-group">
                            <label for="service">Pilih Layanan</label>
                            <select id="service" name="service" required onchange="updateFormType()">
                                <option value="">-- Pilih Layanan --</option>
                                <option value="tambal">Tambal Ban</option>
                                <option value="darurat">Ban Darurat 24 Jam</option>
                                <option value="perawatan">Perawatan Ban</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="vehicle">Jenis Kendaraan</label>
                            <select id="vehicle" name="vehicle" required>
                                <option value="">-- Pilih Kendaraan --</option>
                                <option value="mobil">Mobil</option>
                                <option value="motor">Motor</option>
                                <option value="truck">Truk</option>
                                <option value="bus">Bus</option>
                            </select>
                        </div>

                        <!-- Form untuk Layanan Reguler (Tambal Ban & Perawatan) -->
                        <div id="regularForm" class="form-section active">
                            <div class="form-group">
                                <label for="date">Tanggal Kunjungan</label>
                                <input type="date" id="date" name="date">
                            </div>

                            <div class="form-group">
                                <label for="time">Waktu Kunjungan</label>
                                <input type="time" id="time" name="time">
                            </div>
                        </div>

                        <!-- Form untuk Layanan Darurat 24 Jam -->
                        <div id="emergencyForm" class="form-section">
                            <div class="emergency-form-content">
                                <i class="fas fa-exclamation-triangle"></i>
                                <strong>Layanan Darurat 24 Jam</strong>
                                <p class="mb-0" style="font-size: 13px; margin-top: 5px;">
                                    Kami akan datang ke lokasi Anda sesegera mungkin. Teknisi kami siap 24 jam untuk menangani keadaan darurat.
                                </p>
                            </div>

                            <!-- Map Container -->
                            <div class="form-group">
                                <label>Lokasi Anda Saat Ini</label>
                                <div id="map"></div>
                                <input type="hidden" id="latitude" name="latitude">
                                <input type="hidden" id="longitude" name="longitude">
                                <p class="text-muted" style="font-size: 13px;">
                                    <i class="fas fa-info-circle"></i> Lokasi akan otomatis terdeteksi dari GPS Anda
                                </p>
                            </div>

                            <!-- Address Display -->
                            <div class="form-group">
                                <label for="address">Alamat Anda</label>
                                <textarea id="address" name="address" rows="3" class="form-control" placeholder="Alamat akan ditampilkan di sini..." readonly></textarea>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="message">Catatan Tambahan</label>
                            <textarea id="message" name="message" rows="4" placeholder="Jelaskan kondisi ban atau kebutuhan Anda..."></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary btn-large">
                            <i class="fas fa-paper-plane me-2"></i>Kirim Pemesanan
                        </button>
                    </form>
                </div>
            </div>
        </section>
        
        <?php include 'footer.php'; ?>

        <!-- Bootstrap JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Custom JS -->
        <script src="script.js"></script>

        <script>
            let map;
            let userMarker;

            // Update form berdasarkan pilihan layanan
            function updateFormType() {
                const serviceSelect = document.getElementById('service');
                const regularForm = document.getElementById('regularForm');
                const emergencyForm = document.getElementById('emergencyForm');
                const selectedService = serviceSelect.value;

                if (selectedService === 'darurat') {
                    regularForm.classList.remove('active');
                    emergencyForm.classList.add('active');

                    // Initialize map jika belum ada
                    if (!map) {
                        setTimeout(initializeMap, 100);
                    }
                } else {
                    regularForm.classList.add('active');
                    emergencyForm.classList.remove('active');
                }
            }

            // Initialize Leaflet Map
            function initializeMap() {
                // Default location (Jakarta, Indonesia)
                const defaultLat = -6.2088;
                const defaultLng = 106.8456;

                // Initialize map
                map = L.map('map').setView([defaultLat, defaultLng], 13);

                // Add tile layer
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors',
                    maxZoom: 19
                }).addTo(map);

                // Get user location
                if (navigator.geolocation) {
                    navigator.geolocation.getCurrentPosition(
                        function(position) {
                            const lat = position.coords.latitude;
                            const lng = position.coords.longitude;

                            // Update hidden inputs
                            document.getElementById('latitude').value = lat;
                            document.getElementById('longitude').value = lng;

                            // Center map on user location
                            map.setView([lat, lng], 15);

                            // Remove old marker if exists
                            if (userMarker) {
                                map.removeLayer(userMarker);
                            }

                            // Add marker for user location
                            userMarker = L.marker([lat, lng], {
                                icon: L.icon({
                                    iconUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/images/marker-icon.png',
                                    iconSize: [25, 41],
                                    iconAnchor: [12, 41],
                                    popupAnchor: [1, -34],
                                    shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/images/marker-shadow.png',
                                    shadowSize: [41, 41]
                                })
                            }).addTo(map);

                            // Get address from coordinates
                            getAddressFromCoordinates(lat, lng);
                        },
                        function(error) {
                            console.warn('Geolocation error:', error);
                            // Fallback to default location if geolocation fails
                            setDefaultLocation(defaultLat, defaultLng);
                        }
                    );
                } else {
                    // Fallback untuk browser yang tidak support geolocation
                    setDefaultLocation(defaultLat, defaultLng);
                }
            }

            // Set default location (Jakarta)
            function setDefaultLocation(lat, lng) {
                document.getElementById('latitude').value = lat;
                document.getElementById('longitude').value = lng;

                map.setView([lat, lng], 13);

                userMarker = L.marker([lat, lng]).addTo(map);
                getAddressFromCoordinates(lat, lng);
            }

            // Get address from coordinates using Nominatim API
            function getAddressFromCoordinates(lat, lng) {
                const nominatimUrl = `https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`;

                fetch(nominatimUrl)
                    .then(response => response.json())
                    .then(data => {
                        const address = data.address || {};
                        const displayAddress = data.display_name || 'Alamat tidak ditemukan';

                        document.getElementById('address').value = displayAddress;
                    })
                    .catch(error => {
                        console.warn('Geocoding error:', error);
                        document.getElementById('address').value = `Lokasi: ${lat.toFixed(4)}, ${lng.toFixed(4)}`;
                    });
            }

            // Form submission handler
            document.getElementById('bookingForm').addEventListener('submit', function(e) {
                e.preventDefault();

                const service = document.getElementById('service').value;
                const vehicleType = document.getElementById('vehicleType').value;
                const message = document.getElementById('message').value;

                if (service === 'darurat') {
                    const latitude = document.getElementById('latitude').value;
                    const longitude = document.getElementById('longitude').value;
                    const address = document.getElementById('address').value;

                    if (!latitude || !longitude) {
                        alert('Mohon tunggu hingga lokasi Anda terdeteksi...');
                        return;
                    }

                    console.log('Emergency Service Booking:', {
                        service,
                        vehicleType,
                        latitude,
                        longitude,
                        address,
                        message
                    });

                    alert('Pesanan darurat Anda telah diterima! Teknisi kami akan segera menghubungi Anda.');
                } else {
                    const date = document.getElementById('date').value;
                    const time = document.getElementById('time').value;

                    if (!date || !time) {
                        alert('Mohon isi tanggal dan waktu kunjungan');
                        return;
                    }

                    console.log('Regular Service Booking:', {
                        service,
                        vehicleType,
                        date,
                        time,
                        message
                    });

                    alert('Pesanan Anda telah diterima! Kami akan menghubungi Anda untuk konfirmasi.');
                }

                // Clear form
                this.reset();
                updateFormType();
            });

            // Map size fix ketika container muncul
            document.addEventListener('DOMContentLoaded', function() {
                const serviceSelect = document.getElementById('service');
                serviceSelect.addEventListener('change', function() {
                    if (this.value === 'darurat' && map) {
                        setTimeout(() => {
                            map.invalidateSize();
                        }, 100);
                    }
                });
            });
        </script>
    </body>

    </html>