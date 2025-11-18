<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PLN UP3 Dumai - Dashboard</title>
    <meta http-equiv="refresh" content="300">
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

        html {
            height: 100vh;
            overflow: hidden;
        }

        body {
            background-color: #f8fafc;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #334155;
            height: 100vh;
            overflow: hidden;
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
            font-size: 2rem;
        }

        .welcome-subtitle {
            font-size: 1.05rem;
            max-width: 800px;
        }

        #currentDateTime {
            font-weight: 600;
            font-size: 1rem;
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
            margin-bottom: 0.75rem;
            overflow: hidden;
        }

        .card-custom:hover {
            box-shadow: var(--card-hover-shadow);
            transform: translateY(-2px);
        }

        .card-content {
            padding: 1.15rem;
        }

        /* PERUBAHAN: Padding card-content cuaca dikecilin */
        .card-weather .card-content {
            padding: 0.75rem 1.25rem;
        }

        .card-title {
            display: flex;
            align-items: center;
            font-weight: 600;
            color: var(--pln-blue);
            margin-bottom: 1rem;
            font-size: 1.1rem;
        }

        .card-title i {
            margin-right: 8px;
            font-size: 1.1rem;
        }

        /* Room Availability */
        .room-image {
            border-radius: 8px;
            transition: transform 0.3s ease;
            max-width: 100%;
            height: auto;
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
            font-size: 0.8rem;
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
            height: 350px;
            border-radius: 8px;
            overflow: hidden;
        }

        .documentation-card .carousel-item img {
            object-fit: cover;
            height: 100%;
            width: 100%;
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
            width: 100%;
        }

        .table thead th {
            background-color: #f1f5f9;
            color: var(--pln-blue);
            font-weight: 600;
            border-bottom: 1px solid #e2e8f0;
            padding: 0.75rem 0.5rem;
            font-size: 0.9rem;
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
            font-size: 0.9rem;
        }

        .x-small-text {
            font-size: 0.8rem;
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

            .stat-number {
                font-size: 1.2rem;
            }

            .card-title {
                font-size: 1rem;
            }

            .room-image {
                max-width: 80px;
            }
        }

        @media (max-width: 576px) {
            .welcome-header {
                font-size: 1.25rem;
            }

            .card-content {
                padding: 0.75rem;
            }

            .stat-number {
                font-size: 1rem;
            }

            .card-title {
                font-size: 0.9rem;
            }

            .room-image {
                max-width: 60px;
            }

            .table-responsive-sm {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }

            .marquee-container {
                height: 200px !important;
            }

            .documentation-card .carousel-item {
                height: 150px;
            }
        }

        /* Mobile-first responsive table */
        .table-responsive-sm {
            display: block;
            width: 100%;
            overflow-x: auto;
        }

        /* Custom responsive marquee */
        .marquee-container {
            height: 300px;
            overflow: hidden;
            position: relative;
        }

        /* Responsive image */
        .img-fluid-custom {
            max-width: 100%;
            height: auto;
        }

        /* Stack columns on mobile */
        @media (max-width: 768px) {
            .col-stack-mobile {
                margin-bottom: 1rem;
            }
        }
    </style>
</head>

