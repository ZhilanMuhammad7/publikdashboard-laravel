<!DOCTYPE html>
<html>

<head>
    <title>Pemesanan Ruangan Baru</title>
</head>

<body style="font-family: Arial, sans-serif; line-height: 1.6;">

    <h2>Ada Permintaan Peminjaman Ruangan Baru</h2>

    <p>Halo Admin,</p>
    <p>Ada pengajuan peminjaman ruangan baru dengan status <strong>Pending</strong> yang memerlukan tindakan Anda.</p>

    <table border="0" cellpadding="5">
        <tr>
            <td width="150"><strong>Peminjam</strong></td>
            <td>: {{ $booking->booked_by }}</td>
        </tr>
        <tr>
            <td><strong>Judul Acara</strong></td>
            <td>: {{ $booking->title }}</td>
        </tr>
        <tr>
            <td><strong>Ruangan</strong></td>
            <td>: {{ $booking->room->name ?? 'Ruangan' }}</td>
        </tr>
        <tr>
            <td><strong>Waktu Mulai</strong></td>
            <td>: {{ \Carbon\Carbon::parse($booking->start_time)->format('d M Y H:i') }}</td>
        </tr>
        <tr>
            <td><strong>Waktu Selesai</strong></td>
            <td>: {{ \Carbon\Carbon::parse($booking->end_time)->format('d M Y H:i') }}</td>
        </tr>
    </table>

    <br>
    <p>Silakan login ke dashboard untuk menyetujui atau menolak permintaan ini.</p>

    <a href="{{ route('admin.room-bookings.index') }}"
        style="background-color: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">
        Buka Dashboard Admin
    </a>

</body>

</html>