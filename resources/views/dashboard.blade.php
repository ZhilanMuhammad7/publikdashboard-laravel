<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PLN UP3 Dumai - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
    :root {
        --pln-blue: #15677b;
        --pln-light-blue: #179fb7;
        --pln-gradient: linear-gradient(135deg, var(--pln-blue) 0%, var(--pln-light-blue) 100%);
        --card-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        --card-hover-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
        --border-radius: 12px;
    }

    body {
        background-color: #f8fafc;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        color: #334155;
    }

    /* Navbar Styling */
    .navbar-brand {
        font-weight: 700;
        font-size: 1.25rem;
    }



    /* Header Section */
    .welcome-header {
        font-weight: 700;
        color: var(--pln-blue);
        font-size: 1.75rem;
    }

    .welcome-subtitle {
        font-size: 0.95rem;
        max-width: 600px;
    }

    #currentDateTime {
        background: var(--pln-gradient);
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
        font-weight: 600;
        font-size: 0.95rem;
    }

    /* Marquee */
    .marquee-text {
        background: linear-gradient(90deg, #f0f9ff 0%, #e0f2fe 100%);
        border-left: 4px solid var(--pln-light-blue);
        border-radius: 4px;
        padding: 8px 0;
        margin-bottom: 1.5rem;
    }

    .marquee-text marquee {
        color: #0c4a6e;
        font-weight: 500;
        font-size: 0.9rem;
    }

    /* Card Styling */
    .card-custom {
        border: none;
        border-radius: var(--border-radius);
        box-shadow: var(--card-shadow);
        transition: all 0.3s ease;
        margin-bottom: 1.5rem;
        overflow: hidden;
    }

    .card-custom:hover {
        box-shadow: var(--card-hover-shadow);
        transform: translateY(-2px);
    }

    .card-content {
        padding: 1.25rem;
    }

    .card-title {
        display: flex;
        align-items: center;
        font-weight: 600;
        color: var(--pln-blue);
        margin-bottom: 1rem;
        font-size: 1rem;
    }

    .card-title i {
        margin-right: 8px;
        font-size: 1.1rem;
    }

    /* Room Availability */
    .room-image {
        border-radius: 8px;
        transition: transform 0.3s ease;
    }

    .room-image:hover {
        transform: scale(1.05);
    }

    /* Network Status */
    .network-status {
        padding: 0.5rem 0;
    }

    .status-indicator {
        display: inline-block;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        margin-right: 6px;
    }

    .status-online {
        background-color: #10b981;
    }

    .status-warning {
        background-color: #f59e0b;
    }

    .status-offline {
        background-color: #ef4444;
    }

    /* Statistics */
    .stat-number {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--pln-blue);
        line-height: 1.2;
    }

    .stat-label {
        font-size: 0.75rem;
        color: #64748b;
        margin-top: 4px;
    }

    /* Weather */
    .weather-icon i {
        font-size: 2.5rem;
        color: #f59e0b;
        margin-bottom: 0.5rem;
    }

    /* Carousel */
    .documentation-card .carousel-item {
        height: 280px;
        border-radius: 8px;
        overflow: hidden;
    }

    .documentation-card .carousel-item img {
        object-fit: cover;
        height: 100%;
    }

    .carousel-caption {
        background: linear-gradient(to top, rgba(0, 0, 0, 0.7) 0%, transparent 100%);
        bottom: 0;
        left: 0;
        right: 0;
        padding: 1.5rem 1rem 1rem;
    }

    .carousel-indicators {
        bottom: 10px;
    }

    .carousel-indicators button {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        margin: 0 4px;
    }

    /* Motivation Box */
    .motivation-box {
        background: linear-gradient(135deg, #f0f9ff 0%, #e0f7fa 100%);
        border-left: 4px solid var(--pln-light-blue);
    }

    /* Lists and Tables */
    .list-group-item {
        border: none;
        padding: 0.75rem 0.5rem;
        font-size: 0.85rem;
        border-bottom: 1px solid #f1f5f9 !important;
    }

    .list-group-item:last-child {
        border-bottom: none !important;
    }

    .table {
        font-size: 0.8rem;
        margin-bottom: 0;
    }

    .table thead th {
        background-color: #f1f5f9;
        color: var(--pln-blue);
        font-weight: 600;
        border-bottom: 1px solid #e2e8f0;
        padding: 0.5rem;
    }

    .table tbody td {
        padding: 0.5rem;
        vertical-align: middle;
    }

    /* Announcement Highlights */
    .announcement-highlight {
        background: #f8fafc;
        border-radius: 8px;
        padding: 0.75rem;
        margin-bottom: 1rem;
        border-left: 3px solid var(--pln-light-blue);
    }

    /* Badges */
    .badge {
        font-size: 0.7rem;
        padding: 0.25rem 0.5rem;
    }

    /* Text Sizes */
    .small-text {
        font-size: 0.85rem;
    }

    .x-small-text {
        font-size: 0.75rem;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .welcome-header {
            font-size: 1.5rem;
        }

        .documentation-card .carousel-item {
            height: 200px;
        }

        .card-content {
            padding: 1rem;
        }
    }
    </style>
</head>

<body>
    <div class="container-fluid">
        <!-- Navigation Bar -->
        <nav class="navbar navbar-expand-lg navbar-dark mb-3" style="background: var(--pln-gradient)">
            <div class="container-fluid">
                <a class="navbar-brand d-flex align-items-center" href="#">
                    <img src="{{ asset('assets/images/Logo_PLN.png') }}" alt="Logo PLN" height="50" class="me-2"
                        style="object-fit: contain;">
                    <span class="fw-bold">PLN UP3 Dumai</span>

                </a>
                <div class="d-flex">
                    <div class="dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center text-white" href="#"
                            id="profileDropdown" role="button" data-bs-toggle="dropdown">
                            <img src="https://cdn-icons-png.freepik.com/512/8345/8345328.png" alt="Profile"
                                class="rounded-circle" width="32" height="32">
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
                            @auth
                            <li><a class="dropdown-item" href="{{ url('admin') }}"><i class="bi bi-speedometer2"></i>
                                    Dashboard Admin</a></li>
                            <li>
                                <a class="dropdown-item" href="{{ route('logout') }}"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="bi bi-box-arrow-right"></i> Logout
                                </a>
                            </li>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                            @else
                            <li><a class="dropdown-item" href="{{ route('login') }}"><i class="bi bi-person-plus"></i>
                                    Login</a></li>
                            @endauth
                        </ul>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Header Section -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h3 class="welcome-header mb-0">Hi, Selamat Datang</h3>
                <p class="text-muted mb-0 welcome-subtitle">PLN Dashboard adalah monitor informasi terbaru seputar
                    operasional dan layanan</p>
            </div>
            <div id="currentDateTime" class="text-muted fw-bold text-end"></div>
        </div>

        <!-- Marquee -->
        <div class="marquee-text">
            <marquee behavior="scroll" direction="left" scrollamount="5">
                🔔 Selamat Datang di PLN DashBoard UP3 Dumai Kota | Informasi terbaru akan diperbarui otomatis setiap 30
                detik | Tetap semangat melayani 💡⚡
            </marquee>
        </div>

        <!-- Main Content -->
        <div class="row">
            <!-- Left Column -->
            <div class="col-lg-3 col-md-6 order-lg-1 order-md-1 order-sm-2">
                <!-- Room Availability -->
                <div class="card card-custom">
                    <div class="card-content">
                        <h6 class="card-title justify-content-center"><i class="bi bi-building"></i> Ruangan Rapat</h6>
                        <div class="d-flex justify-content-around align-items-center">
                            @foreach($roomAvailability as $availability)
                            <div class="text-center">
                                @php
                                $color = $availability['is_currently_booked'] ? 'DC3545' : '28A745';
                                $statusText = $availability['is_currently_booked'] ? 'Dipakai' : 'Tersedia';
                                $roomName = $availability['room']->name;
                                @endphp
                                <img src="https://placehold.co/100x45/{{ $color }}/FFFFFF?text={{ urlencode($roomName) }}"
                                    class="room-image" alt="{{ $roomName }}">
                                <small class="d-block x-small-text mt-1">{{ $roomName }}</small>
                                <small class="d-block x-small-text fw-bold"
                                    style="color: #{{ $color }}">{{ $statusText }}</small>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Network Status -->
                <!-- <div class="card card-custom">
                    <div class="card-content text-center">
                        <h6 class="card-title justify-content-center"><i class="bi bi-wifi"></i> Status Jaringan</h6>
                        @php
                        $connected = $connected ?? false;
                        $nama_jaringan = $nama_jaringan ?? 'Tidak Tersambung';
                        $kualitas = $kualitas ?? 'Buruk';
                        $ping_ms = $ping_ms ?? 0;
                        @endphp
                        <div class="network-status">
                            <p class="mb-1"><strong>{{ $nama_jaringan }}</strong></p>
                            @if(!$connected)
                            <p class="text-danger fw-bold mb-0"><span
                                    class="status-indicator status-offline"></span>Tidak Tersambung</p>
                            <small class="x-small-text">Periksa koneksi</small>
                            @elseif($kualitas === 'Baik')
                            <p class="text-success fw-bold mb-0"><span
                                    class="status-indicator status-online"></span>Tersambung</p>
                            <small class="x-small-text">Koneksi stabil ({{ $ping_ms }} ms)</small>
                            @else
                            <p class="text-warning fw-bold mb-0"><span
                                    class="status-indicator status-warning"></span>Tersambung</p>
                            <small class="x-small-text">Kualitas perlu diperbaiki</small>
                            @endif
                        </div>
                    </div>
                </div> -->

                <!-- Statistics -->
                <div class="card card-custom">
                    <div class="card-content">
                        <h6 class="card-title justify-content-center"><i class="bi bi-bar-chart"></i> Statistik</h6>
                        <div class="row text-center">
                            <div class="col-3">
                                <div class="stat-number">{{ $total_pengumuman ?? 0 }}</div>
                                <div class="stat-label">Pengumuman</div>
                            </div>
                            <div class="col-3">
                                <div class="stat-number">{{ $total_agenda ?? 0 }}</div>
                                <div class="stat-label">Agenda</div>
                            </div>
                            <div class="col-3">
                                <div class="stat-number">{{ $total_gangguan ?? 0 }}</div>
                                <div class="stat-label">Gangguan</div>
                            </div>
                            <div class="col-3">
                                <div class="stat-number">{{ $total_karyawan ?? 0 }}</div>
                                <div class="stat-label">Karyawan</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Weather -->
                <div class="card card-custom">
                    <div class="card-content text-center">
                        <h6 class="card-title justify-content-center"><i class="bi bi-cloud-sun"></i> Cuaca Dumai</h6>
                        <div class="weather-icon">
                            @php
                            $icon = $cuaca['icon'] ?? '01d';
                            $iconClass = 'bi bi-sun';
                            if (str_starts_with($icon,'02') || str_starts_with($icon,'03') ||
                            str_starts_with($icon,'04')) $iconClass = 'bi bi-cloud';
                            elseif (str_starts_with($icon,'09') || str_starts_with($icon,'10')) $iconClass = 'bi
                            bi-cloud-rain';
                            elseif (str_starts_with($icon,'11')) $iconClass = 'bi bi-lightning';
                            elseif (str_starts_with($icon,'13')) $iconClass = 'bi bi-snow';
                            elseif (str_starts_with($icon,'50')) $iconClass = 'bi bi-water';
                            @endphp
                            <i class="{{ $iconClass }}"></i>
                        </div>
                        <p class="mb-0 small-text">{{ $cuaca['desc'] ?? 'Tidak tersedia' }}</p>
                        <p class="mb-1 text-primary fw-bold fs-5">{{ $cuaca['temp'] ?? '-' }}°C</p>
                        <small class="text-muted x-small-text">
                            Kelembaban: {{ $cuaca['humidity'] ?? 'N/A' }}% |
                            Angin: {{ $cuaca['wind'] ?? 'N/A' }} m/s
                        </small>
                    </div>
                </div>
            </div>

            <!-- Middle Column -->
            <div class="col-lg-6 col-md-6 order-lg-2 order-md-2 order-sm-1">
                <!-- Documentation Carousel -->
                <div class="card card-custom documentation-card">
                    <div class="card-content">
                        <h6 class="card-title"><i class="bi bi-images"></i> Dokumentasi Kegiatan</h6>
                        <div id="carouselRuanganHero" class="carousel slide" data-bs-ride="carousel"
                            data-bs-interval="3000">
                            <div class="carousel-inner">
                                @forelse($documentationRooms as $index => $room)
                                <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                    <img src="{{ $room->gambar_url }}" class="d-block w-100"
                                        alt="{{ $room->nama_ruang }}">
                                    <div class="carousel-caption d-none d-md-block text-start">
                                        <h5 class="mb-1">{{ $room->nama_ruang }}</h5>
                                        @if($room->deskripsi)
                                        <p class="mb-0">{{ \Illuminate\Support\Str::limit($room->deskripsi, 120) }}</p>
                                        @endif
                                    </div>
                                </div>
                                @empty
                                <div class="carousel-item active">
                                    <div class="text-center py-5">
                                        <i class="bi bi-image fs-1 text-muted"></i>
                                        <p class="text-muted mt-2">Belum ada dokumentasi ruangan</p>
                                    </div>
                                </div>
                                @endforelse
                            </div>

                            @if($documentationRooms->count() > 1)
                            <button class="carousel-control-prev" type="button" data-bs-target="#carouselRuanganHero"
                                data-bs-slide="prev">
                                <span class="carousel-control-prev-icon"></span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#carouselRuanganHero"
                                data-bs-slide="next">
                                <span class="carousel-control-next-icon"></span>
                            </button>
                            <div class="carousel-indicators">
                                @foreach($documentationRooms as $i => $room)
                                <button type="button" data-bs-target="#carouselRuanganHero" data-bs-slide-to="{{ $i }}"
                                    class="{{ $i===0?'active':'' }}"></button>
                                @endforeach
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Motivation Box -->
                <div class="card card-custom motivation-box">
                    <div class="card-content">
                        <h6 class="card-title"><i class="bi bi-lightbulb"></i> Motivasi Hari Ini</h6>
                        <p id="motivasi" class="fst-italic mb-0 small-text">
                            "{{ $motivasi['quote'] ?? 'Semangat bekerja untuk melayani pelanggan!' }}"
                        </p>
                        <small class="text-muted d-block text-end mt-1">-
                            {{ $motivasi['author'] ?? 'PLN UP3 Dumai' }}</small>
                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div class="col-lg-3 col-md-12 order-lg-3 order-md-3 order-sm-3">
                <!-- Network Issues -->
                <!-- <div class="card card-custom mb-2">
                    <div class="card-content p-2">
                        <h6 class="card-title"><i class="bi bi-broadcast"></i> Informasi Gangguan</h6>
                        <div style="max-height: 300px; overflow-y: auto;">
                            <ul class="list-group list-group-flush">
                                @forelse($gangguan as $row)
                                <li class="list-group-item py-1 small">
                                    ⚠️ <strong>{{ $row->lokasi }}</strong> - {{ $row->deskripsi }}
                                    @if($row->status === 'Dalam Perbaikan')
                                    <span class="badge bg-warning">🔧 Perbaikan</span>
                                    @elseif($row->status === 'Selesai')
                                    <span class="badge bg-success">✅ Selesai</span>
                                    @else
                                    <span class="badge bg-secondary">⏳ Tertunda</span>
                                    @endif
                                </li>
                                @empty
                                <li class="list-group-item text-muted small">Tidak ada gangguan saat ini ✅</li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                </div> -->

                <!-- Announcements and Events -->
                <div class="card card-custom">
                    <div class="card-content">
                        <h6 class="card-title"><i class="bi bi-megaphone"></i> Pengumuman Terbaru</h6>
                        <div class="announcement-highlight d-flex align-items-center mb-2">
                            @if(!empty($pengumumanTerbaru))
                            <div class="flex-grow-1">
                                <p class="mb-0 fw-bold small-text">{{ $pengumumanTerbaru->judul }}</p>
                                <small
                                    class="text-muted x-small-text">{{ \Carbon\Carbon::parse($pengumumanTerbaru->tanggal)->format('d-m-Y') }}</small>
                            </div>
                            <i class="bi bi-megaphone-fill fs-5 text-warning"></i>
                            @else
                            <p class="mb-0 small-text">Belum ada pengumuman</p>
                            @endif
                        </div>

                        <h6 class="card-title"><i class="bi bi-calendar-event"></i> Agenda Terbaru</h6>
                        <div class="announcement-highlight d-flex align-items-center">
                            @if(!empty($agendaTerbaru))
                            <div class="flex-grow-1">
                                <p class="mb-0 fw-bold small-text">{{ $agendaTerbaru->kegiatan }}</p>
                                <small
                                    class="text-muted x-small-text">{{ \Carbon\Carbon::parse($agendaTerbaru->tanggal)->format('d-m-Y') }}</small>
                            </div>
                            <i class="bi bi-calendar-check-fill fs-5 text-primary"></i>
                            @else
                            <p class="mb-0 small-text">Belum ada agenda</p>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Announcements Table -->
                <div class="card card-custom">
                    <div class="card-content">
                        <h6 class="card-title"><i class="bi bi-megaphone"></i> Daftar Pengumuman</h6>
                        <div class="table-responsive">
                            <table class="table table-sm table-striped table-bordered mb-0">
                                <thead class="small-text">
                                    <tr>
                                        <th width="20%">Tanggal</th>
                                        <th width="25%">Judul</th>
                                        <th width="55%">Isi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($pengumuman as $row)
                                    <tr>
                                        <td class="x-small-text">
                                            {{ \Carbon\Carbon::parse($row->tanggal)->format('d-m-Y') }}
                                        </td>
                                        <td class="x-small-text">{{ $row->judul }}</td>
                                        <td class="x-small-text">{{ $row->isi }}</td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="3" class="text-center x-small-text">Belum ada data pengumuman</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Events Table -->
                <div class="card card-custom">
                    <div class="card-content">
                        <h6 class="card-title"><i class="bi bi-calendar-event"></i> Daftar Agenda</h6>
                        <div class="table-responsive">
                            <table class="table table-sm table-striped table-bordered mb-0">
                                <thead class="small-text">
                                    <tr>
                                        <th width="20%">Tanggal</th>
                                        <th width="15%">Jam</th>
                                        <th width="40%">Kegiatan</th>
                                        <th width="25%">Lokasi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse(($agenda ?? collect()) as $row)
                                    <tr>
                                        <td class="x-small-text">
                                            {{ \Carbon\Carbon::parse($row->tanggal)->format('d-m-Y') }}
                                        </td>
                                        <td class="x-small-text">{{ $row->jam ?? ($row->jam_mulai ?? '-') }}</td>
                                        <td class="x-small-text">{{ $row->kegiatan }}</td>
                                        <td class="x-small-text">{{ $row->lokasi ?? 'Tidak ditentukan' }}</td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="4" class="text-center x-small-text">Belum ada data agenda</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // Update current date and time
    function updateDateTime() {
        const now = new Date();
        const options = {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        };
        document.getElementById('currentDateTime').textContent = now.toLocaleDateString('id-ID', options);
    }

    // Update date time immediately and then every second
    updateDateTime();
    setInterval(updateDateTime, 1000);

    // Function to update motivation
    function updateMotivation() {
        console.log('Memperbarui motivasi...');
        fetch('{{ route("motivation.quote") }}?t=' + Date.now())
            .then(response => {
                console.log('Response received:', response);
                return response.json();
            })
            .then(data => {
                console.log('Data motivasi:', data);
                if (data.quote) {
                    document.getElementById('motivasi').innerHTML = `"${data.quote}"`;
                    const authorElement = document.querySelector('#motivasi').nextElementSibling;
                    if (authorElement) {
                        authorElement.textContent = `- ${data.author || 'PLN UP3 Dumai'}`;
                    }
                }
            })
            .catch(error => {
                console.error('Gagal memperbarui motivasi:', error);
            });
    }

    // Update motivation every 30 seconds
    setInterval(updateMotivation, 30 * 1000);

    // Add refresh button to motivation box
    // document.addEventListener('DOMContentLoaded', function() {
    //     const motivationBox = document.querySelector('.motivation-box .card-content');
    //     if (motivationBox) {
    //         const refreshBtn = document.createElement('button');
    //         refreshBtn.innerHTML = '<i class="bi bi-arrow-clockwise"></i>';
    //         refreshBtn.className = 'btn btn-sm btn-outline-secondary float-end';
    //         refreshBtn.style.cssText = 'font-size: 0.7rem; padding: 0.1rem 0.3rem; margin-top: -5px;';
    //         refreshBtn.onclick = function(e) {
    //             e.preventDefault();
    //             updateMotivation();
    //         };

    //         const titleElement = motivationBox.querySelector('.card-title');
    //         if (titleElement) {
    //             titleElement.appendChild(refreshBtn);
    //         }
    //     }
    // });
    </script>
</body>

</html>