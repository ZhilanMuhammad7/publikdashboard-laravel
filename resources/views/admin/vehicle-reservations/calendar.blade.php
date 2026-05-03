@extends('layouts.admin')

@section('content')
    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css' rel='stylesheet' />

    <div class="container-fluid py-4">
        <div class="card border-0 shadow-sm" style="border-radius: 16px;">
            <div class="card-header bg-white d-flex justify-content-between align-items-center p-4"
                style="border-radius: 16px 16px 0 0;">
                <h5 class="mb-0 fw-bold" style="color: #15677b;">
                    <i class="fas fa-calendar-alt me-2"></i>Kalender Peminjaman Kendaraan
                </h5>
                <a href="{{ route('vehicle-reservations.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar
                </a>
            </div>
            <div class="card-body p-4">
                <div class="alert alert-info bg-opacity-10 border-0 mb-4">
                    <i class="fas fa-info-circle me-2"></i> Menampilkan jadwal kendaraan yang statusnya <strong>Approved
                        (Aktif)</strong>.
                </div>

                <div id='calendar' style="min-height: 600px;"></div>
            </div>
        </div>
    </div>

    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js'></script>
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/locales/id.js'></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var calendarEl = document.getElementById('calendar');

            var eventsData = [
                @foreach ($reservations as $res)
                    {
                        id: '{{ $res->id }}',
                        title: '{{ $res->vehicle->license_plate ?? 'Kendaraan' }} - {{ $res->borrower_name }}',
                        start: '{{ \Carbon\Carbon::parse($res->start_time)->toIso8601String() }}',
                        @if ($res->end_time)
                            end: '{{ \Carbon\Carbon::parse($res->end_time)->toIso8601String() }}',
                        @endif
                        url: '{{ route('vehicle-reservations.show', $res->id) }}',
                        color: '{{ $res->vehicle->type == 'Car' ? '#15677b' : '#f39c12' }}'
                    },
                @endforeach
            ];

            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                locale: 'id',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },
                events: eventsData,
                eventClick: function(info) {
                    // Opsi new tab, comment info.jsEvent.preventDefault()
                    info.jsEvent.preventDefault();
                    window.open(info.event.url, '_blank');
                },
                eventTimeFormat: {
                    hour: '2-digit',
                    minute: '2-digit',
                    meridiem: false,
                    hour12: false
                }
            });

            calendar.render();
        });
    </script>
@endsection
