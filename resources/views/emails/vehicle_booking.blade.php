<!DOCTYPE html>
<html>

<head>
    <title>Pemesanan Kendaraan Baru</title>
</head>

<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">

    <h2>Ada Permintaan Peminjaman Kendaraan Operasional</h2>

    <p>Halo Admin,</p>
    <p>Terdapat pengajuan peminjaman kendaraan operasional baru dengan status <strong>Pending</strong> yang memerlukan
        tindakan/persetujuan Anda di sistem PLN UP3 Dumai.</p>

    <table border="0" cellpadding="5"
        style="background-color: #f8f9fa; padding: 15px; border-radius: 8px; width: 100%; max-width: 600px;">
        <tr>
            <td width="150"><strong>Nama Peminjam</strong></td>
            <td>: {{ $reservation->borrower_name }}</td>
        </tr>
        <tr>
            <td><strong>Tujuan/Keperluan</strong></td>
            <td>: {{ $reservation->purpose }}</td>
        </tr>
        <tr>
            <td><strong>Kendaraan</strong></td>
            <td>: {{ $reservation->vehicle->name ?? 'Kendaraan Dihapus' }}
                ({{ $reservation->vehicle->license_plate ?? '-' }})</td>
        </tr>
        <tr>
            <td><strong>Waktu Keluar</strong></td>
            <td>: {{ \Carbon\Carbon::parse($reservation->start_time)->format('d M Y H:i') }}</td>
        </tr>
        <tr>
            <td><strong>Estimasi Kembali</strong></td>
            <td>:
                @if ($reservation->end_time)
                    {{ \Carbon\Carbon::parse($reservation->end_time)->format('d M Y H:i') }}
                @else
                    <em>Belum ditentukan</em>
                @endif
            </td>
        </tr>
    </table>

    <br>
    <p>Silakan login ke dashboard admin untuk meninjau ketersediaan kendaraan dan memberikan persetujuan (Approve) atau
        menolak (Reject) permintaan ini.</p>

    <a href="{{ route('vehicle-reservations.index') }}"
        style="background-color: #15677b; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block;">
        Buka Dashboard Admin
    </a>

    <br><br>
    <p style="font-size: 12px; color: #666;">
        Email ini dikirim secara otomatis oleh Sistem Management Website PLN UP3 Dumai.
    </p>

</body>

</html>
