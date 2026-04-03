<?php

namespace App\Notifications;

use App\Models\PeriodePenilaian;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class DeadlineReminder extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public PeriodePenilaian $periode,
        public array $incompleteTasks = []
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
        $daysRemaining = now()->diffInDays($this->periode->tanggal_selesai);

        $message = (new MailMessage)
            ->subject('Pengingat: Deadline Penilaian Akan Berakhir dalam ' . $daysRemaining . ' Hari')
            ->greeting('Halo ' . $notifiable->name . ',')
            ->line('Ini adalah pengingat bahwa periode penilaian **' . $this->periode->nama_periode . '** akan berakhir dalam **' . $daysRemaining . ' hari**.')
            ->line('**Tanggal Selesai:** ' . $this->periode->tanggal_selesai->format('d F Y'));

        // Add incomplete tasks information
        if (!empty($this->incompleteTasks)) {
            $message->line('Anda masih memiliki penilaian yang belum diselesaikan:');
            foreach ($this->incompleteTasks as $task) {
                $message->line('• ' . $task);
            }
        }

        if ($role === 'guru') {
            $message->line('Harap segera menyelesaikan penilaian diri dan penilaian sejawat Anda.')
                ->action('Selesaikan Penilaian', url('/guru/dashboard'));
        } elseif ($role === 'atasan') {
            $message->line('Harap segera menyelesaikan penilaian atasan untuk guru-guru yang menjadi tanggung jawab Anda.')
                ->action('Selesaikan Penilaian', url('/atasan/penilaian'));
        }

        return $message->line('Jangan sampai melewatkan deadline!')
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
            'tanggal_selesai' => $this->periode->tanggal_selesai,
            'incomplete_tasks' => $this->incompleteTasks,
        ];
    }
}
