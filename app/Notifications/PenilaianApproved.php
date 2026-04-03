<?php

namespace App\Notifications;

use App\Models\HasilPenilaian;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PenilaianApproved extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public HasilPenilaian $hasilPenilaian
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
        return (new MailMessage)
            ->subject('Penilaian Kinerja Anda Telah Disetujui')
            ->greeting('Halo ' . $notifiable->name . ',')
            ->line('Penilaian kinerja Anda untuk periode ' . $this->hasilPenilaian->periode->nama_periode . ' telah disetujui oleh atasan.')
            ->line('Berikut adalah hasil penilaian Anda:')
            ->line('• Nilai Diri (20%): ' . number_format($this->hasilPenilaian->nilai_diri, 2))
            ->line('• Nilai Atasan (50%): ' . number_format($this->hasilPenilaian->nilai_atasan, 2))
            ->line('• Nilai Sejawat (30%): ' . number_format($this->hasilPenilaian->nilai_sejawat, 2))
            ->line('• **Nilai Akhir: ' . number_format($this->hasilPenilaian->nilai_akhir, 2) . '**')
            ->action('Lihat Hasil Penilaian', url('/guru/hasil-penilaian'))
            ->line('Terima kasih atas dedikasi Anda dalam meningkatkan kualitas pendidikan.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'hasil_penilaian_id' => $this->hasilPenilaian->id,
            'periode_id' => $this->hasilPenilaian->periode_id,
            'nilai_akhir' => $this->hasilPenilaian->nilai_akhir,
        ];
    }
}
