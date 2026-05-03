<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'PublikDashboard') }} - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --pln-primary: #14A2BA;
            --pln-secondary: #0b5c75;
            --pln-dark: #125D72;
            --pln-light: #d0e4f9;
            --pln-bg: #f4f9fb;
            --pln-red: #e30613;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--pln-bg);
            color: #333;
            display: flex;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Sidebar Styles */
        #sidebar {
            width: 280px;
            background: linear-gradient(to bottom, var(--pln-primary), var(--pln-dark));
            color: white;
            transition: all 0.3s;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            z-index: 1000;
            position: fixed;
            height: 100%;
            overflow-y: auto;
        }

        #sidebar .sidebar-header {
            padding: 20px;
            background-color: rgba(0, 0, 0, 0.2);
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }

        .pln-logo {
            width: 70px;
            height: 70px;
            background-color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
        }

        .pln-logo img {
            width: 50px;
            height: 50px;
            object-fit: contain;
        }

        #sidebar ul.components {
            padding: 20px 0;
        }

        #sidebar ul li a {
            padding: 15px 25px;
            font-size: 1.1em;
            display: block;
            color: white;
            text-decoration: none;
            transition: all 0.3s;
            border-left: 4px solid transparent;
        }

        #sidebar ul li a:hover {
            background-color: rgba(255, 255, 255, 0.1);
            padding-left: 30px;
            border-left: 4px solid white;
        }

        #sidebar ul li a i {
            margin-right: 12px;
            width: 20px;
            text-align: center;
        }

        /* Content Styles */
        #content {
            width: calc(100% - 280px);
            margin-left: 280px;
            transition: all 0.3s;
            padding: 20px;
        }

        .navbar {
            background-color: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            padding: 15px 20px;
            margin-bottom: 20px;
            border-radius: 10px;
        }

        .navbar .navbar-text {
            color: #555;
            font-size: 0.9em;
        }

        .dropdown-menu {
            border: none;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        .dropdown-item {
            padding: 8px 20px;
            font-size: 0.9em;
        }

        .dropdown-item i {
            margin-right: 10px;
            color: var(--pln-primary);
        }

        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }

        .card-header {
            background-color: white;
            border-bottom: 1px solid #eee;
            padding: 15px 20px;
            font-weight: 600;
            color: var(--pln-dark);
        }

        .card-body {
            padding: 20px;
        }

        .btn-primary {
            background-color: var(--pln-primary);
            border-color: var(--pln-primary);
        }

        .btn-primary:hover {
            background-color: var(--pln-secondary);
            border-color: var(--pln-secondary);
        }

        .btn-danger {
            background-color: var(--pln-red);
            border-color: var(--pln-red);
        }

        .table {
            font-size: 0.95em;
        }

        .table th {
            font-weight: 600;
            color: var(--pln-dark);
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            #sidebar {
                margin-left: -280px;
            }

            #content {
                width: 100%;
                margin-left: 0;
            }

            #sidebar.active {
                margin-left: 0;
            }

            #content.active {
                margin-left: 280px;
                width: calc(100% - 280px);
            }

            #sidebarCollapse {
                display: block;
            }
        }
    </style>
</head>

<body>
    <!-- Sidebar -->
    <nav id="sidebar">
        <div class="sidebar-header">
            <div class="pln-logo">
                <img src="{{ asset('assets/images/Logo_PLN.png') }}" alt="PLN Logo">
            </div>
            <h5>PLN Dashboard</h5>
            <p class="mb-0">Admin Panel</p>
        </div>

        <ul class="list-unstyled components">
            <li>
                <a href="{{ route('admin.dashboard') }}">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="{{ route('admin.pengumuman.index') }}">
                    <i class="fas fa-bullhorn"></i> Pengumuman
                </a>
            </li>
            <!-- <li>
                <a href="{{ route('admin.agenda.index') }}">
                    <i class="fas fa-calendar-alt"></i> Agenda
                </a>
            </li> -->
            <!-- <li>
                <a href="{{ route('admin.gangguan.index') }}">
                    <i class="fas fa-exclamation-triangle"></i> Gangguan
                </a>
            </li> -->
            <!-- <li>
                <a href="{{ route('admin.status.index') }}">
                    <i class="fas fa-cog"></i> Status
                </a>
            </li> -->
            <li>
                <a href="{{ route('admin.additional-infos.index') }}">
                    <i class="fas fa-images"></i> Kelola Gambar Info
                </a>
            </li>
            <li>
                <a href="{{ route('admin.vehicles.index') }}">
                    <i class="fas fa-car"></i>
                    Kelola Kendaraan
                </a>
            </li>
            <li>
                <a href="{{ route('admin.rooms.index') }}">
                    <i class="fas fa-door-open"></i>
                    Kelola Ruang Rapat
                </a>
            </li>
            <li>
                <a href="{{ route('admin.documentation-rooms.index') }}">
                    <i class="fas fa-images"></i> Kelola Video
                </a>
            </li>
            <li>
                <a href="{{ route('admin.wellbeings.index') }}">
                    <i class="fas fas fa-heartbeat"></i>
                    Kelola Wellbeing
                </a>
            </li>
            <li>
                <a href="{{ route('admin.dokumentasi_kinerjas.index') }}">
                    <i class="fas fa-clipboard-list"></i>
                    Dokumentasi Kinerja
                </a>
            </li>
            <li>
                <a href="{{ route('admin.vehicle-reservations.index') }}">
                    <i class="fas fa-calendar-check"></i>
                    Peminjaman Kendaraan
                </a>
            </li>
            <li>
                <a href="{{ route('admin.room-bookings.index') }}">
                    <i class="fas fa-calendar-check"></i>
                    Peminjaman Ruangan
                </a>
            </li>
            <li>
                <a href="{{ route('admin.statistics.index') }}">
                    <i class="fas fa-chart-area"></i> Statistic
                </a>
            </li>
            <li>
                <a href="{{ route('home') }}">
                    <i class="fas fa-images"></i> home
                </a>
            </li>
        </ul>
    </nav>

    <!-- Page Content -->
    <div id="content">
        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg">
            <div class="container-fluid">
                <button type="button" id="sidebarCollapse" class="btn btn-sm btn-primary d-md-none">
                    <i class="fas fa-bars"></i>
                </button>

                <div class="navbar-text me-auto">
                    <span id="currentDateTime"></span>
                </div>

                <div class="d-flex align-items-center">

                    <a href="{{ route('admin.room-bookings.index') }}"
                        class="btn btn-outline-secondary position-relative me-3" title="Pemesanan Menunggu">
                        <i class="fas fa-bell"></i>

                        @if(isset($pendingRoomBookings) && $pendingRoomBookings > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            {{ $pendingRoomBookings }}
                            <span class="visually-hidden">unread messages</span>
                        </span>
                        @endif
                    </a>
                    <div class="dropdown">
                        <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="dropdownMenuButton"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-user-circle"></i> {{ Auth::user()->name }}
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton">
                            <li>
                                <a class="dropdown-item" href="#">
                                    <i class="fas fa-user-cog"></i> Profil
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('logout') }}"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="fas fa-sign-out-alt"></i> Logout
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Content -->
        <div class="container-fluid">
            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle sidebar on mobile
        document.getElementById('sidebarCollapse').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('active');
            document.getElementById('content').classList.toggle('active');
        });

        // Update date and time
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
            const el = document.getElementById('currentDateTime');
            if (el) el.textContent = now.toLocaleDateString('id-ID', options);
        }
        setInterval(updateDateTime, 1000);
        updateDateTime();
    </script>
    @yield('scripts')
</body>

</html>