<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\RoomBooking; // Import Model

class NewBookingNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $booking;

    /**
     * Create a new message instance.
     */
    public function __construct(RoomBooking $booking)
    {
        // Kita tangkap data booking yang baru dibuat
        $this->booking = $booking;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Notifikasi: Pemesanan Ruangan Baru Menunggu Persetujuan')
            ->view('emails.new_booking'); // Kita akan buat view ini di langkah 3
    }
}
