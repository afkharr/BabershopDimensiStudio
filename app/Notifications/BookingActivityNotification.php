<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class BookingActivityNotification extends Notification
{
    use Queueable;

    protected $title;
    protected $message;
    protected $type;
    protected $bookingId;

    public function __construct($title, $message, $type, $bookingId)
    {
        $this->title = $title;
        $this->message = $message;
        $this->type = $type;
        $this->bookingId = $bookingId;
    }

    // Notifikasi disimpan ke database.
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    // Data yang disimpan ke tabel notifications.
    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => $this->title,
            'message' => $this->message,
            'type' => $this->type,
            'booking_id' => $this->bookingId,
        ];
    }
}