<body>
    <!-- <audio id="background-music" src="{{ asset('assets/audio/music.mp3') }}" loop autoplay muted>
        Browser lo gak support audio.
    </audio> -->
    <nav class="navbar navbar-expand-lg navbar-dark" style="background: var(--pln-gradient)">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="{{ asset('assets/images/Logo_PLN.png') }}" alt="Logo PLN" height="40" class="me-2"
                    style="object-fit: contain;">
                <span class="fw-bold">PLN UP3 Dumai</span>
            </a>

            <div class="d-flex align-items-center">
                <div id="currentDateTime" class="text-white fw-bold me-3"></div>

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

    <main class="container-fluid p-3 p-md-4">
        <div class="row">
            <!-- ======== KOLOM KIRI ======== -->
            <div class="col-lg-3 col-md-6 col-stack-mobile">
                <!-- 1. Ruangan Rapat -->
                <div class="card card-custom mb-3">
                    <div class="card-content">
                        <h6 class="card-title justify-content-center"><i class="bi bi-door-open"></i> Ruangan Rapat</h6>
                        <div class="d-flex justify-content-around align-items-center flex-wrap">

                            @foreach($roomAvailability as $availability)
                            <div class="text-center mb-2 mx-1">
                                @php
                                $room = $availability['room'];
                                $roomName = $room->name;
                                $isBooked = $availability['is_currently_booked'];

                                $currentBooking=$availability['current_booking']; $color='' ; $statusText='' ;
                                if ($room->status === 'closed') {
                                $statusText = 'Tutup';
                                $color = 'DC3545';

                                } elseif ($room->status === 'maintenance') {
                                $statusText = 'Perbaikan';
                                $color = 'f59e0b';

                                } elseif ($room->status === 'available') {
                                if ($isBooked && $currentBooking) {
                                $statusText = 'Tutup';
                                $color = 'DC3545';
                                } else {
                                $statusText = 'Tersedia';
                                $color = '28A745';
                                }
                                } else {
                                $statusText = ucfirst($room->status);
                                $color = '6c757d';
                                }
                                @endphp

                                <img src="https://placehold.co/100x45/{{ $color }}/FFFFFF?text={{ urlencode($roomName) }}"
                                    class="room-image img-fluid-custom" alt="{{ $roomName }}">

                                @if($isBooked && $currentBooking)
                                <small class="d-block x-small-text mt-1 fw-bold" style="min-height: 1.2em;">
                                    {{ $currentBooking->title }}
                                </small>
                                @else
                                <small class="d-block x-small-text mt-1" style="min-height: 1.2em;">
                                    {{ $roomName }}
                                </small>
                                @endif

                                <small class="d-block x-small-text fw-bold"
                                    style="color: #{{ $color }}">{{ $statusText }}</small>

                            </div>
                            @endforeach

                        </div>
                    </div>
                </div>

                <!-- 2. Penggunaan Ruang Rapat -->
                <div class="card card-custom h-25">
                    <div class="card-content">
                        <h6 class="card-title"><i class="bi bi-calendar-check"></i> Rapat yang Akan Datang</h6>
                        <div class="marquee-container">
                            <marquee behavior="scroll" direction="up" scrollamount="2" class="h-50"
                                onmouseover="this.stop();" onmouseout="this.start();">
                                @forelse($todayBookings as $booking)
                                <div class="announcement-highlight d-flex align-items-center mb-2">
                                    <div class="flex-grow-1">
                                        <p class="mb-0 fw-bold small-text">{{ $booking->title }}
                                            ({{ $booking->room->name }})
                                        </p>
                                        <small class="text-muted x-small-text">
                                            <i class="bi bi-calendar-fill"></i>
                                            {{ $booking->start_time->locale('id')->translatedFormat('d M Y') }} |
                                            <i class="bi bi-clock-fill"></i>
                                            {{ $booking->start_time->format('H:i') }} -
                                            {{ $booking->end_time->format('H:i') }}
                                            | <br><i class="bi bi-person-fill"></i> {{ $booking->booked_by }}
                                        </small>
                                    </div>
                                </div>
                                @empty
                                <div class="announcement-highlight d-flex align-items-center mb-2">
                                    <div class="flex-grow-1">
                                        <p class="mb-0 small-text">Tidak ada ruangan yang digunakan hari ini.</p>
                                    </div>
                                    <i class="bi bi-calendar-x-fill fs-5 text-muted"></i>
                                </div>
                                @endforelse
                            </marquee>
                        </div>
                    </div>
                </div>

                <div class="card card-custom">
                    <div class="card-content">
                        {{-- 🔥 GANTI JUDUL CARD --}}
                        <h6 class="card-title"><i class="bi bi-person-workspace"></i> Dokumentasi Kinerja</h6>
                        <div class="marquee-container">
                            <marquee behavior="scroll" direction="up" scrollamount="2" class="h-100"
                                onmouseover="this.stop();" onmouseout="this.start();">
                                <div class="row g-3">
                                    {{-- 🔥 GANTI LOOP DARI $wellbeings KE $dokumentasiKinerjas --}}
                                    @forelse($dokumentasiKinerjas as $item) <div class="col-12">
                                        <div
                                            style="border: 1px solid #e2e8f0; border-radius: 8px; padding: 0.75rem; height: 100%;">

                                            {{-- 🔥 GANTI VARIABEL dan ID CAROUSEL --}}
                                            <div id="dokKinerjaCarousel{{ $item->id }}" class="carousel slide"
                                                data-bs-ride="carousel" data-bs-interval="3500">
                                                <div class="carousel-inner"
                                                    style="border-radius: 8px; margin-bottom: 0.75rem; aspect-ratio: 16/9; overflow: hidden; background: #eee;">

                                                    {{-- 🔥 GANTI VARIABEL --}}
                                                    @forelse($item->images as $index => $image) <div
                                                        class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                                                        <img src="{{ $image->image_url }}" class="d-block w-100"
                                                            style="aspect-ratio: 16/9; object-fit: cover;"
                                                            onerror="this.src='https://placehold.co/400x200/15677b/FFFFFF?text=Error'"
                                                            alt="Dokumentasi Kinerja Image">
                                                    </div>
                                                    @empty
                                                    <div class="carousel-item active">
                                                        <img src="https://placehold.co/400x200/15677b/FFFFFF?text=No+Image"
                                                            class="d-block w-100"
                                                            style="aspect-ratio: 16/9; object-fit: cover;"
                                                            alt="No Image">
                                                    </div>
                                                    @endforelse
                                                </div>

                                                {{-- 🔥 GANTI VARIABEL dan ID CAROUSEL --}}
                                                @if($item->images->count() > 1) <button class="carousel-control-prev"
                                                    type="button" data-bs-target="#dokKinerjaCarousel{{ $item->id }}"
                                                    data-bs-slide="prev">
                                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                                </button>
                                                <button class="carousel-control-next" type="button"
                                                    data-bs-target="#dokKinerjaCarousel{{ $item->id }}"
                                                    data-bs-slide="next">
                                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                                </button>
                                                @endif
                                            </div>

                                            {{-- 🔥 GANTI VARIABEL --}}
                                            <a href="{{ $item->link_url ?? '#' }}" target="_blank"
                                                rel="noopener noreferrer"
                                                style="text-decoration: none; {{ $item->link_url ? '' : 'pointer-events: none;' }}">

                                                <h6 class="card-title"
                                                    style="font-size: 0.9rem; margin-bottom: 0.5rem; color: #334155;">
                                                    {{ $item->title }}
                                                </h6>
                                                <p class="x-small-text mb-0" style="font-size: 0.8rem; color: #475569;">
                                                    {{ $item->description }}
                                                </p>
                                            </a>
                                        </div>
                                    </div>
                                    @empty
                                    <div class="col-12">
                                        {{-- 🔥 GANTI TEKS --}}
                                        <p class="text-center text-muted x-small-text">Belum ada data dokumentasi
                                            kinerja saat ini.
                                        </p>
                                    </div>
                                    @endforelse
                                </div>
                            </marquee>
                        </div>
                    </div>
                </div>

            </div>

            <!-- ======== KOLOM TENGAH ======== -->
            <div class="col-lg-6 col-md-6 col-stack-mobile">
                <!-- 1. Dokumentasi Kegiatan -->
                <div class="card card-custom documentation-card mb-3">
                    <div class="card-content">
                        <div id="carouselRuanganHero" class="carousel">
                            <div class="carousel-inner">
                                @forelse($documentationRooms as $index => $room)
                                <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">

                                    @if($room->media_type == 'video')
                                    <video id="video-{{ $index }}" class="d-block w-100"
                                        style="object-fit: cover; height: 350px; border-radius: 8px;" autoplay loop
                                        muted playsinline src="{{ $room->gambar_url }}">
                                        Browser Anda tidak support video.
                                    </video>

                                    <button class="btn btn-sm btn-outline-light unmute-btn"
                                        data-video-target="#video-{{ $index }}"
                                        style="position: absolute; top: 15px; right: 15px; z-index: 10; border-radius: 50%;">
                                        <i class="bi bi-volume-mute-fill"></i>
                                    </button>
                                    @else
                                    <img src="{{ $room->gambar_url }}" class="d-block w-100 img-fluid-custom"
                                        alt="{{ $room->nama_ruang }}">
                                    @endif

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
                        </div>
                    </div>
                </div>

                <div class="card card-custom">
                    <div class="card-content">
                        <h6 class="card-title"><i class="bi bi-grid-1x2-fill"></i> Dokumentasi Kegiatan</h6>
                        <div class="row g-3">
                            @forelse($additionalInfos as $info)
                            <div class="col-md-6 col-12">
                                <div
                                    style="border: 1px solid #e2e8f0; border-radius: 8px; padding: 0.75rem; height: 100%;">

                                    <div id="infoCarousel{{ $info->id }}" class="carousel slide" data-bs-ride="carousel"
                                        data-bs-interval="3000">
                                        <div class="carousel-inner"
                                            style="border-radius: 8px; margin-bottom: 0.75rem; aspect-ratio: 16/9; overflow: hidden; background: #eee;">

                                            @forelse($info->images as $index => $image)
                                            <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                                                <img src="{{ $image->image_url }}" class="d-block w-100"
                                                    style="aspect-ratio: 16/9; object-fit: cover;"
                                                    onerror="this.src='https://placehold.co/400x200/15677b/FFFFFF?text=Error'"
                                                    alt="Info Image">
                                            </div>
                                            @empty
                                            <div class="carousel-item active">
                                                <img src="https://placehold.co/400x200/15677b/FFFFFF?text=No+Image"
                                                    class="d-block w-100" style="aspect-ratio: 16/9; object-fit: cover;"
                                                    alt="No Image">
                                            </div>
                                            @endforelse
                                        </div>

                                        @if($info->images->count() > 1)
                                        <button class="carousel-control-prev" type="button"
                                            data-bs-target="#infoCarousel{{ $info->id }}" data-bs-slide="prev">
                                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                        </button>
                                        <button class="carousel-control-next" type="button"
                                            data-bs-target="#infoCarousel{{ $info->id }}" data-bs-slide="next">
                                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                        </button>
                                        @endif
                                    </div>

                                    <a href="{{ $info->link_url ?? '#' }}" target="_blank" rel="noopener noreferrer"
                                        style="text-decoration: none; {{ $info->link_url ? '' : 'pointer-events: none;' }}">

                                        <h6 class="card-title"
                                            style="font-size: 0.9rem; margin-bottom: 0.5rem; color: #334155;">
                                            {{ $info->title }}
                                        </h6>
                                        <p class="x-small-text mb-0" style="font-size: 0.8rem; color: #475569;">
                                            {{ $info->description }}
                                        </p>
                                    </a>
                                </div>
                            </div>
                            @empty
                            <div class="col-12">
                                <p class="text-center text-muted x-small-text">Belum ada info tambahan saat ini.</p>
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <!-- ======== KOLOM KANAN ======== -->
            <div class="col-lg-3 col-md-12 col-stack-mobile">
                <!-- 1. Cuaca (PINDAHAN DARI HEADER) -->
                <div class="card card-custom mb-3 card-weather">
                    <div class="card-content">
                        <div class="d-flex align-items-center">
                            <div class="weather-icon mb-0 me-3">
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
                                <i class="{{ $iconClass }} mb-0"></i>
                            </div>

                            <div>
                                <p class="mb-0 text-primary fw-bold fs-5">{{ $cuaca['temp'] ?? '-' }}°C</p>
                                <p class="mb-0 small-text">{{ $cuaca['desc'] ?? 'Tidak tersedia' }}</p>
                                <small class="text-muted x-small-text">
                                    Kelembaban: {{ $cuaca['humidity'] ?? 'N/A' }}% |
                                    Angin: {{ $cuaca['wind'] ?? 'N/A' }} m/s
                                </small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 2. Statistik -->
                <div class="card card-custom mb-3">
                    <div class="card-content">
                        <h6 class="card-title justify-content-center"><i class="bi bi-bar-chart"></i> Statistik</h6>
                        <div class="row text-center">
                            <div class="col-6 col-sm-3 mb-2">
                                <div class="stat-number">{{ $total_karyawan ?? 0 }}</div>
                                <div class="stat-label">Pegawai</div>
                            </div>
                            <div class="col-6 col-sm-3 mb-2">
                                <div class="stat-number">{{ $total_pengumuman ?? 0 }}</div>
                                <div class="stat-label">TAD</div>
                            </div>
                            <div class="col-6 col-sm-3 mb-2">
                                <div class="stat-number">{{ $total_agenda ?? 0 }}</div>
                                <div class="stat-label">CS</div>
                            </div>
                            <div class="col-6 col-sm-3 mb-2">
                                <div class="stat-number">{{ $total_gangguan ?? 0 }}</div>
                                <div class="stat-label">Securrity</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3. Daftar Pengumuman -->
                <div class="card card-custom">
                    <div class="card-content">
                        <h6 class="card-title"><i class="bi bi-megaphone"></i> Informasi Harian HSSE</h6>

                        <div class="marquee-container" style="height: 250px; position: relative;">

                            <div class="d-none d-md-block h-100">

                                <div class="h-100 overflow-hidden">
                                    <marquee behavior="scroll" direction="up" scrollamount="2"
                                        onmouseover="this.stop();" onmouseout="this.start();">

                                        @forelse($pengumuman as $row)
                                        <div class="announcement-highlight mb-3"
                                            style="border-left: 5px solid var(--pln-blue); background-color: #f8fafc; padding: 10px; border-radius: 8px;">
                                            <h6 class="fw-bold mb-1 x-small-text" style="color: var(--pln-blue);">
                                                {{ $row->judul }}
                                            </h6>
                                            <p class="mb-0 x-small-text text-justify">
                                                {{ $row->isi }}
                                            </p>
                                            <div style="margin-top: 10px; border-bottom: 1px dashed #e2e8f0;"></div>
                                        </div>
                                        @empty
                                        <div class="announcement-highlight text-center" style="padding: 10px;">
                                            <p class="mb-0 x-small-text">Belum ada data pengumuman</p>
                                        </div>
                                        @endforelse
                                    </marquee>
                                </div>

                            </div>

                            <div class="d-md-none h-100 overflow-hidden">
                                <marquee behavior="scroll" direction="up" scrollamount="2" onmouseover="this.stop();"
                                    onmouseout="this.start();">
                                    @forelse($pengumuman as $row)
                                    <div class="announcement-highlight mb-2">
                                        <div class="d-flex justify-content-between mb-1">
                                            <small class="fw-bold">{{ $row->judul }}</small>
                                            <small class="text-muted">
                                                {{ \Carbon\Carbon::parse($row->tanggal)->locale('id')->translatedFormat('d M Y') }}
                                            </small>
                                        </div>
                                        <p class="mb-0 x-small-text">{{ $row->isi }}</p>
                                    </div>
                                    @empty
                                    <div class="announcement-highlight text-center">
                                        <p class="mb-0 x-small-text">Belum ada data pengumuman</p>
                                    </div>
                                    @endforelse
                                </marquee>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card card-custom">
                    <div class="card-content">
                        <h6 class="card-title"><i class="bi bi-heart-pulse-fill"></i> Wellbeing</h6>
                        <div class="marquee-container">
                            <marquee behavior="scroll" direction="up" scrollamount="2" class="h-100"
                                onmouseover="this.stop();" onmouseout="this.start();">
                                <div class="row g-3">
                                    @forelse($wellbeings as $wellbeing) <div class="col-12">
                                        <div
                                            style="border: 1px solid #e2e8f0; border-radius: 8px; padding: 0.75rem; height: 100%;">

                                            <div id="wellbeingCarousel{{ $wellbeing->id }}" class="carousel slide"
                                                data-bs-ride="carousel" data-bs-interval="3500">
                                                <div class="carousel-inner"
                                                    style="border-radius: 8px; margin-bottom: 0.75rem; aspect-ratio: 16/9; overflow: hidden; background: #eee;">

                                                    @forelse($wellbeing->images as $index => $image) <div
                                                        class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                                                        <img src="{{ $image->image_url }}" class="d-block w-100"
                                                            style="aspect-ratio: 16/9; object-fit: cover;"
                                                            onerror="this.src='https://placehold.co/400x200/15677b/FFFFFF?text=Error'"
                                                            alt="Wellbeing Image">
                                                    </div>
                                                    @empty
                                                    <div class="carousel-item active">
                                                        <img src="https://placehold.co/400x200/15677b/FFFFFF?text=No+Image"
                                                            class="d-block w-100"
                                                            style="aspect-ratio: 16/9; object-fit: cover;"
                                                            alt="No Image">
                                                    </div>
                                                    @endforelse
                                                </div>

                                                @if($wellbeing->images->count() > 1) <button
                                                    class="carousel-control-prev" type="button"
                                                    data-bs-target="#wellbeingCarousel{{ $wellbeing->id }}"
                                                    data-bs-slide="prev">
                                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                                </button>
                                                <button class="carousel-control-next" type="button"
                                                    data-bs-target="#wellbeingCarousel{{ $wellbeing->id }}"
                                                    data-bs-slide="next">
                                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                                </button>
                                                @endif
                                            </div>

                                            <a href="{{ $wellbeing->link_url ?? '#' }}" target="_blank"
                                                rel="noopener noreferrer"
                                                style="text-decoration: none; {{ $wellbeing->link_url ? '' : 'pointer-events: none;' }}">

                                                <h6 class="card-title"
                                                    style="font-size: 0.9rem; margin-bottom: 0.5rem; color: #334155;">
                                                    {{ $wellbeing->title }}
                                                </h6>
                                                <p class="x-small-text mb-0" style="font-size: 0.8rem; color: #475569;">
                                                    {{ $wellbeing->description }}
                                                </p>
                                            </a>
                                        </div>
                                    </div>
                                    @empty
                                    <div class="col-12">
                                        <p class="text-center text-muted x-small-text">Belum ada info wellbeing saat
                                            ini.
                                        </p>
                                    </div>
                                    @endforelse
                                </div>
                            </marquee>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </main>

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

        // Adjust marquee height based on screen size
        function adjustMarqueeHeight() {
            const marqueeContainers = document.querySelectorAll('.marquee-container');
            const screenHeight = window.innerHeight;

            marqueeContainers.forEach(container => {
                if (screenHeight < 768) {
                    container.style.height = '200px';
                } else {
                    container.style.height = '300px';
                }
            });
        }

        // Adjust on load and resize
        window.addEventListener('load', adjustMarqueeHeight);
        window.addEventListener('resize', adjustMarqueeHeight);

        // Auto refresh page after 60 seconds
        setTimeout(() => {
            location.reload();
        }, 300000);

        document.body.addEventListener('click', () => {
            const music = document.getElementById('background-music');
            if (music && music.muted) {
                music.muted = false;
                // Coba paksa play() lagi buat jaga-jaga
                music.play().catch(e => console.error("Audio play failed:", e));
            }
        }, {
            once: true
        });

        document.querySelectorAll('.unmute-btn').forEach(button => {
            button.addEventListener('click', function() {
                // Ambil video yang ditarget
                const video = document.querySelector(this.dataset.videoTarget);
                if (!video) return;

                // Ambil icon di dalem tombol
                const icon = this.querySelector('i');

                // Cek status video, terus dibalik
                if (video.muted) {
                    video.muted = false;
                    icon.classList.remove('bi-volume-mute-fill');
                    icon.classList.add('bi-volume-up-fill');
                } else {
                    video.muted = true;
                    icon.classList.remove('bi-volume-up-fill');
                    icon.classList.add('bi-volume-mute-fill');
                }
            });
        });
        const heroCarousel = document.getElementById('carouselRuanganHero');
        if (heroCarousel) {
            heroCarousel.addEventListener('slide.bs.carousel', function() {
                // Mute semua video di dalem carousel
                document.querySelectorAll('#carouselRuanganHero video').forEach(video => {
                    video.muted = true;
                });
                // Reset semua icon tombol ke "mute"
                document.querySelectorAll('#carouselRuanganHero .unmute-btn i').forEach(icon => {
                    icon.classList.remove('bi-volume-up-fill');
                    icon.classList.add('bi-volume-mute-fill');
                });
            });
        }
    </script>
</body>

</html>