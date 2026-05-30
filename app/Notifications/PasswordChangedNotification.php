<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Carbon\Carbon;

class PasswordChangedNotification extends Notification
{
    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        $time = Carbon::now('Asia/Jakarta')->format('d M Y, H:i');

        return (new MailMessage)
            ->subject('Password Akun Anda Telah Diubah')
            ->greeting('Halo, ' . $notifiable->name . '!')
            ->line('Password akun Sistem Absensi SMK BINTANG NUSANTARA Anda telah berhasil diubah pada ' . $time . ' WIB.')
            ->line('Jika Anda tidak melakukan perubahan ini, segera hubungi administrator sekolah untuk mengamankan akun Anda.')
            ->line('Untuk keamanan, pastikan Anda login kembali dengan password baru Anda.')
            ->salutation('Salam Hangat, Tim SMK BINTANG NUSANTARA');
    }
}