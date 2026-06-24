<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JejakPuncak - Peta Pendakian Jawa Tengah</title>
    
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.css" />
    
    <style>
        html, body { height: 100%; margin: 0; padding: 0; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; background-color: #f8f9fa; }
        
        /* Penyesuaian Ukuran Peta agar pas di bawah Navbar Bootstrap */
        #map { height: calc(100vh - 56px); width: 100%; z-index: 1; }
        
        /* Desain Modal Spasial (Fitur Lama yang Dipertahankan) */
        .modal-spatial {
            display: none;
            position: fixed;
            top: 56px; /* Sesuai tinggi navbar */
            right: 0;
            width: 400px;
            height: calc(100% - 56px);
            background: white;
            z-index: 2000;
            box-shadow: -4px 0 15px rgba(0,0,0,0.15);
            padding: 24px;
            box-sizing: border-box;
            overflow-y: auto;
        }
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #dee2e6;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }
        .modal-header h3 { margin: 0; font-size: 1.25rem; color: #333; font-weight: 600; }
        .close-btn { background: none; border: none; font-size: 1.5rem; cursor: pointer; color: #666; }
        
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; margin-bottom: 6px; font-weight: 500; color: #495057; font-size: 0.9rem; }
        
        /* Popup Action Buttons */
        .popup-buttons { display: flex; gap: 8px; margin-top: 10px; }

        /* Draw toolbar positioned at top */
        .leaflet-top.leaflet-left .leaflet-draw-toolbar {
            top: 10px !important;
            margin-top: 0 !important;
        }

        /* Layer control position adjusted below digitasi toolbar */
        .leaflet-top.leaflet-left .leaflet-control-layers {
            top: 250px !important;
            margin-top: 10px !important;
        }
        
        /* Hero Banner Landing Page */
        .hero-banner {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1200&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 100px 0;
            margin-bottom: 30px;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold text-success" href="#" onclick="switchPage('landing')">⛰️ JejakPuncak</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" id="nav-landing" href="#" onclick="switchPage('landing')">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="nav-map" href="#" onclick="switchPage('map')">Peta Digitasi</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="nav-dashboard" href="#" onclick="switchPage('dashboard')">Dashboard & Tabel Data</a>
                    </li>
                </ul>
                <div class="d-flex gap-2">
                    <button class="btn btn-outline-light btn-sm px-3" onclick="switchPage('login')">Login</button>
                    <button class="btn btn-success btn-sm px-3" onclick="switchPage('register')">Sign In</button>
                </div>
            </div>
        </div>
    </nav>

    <div id="page-landing" class="page-content">
        <div class="hero-banner text-center">
            <div class="container">
                <h1 class="display-4 fw-bold">Selamat Datang di JejakPuncak</h1>
                <p class="lead">Sistem Informasi Geografis Pemetaan Jalur Pendakian dan Titik Geospasial Wilayah Jawa Tengah.</p>
                <button class="btn btn-success btn-lg mt-3 px-4" onclick="switchPage('map')">Mulai Digitasi Peta</button>
            </div>
        </div>
        <div class="container my-5">
            <div class="row text-center g-4">
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm border-0 p-3">
                        <div class="card-body">
                            <h3 class="h5 card-title fw-bold text-success">Digitasi Akurat</h3>
                            <p class="card-text text-muted">Gambarkan objek Point, Polyline, dan Polygon langsung di atas peta dasar Jawa Tengah dengan presisi tinggi.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm border-0 p-3">
                        <div class="card-body">
                            <h3 class="h5 card-title fw-bold text-success">Manajemen Media</h3>
                            <p class="card-text text-muted">Unggah dokumentasi foto visual objek lapangan dan simpan metadata tambahan spasial dalam format teks terstruktur.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm border-0 p-3">
                        <div class="card-body">
                            <h3 class="h5 card-title fw-bold text-success">Integrasi Database</h3>
                            <p class="card-text text-muted">Didukung penuh oleh ekstensi spasial PostGIS PostgreSQL untuk pengamanan serta manipulasi data koordinat.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="page-map" class="page-content" style="display: none; position: relative;">
        <div id="map"></div>

        <button type="button" class="btn btn-success fw-bold shadow-sm" style="position: absolute; top: 20px; right: 20px; z-index: 999;" onclick="triggerImportMode()">📁 Import File (GPX / GeoJSON)</button>

        <div id="spatialModal" class="modal-spatial">
            <div class="modal-header">
                <h3 id="modalTitle">Input Fitur</h3>
                <button class="close-btn" onclick="closeModal()">&times;</button>
            </div>
            <form id="spatialForm" enctype="multipart/form-data" onsubmit="saveSpatialData(event)">
                <div class="form-group mb-3">
                    <label for="name" class="form-label fw-bold">Name</label>
                    <input type="text" id="name" class="form-control" placeholder="Fill name" required>
                </div>
                <div class="form-group mb-3">
                    <label for="description" class="form-label fw-bold">Description</label>
                    <textarea id="description" class="form-control" placeholder="Description"></textarea>
                </div>
                <div class="form-group mb-3">
                    <label for="geometry" class="form-label fw-bold">Geometry (WKT)</label>
                    <textarea id="geometry" class="form-control" readonly></textarea>
                </div>
                <div class="form-group mb-3">
                    <label id="labelPhoto" for="photo" class="form-label fw-bold">Photo</label>
                    <input type="file" id="photo" class="form-control">
                </div>
                
                <div class="form-group mb-3 p-2 bg-light rounded border">
                    <label id="labelImportFile" for="spatial_file_input" class="form-label fw-bold text-success" style="display:none;">Pilih File Jalur (.gpx, .geojson, .json)</label>
                    <input type="file" id="spatial_file_input" class="form-control mb-2" accept=".gpx,.geojson,.json" onchange="processSelectedFile(event)" style="display:none;">
                    
                    <label for="additional_json" class="form-label fw-bold">Additional JSON / Spatial Data String</label>
                    <textarea id="additional_json" class="form-control" placeholder="Simpanan string objek data otomatis..."></textarea>
                    
                    <button type="button" id="btn-parse-geojson" class="btn btn-sm btn-dark w-100 mt-2" onclick="parseAndPlotData()" style="display: none;">🧩 Proses Teks Manual ke Peta</button>
                </div>

                <div class="modal-footer pt-3">
                    <button type="button" class="btn btn-secondary me-2" onclick="closeModal()">Close</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>

    <div id="page-dashboard" class="page-content" style="display: none;">
        <div class="container my-5">
            <h2 class="fw-bold mb-4">Dashboard Utama & Manajemen Tabel</h2>
            
            <div class="row g-3 mb-4 align-items-center">
                <div class="col-md-4">
                    <div class="p-3 bg-white shadow-sm rounded border-start border-primary border-4 d-flex flex-column">
                        <div class="text-muted small">Total Titik Pos (Points)</div>
                        <div class="fs-3 fw-bold"><span id="pointsCount">-</span></div>
                        <div class="text-muted small mt-2">Terakhir diperbarui: <span id="pointsUpdated">-</span></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 bg-white shadow-sm rounded border-start border-success border-4 d-flex flex-column">
                        <div class="text-muted small">Total Jalur Pendakian (Polylines)</div>
                        <div class="fs-3 fw-bold"><span id="polylinesCount">-</span></div>
                        <div class="text-muted small mt-2">Terakhir diperbarui: <span id="polylinesUpdated">-</span></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 bg-white shadow-sm rounded border-start border-warning border-4 d-flex flex-column">
                        <div class="text-muted small">Total Area Batasan (Polygons)</div>
                        <div class="fs-3 fw-bold"><span id="polygonsCount">-</span></div>
                        <div class="text-muted small mt-2">Terakhir diperbarui: <span id="polygonsUpdated">-</span></div>
                    </div>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card p-3 shadow-sm">
                        <canvas id="countsChart" width="200" height="200"></canvas>
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="card p-3 shadow-sm">
                        <h6 class="mb-3">Ringkasan Cepat</h6>
                        <div class="small text-muted">Data pada dashboard ini diperoleh langsung dari API dan merefleksikan perubahan terakhir input spasial Anda.</div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 fw-bold text-secondary">
                    Daftar Elemen Spasial Terdaftar
                </div>
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nama Fitur</th>
                                <th>Deskripsi Objek</th>
                                <th>Jenis Geometri</th>
                                <th>Aksi Operasional</th>
                            </tr>
                        </thead>
                        <tbody id="featuresTableBody">
                            <!-- Rows akan diisi secara dinamis melalui API -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div id="page-login" class="page-content" style="display: none;">
        <div class="container my-5">
            <div class="row justify-content-center">
                <div class="col-md-5">
                    <div class="card shadow border-0 mt-4">
                        <div class="card-body p-4">
                            <h3 class="fw-bold text-center mb-3">Log In</h3>
                            <p class="text-center text-muted small mb-4">Masuk ke Akun Alat Digitasi JejakPuncak</p>
                            <form onsubmit="event.preventDefault(); handleLoginSubmit();">
                                <div class="mb-3">
                                    <label class="form-label font-weight-500">Email Address</label>
                                    <input type="email" class="form-control" placeholder="Enter your email" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label font-weight-500">Password</label>
                                    <input type="password" class="form-control" placeholder="Enter password" required>
                                </div>
                                <button type="submit" class="btn btn-success w-100 py-2 mt-2 fw-bold">Log In</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="page-register" class="page-content" style="display: none;">
        <div class="container my-5">
            <div class="row justify-content-center">
                <div class="col-md-5">
                    <div class="card shadow border-0 mt-4">
                        <div class="card-body p-4">
                            <h3 class="fw-bold text-center mb-3">Sign In / Register</h3>
                            <p class="text-center text-muted small mb-4">Buat akun pengelola data spasial baru</p>
                            <form onsubmit="event.preventDefault(); handleRegisterSubmit();">
                                <div class="mb-3">
                                    <label class="form-label font-weight-500">Full Name</label>
                                    <input type="text" class="form-control" placeholder="Enter full name" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label font-weight-500">Email Address</label>
                                    <input type="email" class="form-control" placeholder="Enter email" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label font-weight-500">Password</label>
                                    <input type="password" class="form-control" placeholder="Create secure password" required>
                                </div>
                                <button type="submit" class="btn btn-primary w-100 py-2 mt-2 fw-bold">Sign Up Account</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="toastContainer" class="position-fixed top-0 end-0 p-3" style="z-index: 11000;"></div>

    <div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title" id="confirmModalLabel">Konfirmasi</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="confirmModalBody"></div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-danger" id="confirmModalAccept">Hapus</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    
    <script>
        // Pengendali Halaman Navigasi
        function switchPage(pageId) {
            document.querySelectorAll('.page-content').forEach(el => el.style.display = 'none');
            document.querySelectorAll('.navbar-nav .nav-link').forEach(el => el.classList.remove('active'));
            
            document.getElementById('page-' + pageId).style.display = 'block';
            
            const activeNav = document.getElementById('nav-' + pageId);
            if (activeNav) activeNav.classList.add('active');

            if (pageId === 'map') {
                setTimeout(() => { map.invalidateSize(); }, 200);
            }

            if (pageId === 'dashboard') {
                // Muat data dashboard setiap kali halaman dibuka
                loadDashboardData();
            }
        }

        // Setup Basis Peta Utama Jawa Tengah
        const map = L.map('map').setView([-7.3000, 110.1000], 9);

        const osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        });

        const topo = L.tileLayer('https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png', {
            maxZoom: 17,
            attribution: 'Map data: &copy; OpenStreetMap contributors, SRTM | Map style: &copy; OpenTopoMap (CC-BY-SA)'
        });

        const satellite = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            attribution: 'Tiles &copy; Esri &mdash; Source: Esri, Maxar, Earthstar Geographics, and the GIS User Community',
            maxZoom: 19
        });

        const baseLayers = {
            'OpenStreetMap': osm,
            'OpenTopoMap': topo,
            'Esri Satellite': satellite
        };

        osm.addTo(map);

        const drawnItems = new L.FeatureGroup();
        map.addLayer(drawnItems);

        const layerControl = L.control.layers(baseLayers, { 'Digitasi Spasial': drawnItems }, { position: 'topleft', collapsed: false });
        layerControl.addTo(map);

        const drawControl = new L.Control.Draw({
            draw: { circle: false, circlemarker: false, rectangle: false },
            edit: { featureGroup: drawnItems, remove: false }
        });
        map.addControl(drawControl);

        let activeLayer = null;
        let activeType = null;
        let isEditing = false;
        let activeId = null;

        // Converter Objek Leaflet ke format WKT Database PostGIS
        function convertToWKT(layer, type) {
            if (type === 'marker') {
                const latlng = layer.getLatLng();
                return `POINT (${latlng.lng.toFixed(6)} ${latlng.lat.toFixed(6)})`;
            }
            if (type === 'polyline') {
                const latlngs = layer.getLatLngs();
                const coords = latlngs.map(ll => `${ll.lng.toFixed(6)} ${ll.lat.toFixed(6)}`).join(', ');
                return `LINESTRING (${coords})`;
            }
            if (type === 'polygon') {
                const latlngs = layer.getLatLngs()[0];
                const coords = latlngs.map(ll => `${ll.lng.toFixed(6)} ${ll.lat.toFixed(6)}`).join(', ');
                const firstCoord = `${latlngs[0].lng.toFixed(6)} ${latlngs[0].lat.toFixed(6)}`;
                return `POLYGON ((${coords}, ${firstCoord}))`;
            }
            return '';
        }

        // Event handler saat menggambar manual
        map.on(L.Draw.Event.CREATED, function (e) {
            activeLayer = e.layer;
            activeType = e.layerType;
            isEditing = false;
            
            // Sembunyikan kontrol upload berkas otomatis jika melakukan digitasi manual
            document.getElementById('labelImportFile').style.display = 'none';
            document.getElementById('spatial_file_input').style.display = 'none';
            document.getElementById('btn-parse-geojson').style.display = 'none';
            
            drawnItems.addLayer(activeLayer);
            openModal();
        });

        // Membuka modal khusus mode Import File (Mendukung upload langsung berkas GPX / GeoJSON)
        function triggerImportMode() {
            isEditing = false;
            if (activeLayer) { drawnItems.removeLayer(activeLayer); }
            activeLayer = null;
            activeType = null;
            
            document.getElementById('spatialForm').reset();
            document.getElementById('modalTitle').innerText = "Import GPX / GeoJSON File";
            document.getElementById('labelPhoto').innerText = "Photo Lokasi Lapangan (Opsional)";
            document.getElementById('geometry').value = "Menunggu file diunggah...";
            
            // Tampilkan komponen unggah file eksternal
            document.getElementById('labelImportFile').style.display = 'block';
            document.getElementById('spatial_file_input').style.display = 'block';
            document.getElementById('btn-parse-geojson').style.display = 'block';
            
            document.getElementById('spatialModal').style.display = 'block';
        }

        // EKSTENSI BARU: Fungsi menangkap file yang dimasukkan user ke File Input
        function processSelectedFile(event) {
            const file = event.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function(e) {
                const fileContent = e.target.result;
                // Masukkan teks mentahan berkas ke dalam textarea otomatis
                document.getElementById('additional_json').value = fileContent;
                // Jalankan mesin pembaca data spasial otomatis
                parseAndPlotData();
            };
            reader.readAsText(file);
        }

        // EKSTENSI BARU: Mesin Parser untuk mendeteksi berkas GeoJSON ATAU file GPX (XML) sekaligus
        function parseAndPlotData() {
            let text = document.getElementById('additional_json').value.trim();
            if (!text) {
                notify('warning', 'Kolom teks kosong! Masukkan teks string atau pilih file.');
                return;
            }

            let geojsonObj = null;

            // Akal-akalan ("<" + "?xml") dilakukan agar linter PHP/Blade tidak mengira ini tag short-open PHP
            if (text.startsWith("<" + "?xml") || text.includes("<gpx") || text.includes("<trk")) {
                try {
                    let parser = new DOMParser();
                    let xmlDoc = parser.parseFromString(text, "text/xml");
                    
                    // Ekstraksi Jalur Polylines dari tag GPX <trkpt>
                    let trkpts = xmlDoc.getElementsByTagName("trkpt");
                    if (trkpts.length > 0) {
                        let coordinates = [];
                        for (let i = 0; i < trkpts.length; i++) {
                            let lat = parseFloat(trkpts[i].getAttribute("lat"));
                            let lon = parseFloat(trkpts[i].getAttribute("lon"));
                            coordinates.push([lon, lat]); // Format koordinat GeoJSON adalah [Bujur/Lon, Lintang/Lat]
                        }
                        geojsonObj = {
                            type: "Feature",
                            geometry: { type: "LineString", coordinates: coordinates },
                            properties: {}
                        };
                    } else {
                        // Jika tidak ada jalur, cek apakah ini kumpulan Waypoints tunggal <wpt> (Points)
                        let wpts = xmlDoc.getElementsByTagName("wpt");
                        if (wpts.length > 0) {
                            let lat = parseFloat(wpts[0].getAttribute("wpts"));
                            let lon = parseFloat(wpts[0].getAttribute("lon"));
                            geojsonObj = {
                                type: "Feature",
                                geometry: { type: "Point", coordinates: [lon, lat] },
                                properties: {}
                            };
                        }
                    }

                    if (!geojsonObj) {
                        notify('warning', 'File GPX tidak memiliki data koordinat trackpoints (<trkpt>) atau waypoints (<wpt>) yang dapat dibaca!');
                        return;
                    }

                    // Konversi isi textarea menjadi struktur GeoJSON yang seragam agar sesuai kolom DB
                    document.getElementById('additional_json').value = JSON.stringify(geojsonObj);

                } catch (e) {
                    notify('danger', 'Gagal membaca struktur file GPX: ' + e.message);
                    return;
                }
            } else {
                // Dianggap sebagai file GeoJSON murni
                try {
                    geojsonObj = JSON.parse(text);
                } catch (e) {
                    notify('danger', 'Format dokumen tidak dikenali! Pastikan berkas berformat GPX atau GeoJSON valid.');
                    return;
                }
            }

            // Mem-plot data spasial hasil pembacaan berkas langsung ke layar Leaflet Map
            try {
                if (activeLayer) { drawnItems.removeLayer(activeLayer); }

                const geojsonLayer = L.geoJSON(geojsonObj);
                const layers = geojsonLayer.getLayers();

                if (layers.length === 0) {
                    notify('warning', 'Geometri kosong, tidak ada titik/garis yang bisa ditarik.');
                    return;
                }

                const importedLayer = layers[0];
                let type = '';

                if (importedLayer instanceof L.Marker) { type = 'marker'; }
                else if (importedLayer instanceof L.Polyline && !(importedLayer instanceof L.Polygon)) { type = 'polyline'; }
                else if (importedLayer instanceof L.Polygon) { type = 'polygon'; }

                if (!type) {
                    notify('danger', 'Tipe data spasial file ini tidak didukung sistem.');
                    return;
                }

                activeLayer = importedLayer;
                activeType = type;
                drawnItems.addLayer(activeLayer);

                // Sinkronisasi isian rumusan WKT ke kotak form input
                document.getElementById('geometry').value = convertToWKT(activeLayer, activeType);

                // Animasi peluncuran kamera autofocus ke lokasi objek baru
                if (type === 'marker') {
                    map.flyTo(activeLayer.getLatLng(), 14);
                } else {
                    map.fitBounds(activeLayer.getBounds());
                }

                notify('success', 'Luar biasa! Berkas berhasil diparsing dan dipetakan ke sistem peta Jawa Tengah!');

            } catch (error) {
                notify('danger', 'Gagal merender peta spasial: ' + error.message);
            }
        }

        function openModal() {
            let typeName = activeType === 'marker' ? 'Point' : activeType === 'polyline' ? 'Polyline' : 'Polygon';
            document.getElementById('modalTitle').innerText = isEditing ? `Edit ${typeName}` : `Input ${typeName}`;
            document.getElementById('labelPhoto').innerText = `Photo Jalur (${typeName})`;
            
            document.getElementById('geometry').value = convertToWKT(activeLayer, activeType);
            
            document.getElementById('spatialModal').style.display = 'block';
        }

        function closeModal() {
            document.getElementById('spatialModal').style.display = 'none';
            document.getElementById('spatialForm').reset();
            if (!isEditing && activeLayer) {
                drawnItems.removeLayer(activeLayer);
            }
            activeLayer = null;
        }

        // PERBAIKAN UTAMA: Manajemen Pengiriman Berkas Foto dan Penayangan di Pop-up Leaflet
        async function saveSpatialData(event) {
            event.preventDefault();

            const name = document.getElementById('name').value;
            const description = document.getElementById('description').value;
            const geojsonData = activeLayer.toGeoJSON().geometry;
            const photoInput = document.getElementById('photo');
            const additionalJson = document.getElementById('additional_json').value;
            const geometryWkt = document.getElementById('geometry').value; // Mengambil string WKT

            const formData = new FormData();
            formData.append('name', name);
            formData.append('description', description);
            formData.append('geo_json', JSON.stringify(geojsonData));
            formData.append('geometry', geometryWkt); // Selalu ikutkan parameter geometry WKT untuk validasi Laravel
            formData.append('additional_json', additionalJson);

            let previewDataUrl = null;
            if (photoInput.files.length > 0) {
                const file = photoInput.files[0];
                // Lampirkan berkas dengan dua kunci umum untuk kompatibilitas backend
                formData.append('photo', file);
                formData.append('image', file);

                // Baca sebagai data URL agar preview tetap stabil saat popup dire-render
                previewDataUrl = await new Promise((resolve) => {
                    const reader = new FileReader();
                    reader.onload = function(e) { resolve(e.target.result); };
                    reader.onerror = function() { resolve(null); };
                    reader.readAsDataURL(file);
                });
            }

            // Siapkan tampilan popup sementara dengan previewDataUrl (persistent string)
            let imgHtmlPreview = '';
            if (previewDataUrl) {
                imgHtmlPreview = `<br><img src="${previewDataUrl}" style="width:100%; max-width:220px; margin-top:8px; border-radius:4px; display:block; box-shadow: 0 1px 3px rgba(0,0,0,0.2);">`;
            }

            // Simpan metadata pada layer agar popup bisa menampilkan gambar saat dibuka ulang
            activeLayer.dbType = activeType;
            activeLayer.dbName = name;
            activeLayer.dbDesc = description;
            activeLayer.dbAdditionalJson = additionalJson;
            if (previewDataUrl) activeLayer.dbImage = previewDataUrl;

            activeLayer.bindPopup(`
                <b>${name}</b><br>${description}${imgHtmlPreview}<br>
                <div class="popup-buttons">
                    <button class="btn btn-warning btn-sm" onclick="editExistingLayer(${activeLayer._leaflet_id})">✏️ Edit</button>
                    <button class="btn btn-danger btn-sm" onclick="deleteExistingLayer(${activeLayer._leaflet_id})">🗑️ Hapus</button>
                </div>
            `).openPopup();

            let apiUrl = '/api/' + (activeType === 'marker' ? 'points' : activeType === 'polyline' ? 'polylines' : 'polygons');

            if (isEditing) {
                apiUrl += `/${activeId}`;
                formData.append('_method', 'PUT');
            }

            try {
                const res = await fetch(apiUrl, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: formData
                });

                const data = await res.json();

                if (data.status === 'success' || data.success === true) {
                    notify('success', data.message || 'Data berhasil disimpan!');

                    const dbId = isEditing ? activeId : data.id;
                    activeLayer.dbId = dbId;

                    // Coba ambil URL gambar dari response backend
                    let finalImageUrl = data.image_url || data.photo_url || data.photo || data.path || data.image;
                    if (finalImageUrl && !finalImageUrl.startsWith('http://') && !finalImageUrl.startsWith('https://') && !finalImageUrl.startsWith('/')) {
                        finalImageUrl = '/storage/' + finalImageUrl;
                    }

                    // Tetapkan url gambar final ke layer (prioritaskan server, fallback ke preview lokal)
                    if (finalImageUrl) {
                        activeLayer.dbImage = finalImageUrl;
                    }

                    // Bangun ulang isi popup menggunakan yang tersimpan pada layer
                    const imageToShow = activeLayer.dbImage ? `<br><img src="${activeLayer.dbImage}" style="width:100%; max-width:220px; margin-top:8px; border-radius:4px; display:block; box-shadow: 0 1px 3px rgba(0,0,0,0.2);">` : '';

                    activeLayer.setPopupContent(`
                        <b>${name}</b><br>${description}${imageToShow}<br>
                        <div class="popup-buttons">
                            <button class="btn btn-warning btn-sm" onclick="editExistingLayer(${activeLayer._leaflet_id})">✏️ Edit</button>
                            <button class="btn btn-danger btn-sm" onclick="deleteExistingLayer(${activeLayer._leaflet_id})">🗑️ Hapus</button>
                        </div>
                    `);

                    document.getElementById('spatialModal').style.display = 'none';
                    document.getElementById('spatialForm').reset();
                    try { loadDashboardData(); } catch(e) { console.warn('Load dashboard failed after save', e); }
                } else {
                    notify('danger', data.message || 'Gagal memproses data.');
                }
            } catch (error) {
                console.error('Error:', error);
                notify('danger', 'Terjadi kendala saat melakukan komunikasi dengan server database.');
            }
        }

        window.editExistingLayer = function(leafletId) {
            const layer = drawnItems.getLayer(leafletId);
            activeLayer = layer;
            activeType = layer.dbType;
            activeId = layer.dbId;
            isEditing = true;

            document.getElementById('labelImportFile').style.display = 'none';
            document.getElementById('spatial_file_input').style.display = 'none';
            document.getElementById('btn-parse-geojson').style.display = 'none';
            
            document.getElementById('name').value = layer.dbName;
            document.getElementById('description').value = layer.dbDesc;
            document.getElementById('additional_json').value = layer.dbAdditionalJson || '';
            
            openModal();
        };

        window.deleteExistingLayer = async function(leafletId) {
            if (await confirmAction('Apakah kamu yakin ingin menghapus fitur ini dari database?', 'Hapus')) {
                const layer = drawnItems.getLayer(leafletId);
                const type = layer.dbType;
                const dbId = layer.dbId;

                let apiUrl = '/api/' + (type === 'marker' ? 'points' : type === 'polyline' ? 'polylines' : 'polygons') + `/${dbId}`;

                fetch(apiUrl, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success' || data.success === true) {
                        notify('success', data.message || 'Data sukses terhapus.');
                        drawnItems.removeLayer(layer);
                    } else {
                        notify('danger', 'Gagal menghapus data.');
                    }
                })
                .catch(error => console.error('Error:', error));
            }
        };

        // --- Dashboard Integration: load counts and list from API and render chart/table ---
        async function loadDashboardData() {
            // Show loading placeholders
            document.getElementById('pointsCount').innerText = '...';
            document.getElementById('polylinesCount').innerText = '...';
            document.getElementById('polygonsCount').innerText = '...';

            try {
                const [pointsRes, polylinesRes, polygonsRes] = await Promise.all([
                    fetch('/api/points'),
                    fetch('/api/polylines'),
                    fetch('/api/polygons')
                ]);

                const points = await (pointsRes.ok ? pointsRes.json() : []);
                const polylines = await (polylinesRes.ok ? polylinesRes.json() : []);
                const polygons = await (polygonsRes.ok ? polygonsRes.json() : []);

                const pCount = Array.isArray(points) ? points.length : (points.count || 0);
                const lCount = Array.isArray(polylines) ? polylines.length : (polylines.count || 0);
                const gCount = Array.isArray(polygons) ? polygons.length : (polygons.count || 0);

                document.getElementById('pointsCount').innerText = pCount;
                document.getElementById('polylinesCount').innerText = lCount;
                document.getElementById('polygonsCount').innerText = gCount;

                const nowStr = new Date().toLocaleString();
                document.getElementById('pointsUpdated').innerText = nowStr;
                document.getElementById('polylinesUpdated').innerText = nowStr;
                document.getElementById('polygonsUpdated').innerText = nowStr;

                renderCountsChart(pCount, lCount, gCount);
                populateFeaturesTable(points, polylines, polygons);

                // Update todo list: mark first task completed
                try { /* best-effort: inform server-side if implemented */ } catch(e){}

            } catch (error) {
                console.error('Gagal memuat data dashboard:', error);
                notify('danger', 'Gagal mengambil data dashboard dari server. Periksa koneksi atau endpoint API.');
            }
        }

        function populateFeaturesTable(points, polylines, polygons) {
            const tbody = document.getElementById('featuresTableBody');
            tbody.innerHTML = '';

            const rows = [];

            function pushItems(items, typeName) {
                if (!Array.isArray(items)) return;
                items.forEach(item => rows.push({ item, typeName }));
            }

            pushItems(points, 'Point');
            pushItems(polylines, 'Polyline');
            pushItems(polygons, 'Polygon');

            if (rows.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted">Belum ada data spasial tersimpan.</td></tr>';
                return;
            }

            rows.forEach((r, idx) => {
                const item = r.item;
                const id = item.id || item._id || idx+1;
                const name = item.name || item.title || ('Fitur ' + id);
                const desc = item.description || item.desc || item.keterangan || '-';
                const geomType = r.typeName.toUpperCase();

                const tr = document.createElement('tr');

                const tdNo = document.createElement('td');
                tdNo.className = 'text-muted';
                tdNo.textContent = idx+1;

                const tdName = document.createElement('td');
                tdName.className = 'fw-bold';
                tdName.innerHTML = escapeHtml(name);

                const tdDesc = document.createElement('td');
                tdDesc.innerHTML = escapeHtml(desc);

                const tdGeom = document.createElement('td');
                const badge = document.createElement('span');
                badge.className = (geomType==='POINT'?'badge bg-primary':(geomType==='POLYLINE'?'badge bg-success':'badge bg-warning'));
                badge.textContent = geomType;
                tdGeom.appendChild(badge);

                const tdActions = document.createElement('td');
                const btnView = document.createElement('button');
                btnView.className = 'btn btn-sm btn-outline-secondary me-1';
                btnView.textContent = 'Lihat Peta';
                btnView.addEventListener('click', () => showFeatureOnMap(r.typeName, item));

                const btnDel = document.createElement('button');
                btnDel.className = 'btn btn-sm btn-danger';
                btnDel.textContent = 'Hapus';
                btnDel.addEventListener('click', () => deleteFeatureFromTable(r.typeName, item));

                tdActions.appendChild(btnView);
                tdActions.appendChild(btnDel);

                tr.appendChild(tdNo);
                tr.appendChild(tdName);
                tr.appendChild(tdDesc);
                tr.appendChild(tdGeom);
                tr.appendChild(tdActions);

                tbody.appendChild(tr);
            });
        }

        function escapeHtml(s) { if (!s) return ''; return String(s).replace(/[&<>"']/g, function(c){ return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":"&#39;"}[c]; }); }

        async function deleteFeatureFromTable(typeName, item) {
            const confirmed = await confirmAction('Hapus fitur dari database?', 'Hapus');
            if (!confirmed) return;
            const id = item.id || item._id;
            if (!id) { notify('warning', 'ID tidak tersedia, tidak bisa menghapus.'); return; }
            const apiUrl = '/api/' + (typeName==='Point' ? 'points' : typeName==='Polyline' ? 'polylines' : 'polygons') + '/' + id;
            fetch(apiUrl, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') } })
            .then(r => r.json())
            .then(j => {
                if (j && (j.status==='success' || j.success===true)) {
                    notify('success', 'Berhasil dihapus');
                    if (activeLayer && activeLayer.dbId === id) {
                        drawnItems.removeLayer(activeLayer);
                        activeLayer = null;
                        activeType = null;
                        activeId = null;
                    }
                    loadDashboardData();
                } else notify('danger', 'Gagal menghapus');
            })
            .catch(e => { console.error(e); notify('danger', 'Terjadi kesalahan saat menghapus'); });
        }

        function showFeatureOnMap(typeName, item) {
            // Pindah ke halaman peta
            switchPage('map');
            setTimeout(() => {
                try {
                    // Hapus layer sementara jika ada
                    if (activeLayer) { drawnItems.removeLayer(activeLayer); activeLayer = null; }

                    // Preferensi properti: geo_json, geometry, additional_json
                    let geo = item.geo_json || item.geometry || item.additional_json || item.geojson || item.geoJson;
                    let parsed = null;
                    if (typeof geo === 'string') {
                        try { parsed = JSON.parse(geo); }
                        catch(e) { parsed = null; }
                    } else if (typeof geo === 'object' && geo !== null) parsed = geo;

                    if (!parsed) {
                        notify('warning', 'Geom tidak tersedia pada item ini.');
                        return;
                    }

                    const geojsonLayer = L.geoJSON(parsed);
                    const layers = geojsonLayer.getLayers();
                    if (layers.length === 0) { notify('warning', 'Tidak ada geometri untuk dirender.'); return; }

                    const importedLayer = layers[0];
                    activeLayer = importedLayer;
                    activeType = (typeName==='Point' ? 'marker' : typeName==='Polyline' ? 'polyline' : 'polygon');
                    activeId = item.id || item._id || null;
                    activeLayer.dbId = activeId;
                    activeLayer.dbType = activeType;
                    activeLayer.dbName = item.name || item.title || '';
                    activeLayer.dbDesc = item.description || item.desc || '';
                    drawnItems.addLayer(activeLayer);

                    if (activeType === 'marker') map.flyTo(activeLayer.getLatLng(), 14);
                    else map.fitBounds(activeLayer.getBounds());

                    // Bind popup with info
                    activeLayer.bindPopup(`<b>${escapeHtml(item.name || item.title || '')}</b><br>${escapeHtml(item.description || item.desc || '')}`).openPopup();
                } catch (e) { console.error(e); notify('danger', 'Gagal menampilkan fitur ke peta.'); }
            }, 250);
        }

        function renderCountsChart(points, polylines, polygons) {
            const ctx = document.getElementById('countsChart');
            if (!ctx) return;
            try {
                if (window._countsChart) { window._countsChart.data.datasets[0].data = [points, polylines, polygons]; window._countsChart.update(); return; }
                window._countsChart = new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Points','Polylines','Polygons'],
                        datasets: [{ data: [points, polylines, polygons], backgroundColor: ['#0d6efd','#198754','#ffc107'] }]
                    },
                    options: { plugins: { legend: { position: 'bottom' } } }
                });
            } catch (e) { console.error('Chart error', e); }
        }

        function notify(type, message) {
            const toastId = 'toast-' + Date.now() + Math.random().toString(36).substr(2, 5);
            const toast = document.createElement('div');
            toast.className = `toast align-items-center text-bg-${type} border-0`;
            toast.id = toastId;
            toast.role = 'alert';
            toast.ariaLive = 'assertive';
            toast.ariaAtomic = 'true';
            toast.innerHTML = `
                <div class="d-flex">
                    <div class="toast-body">${escapeHtml(message)}</div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            `;
            document.getElementById('toastContainer').appendChild(toast);
            const bsToast = new bootstrap.Toast(toast, { delay: 4000 });
            bsToast.show();
            toast.addEventListener('hidden.bs.toast', () => toast.remove());
        }

        function confirmAction(message, acceptText) {
            return new Promise(resolve => {
                const modalEl = document.getElementById('confirmModal');
                const modalBody = document.getElementById('confirmModalBody');
                const modalAccept = document.getElementById('confirmModalAccept');
                modalBody.textContent = message;
                modalAccept.textContent = acceptText || 'Ya';

                const bsModal = new bootstrap.Modal(modalEl);
                const handler = () => {
                    resolve(true);
                    modalAccept.removeEventListener('click', handler);
                };

                modalAccept.addEventListener('click', handler);
                modalEl.addEventListener('hidden.bs.modal', () => {
                    resolve(false);
                    modalAccept.removeEventListener('click', handler);
                }, { once: true });

                bsModal.show();
            });
        }

        function handleLoginSubmit() {
            notify('success', 'Login berhasil (Simulasi)');
            switchPage('map');
        }

        function handleRegisterSubmit() {
            notify('success', 'Registrasi berhasil (Simulasi)');
            switchPage('login');
        }
    </script>
</body>
</html>