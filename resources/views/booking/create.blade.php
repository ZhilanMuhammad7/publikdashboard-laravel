<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pemesanan Ruangan - PLN UP3 Dumai</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root {
            --pln-blue: #15677b;
            --pln-light-blue: #179fb7;
            --pln-gradient: linear-gradient(135deg, var(--pln-blue) 0%, var(--pln-light-blue) 100%);
            --card-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
            --card-hover-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
            --border-radius: 16px;
            --transition: all 0.3s ease;
        }

        body {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #334155;
        }

        .booking-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 2rem 0;
        }

        /* Card Styling */
        .card-custom {
            border: none;
            border-radius: var(--border-radius);
            box-shadow: var(--card-shadow);
            transition: var(--transition);
            overflow: hidden;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }

        .card-custom:hover {
            box-shadow: var(--card-hover-shadow);
            transform: translateY(-5px);
        }

        .card-content {
            padding: 2.5rem;
        }

        .card-title {
            display: flex;
            align-items: center;
            font-weight: 700;
            color: var(--pln-blue);
            margin-bottom: 2rem;
            font-size: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #e2e8f0;
        }

        .card-title i {
            margin-right: 12px;
            font-size: 1.8rem;
            background: var(--pln-gradient);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Form Elements */
        .form-label {
            font-weight: 600;
            color: #475569;
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
        }

        .form-control,
        .form-select {
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            padding: 0.75rem 1rem;
            font-size: 0.95rem;
            transition: var(--transition);
            background: #ffffff;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--pln-light-blue);
            box-shadow: 0 0 0 0.25rem rgba(21, 103, 123, 0.15);
            background: #ffffff;
        }

        .form-control::placeholder {
            color: #94a3b8;
            font-size: 0.9rem;
        }

        /* Success Alert */
        .alert-success {
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            border: none;
            border-radius: 12px;
            border-left: 4px solid #10b981;
            color: #065f46;
            font-weight: 500;
            padding: 1rem 1.5rem;
            margin-bottom: 2rem;
        }

        /* Buttons */
        .btn {
            border-radius: 10px;
            padding: 0.75rem 2rem;
            font-weight: 600;
            transition: var(--transition);
            border: 2px solid transparent;
        }

        .btn-primary {
            background: var(--pln-gradient);
            border: none;
            box-shadow: 0 4px 15px rgba(21, 103, 123, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(21, 103, 123, 0.4);
        }

        .btn-outline-secondary {
            border-color: #cbd5e1;
            color: #64748b;
        }

        .btn-outline-secondary:hover {
            background: #f1f5f9;
            border-color: #94a3b8;
            color: #475569;
            transform: translateY(-2px);
        }

        /* Form Groups */
        .form-group {
            margin-bottom: 1.5rem;
            position: relative;
        }

        .form-group .form-text {
            font-size: 0.8rem;
            color: #64748b;
            margin-top: 0.25rem;
        }

        /* Invalid Feedback */
        .invalid-feedback {
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 8px;
            padding: 0.5rem 0.75rem;
            margin-top: 0.5rem;
            font-size: 0.85rem;
            color: #dc2626;
        }

        /* Header Section */
        .page-header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .page-title {
            font-weight: 800;
            color: var(--pln-blue);
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            background: var(--pln-gradient);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .page-subtitle {
            color: #64748b;
            font-size: 1.1rem;
            max-width: 600px;
            margin: 0 auto;
        }

        /* Progress Steps */
        .booking-steps {
            display: flex;
            justify-content: space-between;
            margin-bottom: 3rem;
            position: relative;
            counter-reset: step;
        }

        .booking-steps::before {
            content: '';
            position: absolute;
            top: 20px;
            left: 0;
            right: 0;
            height: 3px;
            background: #e2e8f0;
            z-index: 1;
        }

        .step {
            position: relative;
            z-index: 2;
            text-align: center;
            flex: 1;
        }

        .step-number {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #e2e8f0;
            color: #64748b;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 0.5rem;
            font-weight: 700;
            border: 3px solid #ffffff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .step.active .step-number {
            background: var(--pln-gradient);
            color: white;
        }

        .step-label {
            font-size: 0.85rem;
            color: #64748b;
            font-weight: 500;
        }

        .step.active .step-label {
            color: var(--pln-blue);
            font-weight: 600;
        }

        /* Form Sections */
        .form-section {
            margin-bottom: 2.5rem;
            padding-bottom: 2rem;
            border-bottom: 1px solid #f1f5f9;
        }

        .form-section:last-of-type {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .section-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--pln-blue);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
        }

        .section-title i {
            margin-right: 10px;
            font-size: 1.3rem;
        }

        /* Room Preview */
        .room-preview {
            background: #f8fafc;
            border-radius: 12px;
            padding: 1.5rem;
            margin-top: 1rem;
            border-left: 4px solid var(--pln-light-blue);
        }

        .room-preview h6 {
            color: var(--pln-blue);
            margin-bottom: 0.5rem;
            font-weight: 600;
        }

        .room-features {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }

        .feature {
            display: flex;
            align-items: center;
            font-size: 0.85rem;
            color: #64748b;
        }

        .feature i {
            margin-right: 5px;
            color: var(--pln-light-blue);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .booking-container {
                padding: 1rem 0;
            }

            .card-content {
                padding: 1.5rem;
            }

            .page-title {
                font-size: 2rem;
            }

            .booking-steps {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }

            .booking-steps::before {
                display: none;
            }

            .step {
                display: flex;
                align-items: center;
                width: 100%;
            }

            .step-number {
                margin: 0 1rem 0 0;
                flex-shrink: 0;
            }
        }
    </style>
</head>

<body>
    <div class="booking-container">
        <div class="container">
            <!-- Page Header -->
            <div class="page-header">
                <h1 class="page-title">Pemesanan Ruangan Rapat</h1>
                <p class="page-subtitle">Formulir pemesanan ruangan rapat PLN UP3 Dumai. Pastikan data yang diisi sudah
                    benar sebelum mengajukan pemesanan.</p>
            </div>

            <!-- Progress Steps -->
            <div class="row justify-content-center">
                <div class="col-lg-10 col-xl-8">
                    <div class="card card-custom">
                        <div class="card-content">
                            <h5 class="card-title">
                                <i class="bi bi-calendar-plus"></i>
                                Form Pemesanan Ruangan
                            </h5>

                            @if(session('success'))
                            <div class="alert alert-success">
                                <i class="bi bi-check-circle-fill me-2"></i>
                                {{ session('success') }}
                            </div>
                            @endif

                            <form method="POST" action="{{ route('public.booking.store') }}" id="bookingForm">
                                @csrf

                                <!-- Ruangan Section -->
                                <div class="form-section">
                                    <h6 class="section-title">
                                        <i class="bi bi-building"></i>
                                        Pilih Ruangan
                                    </h6>

                                    <div class="form-group">
                                        <label class="form-label">Ruangan *</label>
                                        <select name="room_id"
                                            class="form-select @error('room_id') is-invalid @enderror" required
                                            id="roomSelect">
                                            <option value="">-- Pilih Ruangan --</option>
                                            @foreach($rooms as $room)
                                            <option value="{{ $room->id }}"
                                                {{ old('room_id')==$room->id ? 'selected' : '' }}
                                                data-capacity="{{ $room->capacity ?? 0 }}"
                                                data-facilities="{{ $room->facilities ?? '' }}">
                                                {{ $room->name }} (Kapasitas: {{ $room->capacity ?? '-' }} orang)
                                            </option>
                                            @endforeach
                                        </select>
                                        @error('room_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <div class="form-text">Pilih ruangan yang sesuai dengan kebutuhan kegiatan Anda
                                        </div>
                                    </div>

                                    <!-- Room Preview -->
                                    <div class="room-preview" id="roomPreview" style="display: none;">
                                        <h6>Detail Ruangan</h6>
                                        <p class="mb-2" id="roomCapacity">Kapasitas: -</p>
                                        <p class="mb-0" id="roomFacilities">Fasilitas: -</p>
                                    </div>
                                </div>

                                <!-- Informasi Pemesan Section -->
                                <div class="form-section">
                                    <h6 class="section-title">
                                        <i class="bi bi-person-badge"></i>
                                        Informasi Pemesan
                                    </h6>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="form-label">Nama Pemesan *</label>
                                                <input type="text" name="booked_by" value="{{ old('booked_by') }}"
                                                    class="form-control @error('booked_by') is-invalid @enderror"
                                                    placeholder="Masukkan nama lengkap" required>
                                                @error('booked_by')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="form-label">Bidang/Bagian</label>
                                                <input type="text" name="bidang" value="{{ old('bidang') }}"
                                                    class="form-control @error('bidang') is-invalid @enderror"
                                                    placeholder="Contoh: Bidang Operasi">
                                                @error('bidang')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Detail Kegiatan Section -->
                                <div class="form-section">
                                    <h6 class="section-title">
                                        <i class="bi bi-clipboard-check"></i>
                                        Detail Kegiatan
                                    </h6>

                                    <div class="form-group">
                                        <label class="form-label">Judul Kegiatan *</label>
                                        <input type="text" name="title" value="{{ old('title') }}"
                                            class="form-control @error('title') is-invalid @enderror"
                                            placeholder="Contoh: Rapat Koordinasi Tim Operasi" required>
                                        @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label class="form-label d-block">Konsumsi</label>
                                        <div class="d-flex gap-3 mt-2">

                                            <div class="form-check">
                                                <input
                                                    class="form-check-input @error('consumption') is-invalid @enderror"
                                                    type="checkbox" name="consumption[]" value="Snack" id="checkSnack"
                                                    {{ (is_array(old('consumption')) && in_array('Snack', old('consumption'))) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="checkSnack">
                                                    Snack
                                                </label>
                                            </div>

                                            <div class="form-check">
                                                <input
                                                    class="form-check-input @error('consumption') is-invalid @enderror"
                                                    type="checkbox" name="consumption[]" value="Nasi" id="checkMakan"
                                                    {{ (is_array(old('consumption')) && in_array('Nasi', old('consumption'))) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="checkMakan">
                                                    Nasi
                                                </label>
                                            </div>
                                        </div>

                                        @error('consumption')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                        <div class="form-text">Centang salah satu atau keduanya jika diperlukan.</div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="form-label">Kebutuhan Khusus</label>
                                                <input type="text" name="kebutuhan" value="{{ old('kebutuhan') }}"
                                                    class="form-control @error('kebutuhan') is-invalid @enderror"
                                                    placeholder="Kebutuhan khusus ruangan">
                                                @error('kebutuhan')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="form-label">Jumlah Peserta *</label>
                                                <input type="number" min="1" name="jumlah_orang"
                                                    value="{{ old('jumlah_orang') }}"
                                                    class="form-control @error('jumlah_orang') is-invalid @enderror"
                                                    placeholder="Perkiraan jumlah peserta" required>
                                                @error('jumlah_orang')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Waktu Pelaksanaan Section -->
                                <div class="form-section">
                                    <h6 class="section-title">
                                        <i class="bi bi-clock"></i>
                                        Waktu Pelaksanaan
                                    </h6>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="form-label">Tanggal & Jam Mulai *</label>
                                                <input type="datetime-local" name="start_time"
                                                    value="{{ old('start_time') }}"
                                                    class="form-control @error('start_time') is-invalid @enderror"
                                                    required>
                                                @error('start_time')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="form-label">Tanggal & Jam Selesai *</label>
                                                <input type="datetime-local" name="end_time"
                                                    value="{{ old('end_time') }}"
                                                    class="form-control @error('end_time') is-invalid @enderror"
                                                    required>
                                                @error('end_time')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-text">
                                        <i class="bi bi-info-circle"></i> Pastikan waktu yang dipilih tidak bentrok
                                        dengan jadwal lain
                                    </div>
                                </div>

                                <!-- Informasi Tambahan -->
                                <div class="form-section">
                                    <h6 class="section-title">
                                        <i class="bi bi-chat-left-text"></i>
                                        Informasi Tambahan
                                    </h6>

                                    <div class="form-group">
                                        <label class="form-label">Deskripsi Kegiatan</label>
                                        <textarea name="description" rows="4"
                                            class="form-control @error('description') is-invalid @enderror"
                                            placeholder="Jelaskan detail kegiatan, agenda, atau kebutuhan khusus lainnya...">{{ old('description') }}</textarea>
                                        @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <div class="form-text">Opsional: Tambahkan informasi detail tentang kegiatan
                                            Anda</div>
                                    </div>
                                </div>

                                <!-- Action Buttons -->
                                <div class="d-flex justify-content-between align-items-center pt-3">
                                    <!-- <a href="{{ route('home') }}" class="btn btn-outline-secondary">
                                        <i class="bi bi-arrow-left me-2"></i>Kembali ke Dashboard
                                    </a> -->
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-send-check me-2"></i>Ajukan Pemesanan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Room selection preview
        document.addEventListener('DOMContentLoaded', function() {
            const roomSelect = document.getElementById('roomSelect');
            const roomPreview = document.getElementById('roomPreview');
            const roomCapacity = document.getElementById('roomCapacity');
            const roomFacilities = document.getElementById('roomFacilities');

            roomSelect.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];

                if (selectedOption.value) {
                    const capacity = selectedOption.getAttribute('data-capacity');
                    const facilities = selectedOption.getAttribute('data-facilities');

                    roomCapacity.textContent = `Kapasitas: ${capacity} orang`;
                    roomFacilities.textContent = `Fasilitas: ${facilities || 'Standar meeting room'}`;

                    roomPreview.style.display = 'block';
                } else {
                    roomPreview.style.display = 'none';
                }
            });

            // Trigger change event on page load if room is already selected
            if (roomSelect.value) {
                roomSelect.dispatchEvent(new Event('change'));
            }

            // Form validation and step indication
            const form = document.getElementById('bookingForm');
            const steps = document.querySelectorAll('.step');

            form.addEventListener('submit', function(e) {
                // Add loading state to button
                const submitBtn = this.querySelector('button[type="submit"]');
                submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Memproses...';
                submitBtn.disabled = true;

                // Simulate step completion
                steps.forEach(step => step.classList.add('active'));
            });

            // Date validation
            const startTimeInput = document.querySelector('input[name="start_time"]');
            const endTimeInput = document.querySelector('input[name="end_time"]');

            function validateDates() {
                const startTime = new Date(startTimeInput.value);
                const endTime = new Date(endTimeInput.value);

                if (startTime && endTime && startTime >= endTime) {
                    endTimeInput.setCustomValidity('Waktu selesai harus setelah waktu mulai');
                } else {
                    endTimeInput.setCustomValidity('');
                }
            }

            startTimeInput.addEventListener('change', validateDates);
            endTimeInput.addEventListener('change', validateDates);
        });
    </script>
</body>

</html>