<?php

namespace App\Notifications;

use App\Models\PeriodePenilaian;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PeriodeActivated extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public PeriodePenilaian $periode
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
        $sekolahName = $this->periode->sekolah->nama ?? 'Sekolah';
        $role = $notifiable->role;

        // Determine dashboard URL based on role
        $dashboardUrl = match($role) {
            'guru' => url('/guru/dashboard'),
            'atasan' => url('/atasan/dashboard'),
            default => url('/dashboard'),
        };

        $message = (new MailMessage)
            ->subject('Periode Penilaian Baru Telah Diaktifkan - ' . $this->periode->nama_periode)
            ->greeting('Halo ' . $notifiable->name . ',')
            ->line('Periode penilaian baru telah diaktifkan di ' . $sekolahName . '.')
            ->line('**Nama Periode:** ' . $this->periode->nama_periode)
            ->line('**Tahun Ajaran:** ' . $this->periode->tahun_ajaran)
            ->line('**Tanggal Mulai:** ' . $this->periode->tanggal_mulai->format('d F Y'))
            ->line('**Tanggal Selesai:** ' . $this->periode->tanggal_selesai->format('d F Y'));

        if ($role === 'guru') {
            $message->line('Silakan segera melakukan penilaian diri dan penilaian sejawat sebelum deadline.')
                ->action('Mulai Penilaian', url('/guru/penilaian-diri'));
        } elseif ($role === 'atasan') {
            $message->line('Silakan segera melakukan penilaian atasan untuk guru-guru yang menjadi tanggung jawab Anda.')
                ->action('Lihat Daftar Penilaian', url('/atasan/penilaian'));
        }

        return $message->line('Pastikan untuk menyelesaikan penilaian sebelum periode berakhir.')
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
            'periode_id' => $this->periode->id,
            'nama_periode' => $this->periode->nama_periode,
            'tanggal_mulai' => $this->periode->tanggal_mulai,
            'tanggal_selesai' => $this->periode->tanggal_selesai,
        ];
    }
}
