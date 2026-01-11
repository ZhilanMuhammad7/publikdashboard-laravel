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
            --navbar-h: 60px;
            --footer-h: 30px;
            --gap: 8px;
        }

        html,
        body {
            height: 100%;
            margin: 0;
            background: #f0f2f5;
            font-family: 'Segoe UI', sans-serif;
            overflow-x: hidden;
        }

        .navbar {
            height: var(--navbar-h);
            padding: 0 1rem;
            z-index: 99;
        }

        .navbar-brand img {
            height: 35px;
        }

        .navbar-brand span {
            font-size: 1.1rem;
        }

        #currentDateTime {
            font-size: 0.9rem;
        }

        main {
            height: calc(100vh - var(--navbar-h));
            padding: var(--gap);
            display: flex;
            gap: var(--gap);
            overflow: hidden;
        }

        footer {
            height: var(--footer-h);
            display: flex;
            justify-content: center;
            /* Rata Tengah Horizontal */
            align-items: center;
            /* Rata Tengah Vertikal */
            font-size: 0.75rem;
            color: #64748b;
            background-color: #f0f2f5;
            font-weight: 500;
        }

        .col-wrapper {
            display: flex;
            flex-direction: column;
            gap: var(--gap);
            height: 100%;
            min-width: 0;
        }

        .side-col {
            flex: 2.5;
        }

        .center-col {
            flex: 5;
        }

        .card-custom {
            background: #fff;
            border-radius: 8px;
            border: none;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .card-header-c {
            padding: 8px 12px;
            background: rgba(21, 103, 123, 0.05);
            color: var(--pln-blue);
            font-weight: 700;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 6px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            flex-shrink: 0;
        }

        .card-body-c {
            padding: 8px;
            flex-grow: 1;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .txt-xs {
            font-size: 0.7rem;
            line-height: 1.2;
        }

        .txt-sm {
            font-size: 0.8rem;
            line-height: 1.2;
        }

        .txt-md {
            font-size: 1.2rem;
            font-weight: bold;
            color: var(--pln-blue);
        }

        .fit-content-wrapper {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            padding: 8px;
            overflow: hidden;
        }

        /* Flex Sizing */
        .h-1x {
            flex: 1;
        }

        .h-2x {
            flex: 2;
        }

        .h-3x {
            flex: 3;
        }

        /* Lebih tinggi buat tampung gambar gede */
        .h-fix {
            flex: 0 0 auto;
        }

        /* Ngikutin isi konten */

        /* Room Grid */
        .room-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 6px;
            padding: 4px;
        }

        .room-item {
            width: calc(33.33% - 4px);
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            padding: 6px 4px;
            border-radius: 6px;
            background: rgba(0, 0, 0, 0.02);
        }

        .room-badge {
            display: block;
            font-size: 0.6rem;
            border-radius: 4px;
            color: #fff;
            margin-top: 4px;
            padding: 2px 6px;
            width: 100%;
        }

        .stat-box {
            text-align: center;
            padding: 4px;
        }

        /* List Styles */
        .announcement-item {
            border-left: 3px solid var(--pln-light-blue);
            padding-left: 8px;
            margin-bottom: 10px;
        }

        /* Agar Enter dari Admin terbaca */
        .preserve-lines {
            white-space: pre-wrap;
        }

        /* Carousel Images */
        .carousel-item img,
        .carousel-item video {
            object-fit: cover;
            height: 100%;
            width: 100%;
        }

        /* Mobile Responsive */
        @media (max-width: 991px) {

            html,
            body {
                overflow: auto;
                height: auto;
            }

            main {
                display: block;
                height: auto;
                padding-bottom: 20px;
            }

            .col-wrapper {
                height: auto;
                margin-bottom: 1rem;
            }

            .card-custom {
                height: auto;
                margin-bottom: 8px;
            }

            .h-3x {
                height: 300px;
            }

            .fit-content-wrapper {
                position: relative;
                height: 100%;
            }

            .room-container {
                grid-template-columns: repeat(4, 1fr);
            }
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark" style="background: var(--pln-gradient)">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="{{ asset('assets/images/Logo_PLN.png') }}" alt="Logo">
                <span class="fw-bold ms-2">PLN UP3 Dumai</span>
            </a>
            <div class="d-flex align-items-center text-white">
                <div id="currentDateTime" class="fw-bold me-3 d-none d-md-block"></div>
                <div class="dropdown">
                    <a class="nav-link dropdown-toggle text-white" href="#" data-bs-toggle="dropdown">
                        <img src="https://cdn-icons-png.freepik.com/512/8345/8345328.png" class="rounded-circle"
                            width="28">
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        @auth
                        <li><a class="dropdown-item txt-sm" href="{{ url('admin') }}">Dashboard Admin</a></li>
                        <li>
                            <a class="dropdown-item txt-sm" href="{{ route('logout') }}"
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
                        </li>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                        @else
                        <li><a class="dropdown-item txt-sm" href="{{ route('login') }}">Login</a></li>
                        @endauth
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <main>
        <div class="col-wrapper side-col">

            <div class="card-custom h-fix">
                <div class="card-header-c"><i class="bi bi-door-open"></i> Status Ruangan</div>
                <div class="card-body-c">
                    <div class="room-container">
                        @foreach($roomAvailability as $availability)
                        @php
                        $room = $availability['room'];
                        $isBooked = $availability['is_currently_booked'];
                        $color = '6c757d';
                        $statusText = ucfirst($room->status);

                        if ($room->status === 'closed') { $color = 'dc3545'; $statusText = 'Tutup'; }
                        elseif ($room->status === 'maintenance') { $color = 'f59e0b'; $statusText = 'Perbaikan'; }
                        elseif ($room->status === 'available') {
                        if ($isBooked) { $color = 'dc3545'; $statusText = 'Digunakan'; }
                        else { $color = '198754'; $statusText = 'Tersedia'; }
                        }
                        @endphp
                        <div class="room-item">
                            <div class="txt-xs fw-bold text-truncate">{{ $room->name }}</div>
                            <span class="room-badge" style="background-color: #{{ $color }};">
                                {{ $statusText }}
                            </span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="card-custom h-2x">
                <div class="card-header-c"><i class="bi bi-calendar-check"></i> Rapat yang Akan Datang</div>
                <div class="card-body-c">
                    <div class="fit-content-wrapper">
                        <marquee behavior="scroll" direction="up" scrollamount="2" height="100%"
                            onmouseover="this.stop();" onmouseout="this.start();">
                            @forelse($todayBookings as $booking)
                            <div class="announcement-item mb-2 p-2 bg-white rounded shadow-sm"
                                style="border-left: 4px solid var(--pln-light-blue);">

                                <div class="fs-6 fw-bold text-primary mb-1 lh-sm">{{ $booking->title }}</div>

                                <div class="d-flex justify-content-between align-items-end mb-1">
                                    <div class="d-flex flex-column">
                                        <div class="txt-xs fw-bold text-secondary mb-1">
                                            <i class="bi bi-calendar-week me-1"></i>
                                            {{ \Carbon\Carbon::parse($booking->start_time)->locale('id')->isoFormat('dddd, D MMMM Y') }}
                                        </div>

                                        <div class="txt-sm fw-bold text-dark">
                                            <i class="bi bi-clock text-warning me-1"></i>
                                            {{ $booking->start_time->format('H:i') }} -
                                            {{ $booking->end_time->format('H:i') }}
                                        </div>
                                    </div>

                                    <span class="badge bg-light text-primary border border-primary txt-xs mb-1">
                                        <i class="bi bi-geo-alt-fill me-1"></i> {{ $booking->room->name }}
                                    </span>
                                </div>

                                <div class="d-flex justify-content-between align-items-center txt-xs text-muted pt-1 border-top"
                                    style="border-color: #f1f5f9 !important;">
                                    <div>
                                        <i class="bi bi-building me-1"></i> {{ $booking->bidang }}
                                    </div>
                                    <div>
                                        <i class="bi bi-person-fill me-1"></i>
                                        {{ \Illuminate\Support\Str::limit($booking->booked_by, 12) }}
                                    </div>
                                </div>

                            </div>
                            @empty
                            <div class="text-center txt-sm text-muted mt-4">
                                <i class="bi bi-calendar-x fs-4 d-block mb-1"></i>
                                Tidak ada rapat hari ini.
                            </div>
                            @endforelse
                        </marquee>
                    </div>
                </div>
            </div>

            <div class="card-custom h-3x">
                <div class="card-header-c"><i class="bi bi-person-workspace"></i> Dokumentasi Kegiatan</div>
                <div class="card-body-c p-0">
                    <div class="fit-content-wrapper">
                        <marquee behavior="scroll" direction="up" scrollamount="2" height="100%"
                            onmouseover="this.stop();" onmouseout="this.start();">
                            @forelse($additionalInfos as $item)
                            <div class="mb-3 bg-light rounded p-1">
                                <div id="kinerjaCarousel{{ $item->id }}" class="carousel slide" data-bs-ride="carousel">
                                    <div class="carousel-inner rounded">
                                        @foreach($item->images as $idx => $img)
                                        <div class="carousel-item {{ $idx==0?'active':'' }}">
                                            <img src="{{ $img->image_url }}" class="d-block w-100"
                                                style="height: 160px; object-fit: cover;">
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="p-1">
                                    <div class="txt-xl fw-bold ">{{ $item->title }}</div>
                                    <div class="txt-xs ">{{ $item->description }}</div>
                                </div>
                            </div>
                            @empty
                            <p class="text-center txt-xs text-muted pt-4">No Data</p>
                            @endforelse
                        </marquee>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-wrapper center-col">
            <div class="card-custom h-2x">
                <div class="card-body-c p-0 bg-dark">
                    <div id="carouselRuanganHero" class="carousel slide h-100" data-bs-ride="carousel">
                        <div class="carousel-inner h-100">
                            @forelse($documentationRooms as $index => $room)

                            <div class="carousel-item h-100 {{ $index === 0 ? 'active' : '' }} bg-black">

                                <div class="d-flex align-items-center justify-content-center h-100 w-100">
                                    @if($room->media_type == 'video')
                                    <video id="video-{{ $index }}" class="d-block" autoplay loop playsinline
                                        src="{{ $room->gambar_url }}"
                                        style="max-width: 100%; max-height: 100%; width: auto; height: auto;"></video>

                                    <!-- <button
                                        class="btn btn-sm btn-light unmute-btn position-absolute top-0 end-0 m-2 rounded-circle p-1"
                                        data-video-target="#video-{{ $index }}"
                                        style="width: 30px; height: 30px; z-index: 10;">
                                        <i class="bi bi-volume-mute-fill text-dark"></i>
                                    </button> -->
                                    @else
                                    <img src="{{ $room->gambar_url }}" class="d-block" alt="Room"
                                        style="max-width: 100%; max-height: 100%; width: auto; height: auto;">
                                    @endif
                                </div>

                                <div class="carousel-caption p-2 bg-gradient-dark w-100 start-0 bottom-0 text-start"
                                    style="background: rgba(0,0,0,0.6);">
                                    <h6 class="mb-0 text-white txt-sm">{{ $room->nama_ruang }}</h6>
                                </div>
                            </div>
                            @empty
                            <div class="carousel-item active h-100 d-flex align-items-center justify-content-center">
                                <p class="text-white">Belum ada dokumentasi</p>
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-custom h-2x">
                <!-- <div class="card-header-c"><i class="bi bi-grid-1x2-fill"></i> Visual Management</div> -->
                <div class="card-body-c">
                    <div class="fit-content-wrapper p-2">
                        <div class="row g-2 h-100">
                            @forelse($dokumentasiKinerjas->take(1) as $info)
                            <div class="col-12 h-100">
                                <div class="border rounded h-100 d-flex flex-column bg-white overflow-hidden shadow-sm">

                                    <div id="infoCar{{ $info->id }}" class="carousel slide" data-bs-ride="carousel"
                                        style="height: 75%; background-color: #f8f9fa;">
                                        <div class="carousel-inner h-100">
                                            @foreach($info->images as $ix => $im)
                                            <div class="carousel-item h-100 {{ $ix==0?'active':'' }}">
                                                <img src="{{ $im->image_url }}" class="d-block mx-auto"
                                                    style="max-width: 100%; max-height: 100%; width: auto; height: auto; object-fit: contain; position: relative; top: 50%; transform: translateY(-50%);">
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>

                                    <div class="p-2 flex-grow-1 bg-light d-flex flex-column">
                                        <div class="fw-bold text-dark lh-sm mb-1"
                                            style="font-size: 1.1rem; white-space: normal;">
                                            {{ $info->title }}
                                        </div>
                                        <div class="text-secondary"
                                            style="font-size: 0.65rem; line-height: 1.2; white-space: normal;">
                                            {{ $info->description }}
                                        </div>
                                    </div>

                                </div>
                            </div>
                            @empty
                            <div class="col-12 h-100 d-flex align-items-center justify-content-center">
                                <p class="text-muted txt-xs">Belum ada info tambahan.</p>
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-wrapper side-col">

            <div class="card-custom h-fix">
                <div class="card-body-c d-flex flex-row justify-content-between align-items-center p-2">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-cloud-sun text-warning fs-3 me-2"></i>
                        <div>
                            <div class="fw-bold text-primary" style="font-size: 1rem;">{{ $cuaca['temp'] ?? '-' }}°C
                            </div>
                            <div class="txt-xs text-muted">{{ $cuaca['desc'] ?? '' }}</div>
                        </div>
                    </div>
                    <div class="text-end lh-1">
                        <div id="clock-digital" class="fw-bold text-dark" style="font-size: 1.2rem;">00:00</div>
                        <div class="txt-xs text-muted">{{ date('d M Y') }}</div>
                    </div>
                </div>
            </div>

            <div class="card-custom h-fix">
                <div class="card-header-c"><i class="bi bi-bar-chart-line"></i> Statistik</div>
                <div class="card-body-c py-1">
                    <div class="row g-1">
                        <div class="col-3 stat-box">
                            <div class="txt-md">{{ $total_karyawan ?? 0 }}</div>
                            <div class="txt-xs text-muted">Pegawai</div>
                        </div>
                        <div class="col-3 stat-box">
                            <div class="txt-md">{{ $total_pengumuman ?? 0 }}</div>
                            <div class="txt-xs text-muted">TAD</div>
                        </div>
                        <div class="col-3 stat-box">
                            <div class="txt-md">{{ $total_agenda ?? 0 }}</div>
                            <div class="txt-xs text-muted">CS</div>
                        </div>
                        <div class="col-3 stat-box">
                            <div class="txt-md">{{ $total_gangguan ?? 0 }}</div>
                            <div class="txt-xs text-muted">Security</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-custom h-2x">
                <div class="card-header-c"><i class="bi bi-megaphone"></i> Informasi Harian</div>
                <div class="card-body-c">
                    <div class="fit-content-wrapper">
                        <marquee behavior="scroll" direction="up" scrollamount="2" height="100%"
                            onmouseover="this.stop();" onmouseout="this.start();">
                            @forelse($pengumuman as $row)
                            <div class="announcement-item">
                                <div class="txt-xl fw-bold text-primary">{{ $row->judul }}</div>
                                <div class="txt-xm text-dark preserve-lines" style="text-align: justify;">
                                    {{ $row->isi }}
                                </div>
                            </div>
                            @empty
                            <div class="text-center txt-xs text-muted">No Data</div>
                            @endforelse
                        </marquee>
                    </div>
                </div>
            </div>

            <div class="card-custom h-3x">
                <div class="card-header-c"><i class="bi bi-heart-pulse"></i> Wellbeing</div>
                <div class="card-body-c p-0">
                    <div class="fit-content-wrapper">
                        <marquee behavior="scroll" direction="up" scrollamount="2" height="100%"
                            onmouseover="this.stop();" onmouseout="this.start();">
                            @forelse($wellbeings as $wb)
                            <div class="mb-3 bg-light rounded p-1">
                                <div id="wellbeingCarousel{{ $wb->id }}" class="carousel slide" data-bs-ride="carousel">
                                    <div class="carousel-inner rounded">
                                        @foreach($wb->images as $idx => $img)
                                        <div class="carousel-item {{ $idx==0?'active':'' }}">
                                            <img src="{{ $img->image_url }}" class="d-block w-100"
                                                style="height: 160px; object-fit: cover;">
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="p-1">
                                    <div class="txt-xl fw-bold text-truncate">{{ $wb->title }}</div>
                                    <div class="txt-xs text-truncate">{{ $wb->description }}</div>
                                </div>
                            </div>
                            @empty
                            <div class="text-center txt-xs text-muted">Nihil</div>
                            @endforelse
                        </marquee>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <!-- <footer>
        <p class="m-0">All Right Reserved @Muhammad Shofwan Zainuri</p>
    </footer> -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        setInterval(() => {
            const now = new Date();
            const timeStr = now.toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit'
            });
            const dateStr = now.toLocaleDateString('id-ID', {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
            document.getElementById('clock-digital').innerText = timeStr;
            const fullDateEl = document.getElementById('currentDateTime');
            if (fullDateEl) fullDateEl.innerText = dateStr + ' ' + timeStr;
        }, 1000);

        window.addEventListener('load', function() {
            const videos = document.querySelectorAll('video');
            videos.forEach(video => {
                // Coba play dengan suara
                video.muted = false;
                var playPromise = video.play();

                if (playPromise !== undefined) {
                    playPromise.then(_ => {
                            console.log("Video jalan dengan suara!");
                        })
                        .catch(error => {
                            console.log("Auto-play suara diblock browser. Cek settingan browser!");
                            // Fallback: Mute biar gambar seenggaknya gerak
                            // video.muted = true;
                            // video.play();
                        });
                }
            });
        });

        document.querySelectorAll('.unmute-btn').forEach(button => {
            button.addEventListener('click', function() {
                const video = document.querySelector(this.dataset.videoTarget);
                if (!video) return;
                const icon = this.querySelector('i');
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
    </script>
</body>

</html>