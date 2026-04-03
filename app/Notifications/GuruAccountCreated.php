<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class GuruAccountCreated extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public string $plainPassword
    ) {
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $sekolahName = $notifiable->sekolah->nama ?? 'Sekolah';

        return (new MailMessage)
            ->subject('Selamat Datang di Sistem e-Kinerja Guru ' . $sekolahName)
            ->greeting('Halo ' . $notifiable->name . ',')
            ->line('Akun Anda telah berhasil dibuat di Sistem e-Kinerja Guru ' . $sekolahName . '.')
            ->line('Berikut adalah kredensial login Anda:')
            ->line('**Email:** ' . $notifiable->email)
            ->line('**Password:** ' . $this->plainPassword)
            ->line('**NIP:** ' . $notifiable->nip)
            ->line('**Mata Pelajaran:** ' . $notifiable->mata_pelajaran)
            ->action('Login ke Dashboard', url('/login'))
            ->line('Harap segera mengganti password Anda setelah login pertama kali untuk keamanan akun Anda.')
            ->line('Jika Anda memiliki pertanyaan, silakan hubungi administrator sekolah.')
            ->salutation('Salam, Tim ' . $sekolahName);
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'user_id' => $notifiable->id,
            'email' => $notifiable->email,
        ];
    }
}
