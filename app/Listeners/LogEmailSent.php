<?php

namespace App\Listeners;

use App\Models\EmailLog;
use Illuminate\Mail\Events\MessageSent;
use Illuminate\Support\Facades\Log;

class LogEmailSent
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(MessageSent $event): void
    {
        $message = $event->message;

        // Get recipient email
        $recipients = $message->getTo();
        $recipientEmail = array_key_first($recipients);
        $recipientName = $recipients[$recipientEmail] ?? null;

        // Get subject
        $subject = $message->getSubject();

        // Determine notification type from subject
        $notificationType = $this->determineNotificationType($subject);

        // Log to database
        EmailLog::create([
            'recipient_email' => $recipientEmail,
            'recipient_name' => $recipientName,
            'subject' => $subject,
            'notification_type' => $notificationType,
            'status' => 'sent',
            'sent_at' => now(),
        ]);

        // Log to file
        Log::info("Email sent to {$recipientEmail}: {$subject}");
    }

    /**
     * Determine notification type from subject
     */
    private function determineNotificationType(string $subject): string
    {
        if (str_contains($subject, 'Selamat Datang')) {
            return 'guru_account_created';
        } elseif (str_contains($subject, 'Periode Penilaian Baru')) {
            return 'periode_activated';
        } elseif (str_contains($subject, 'Penilaian Kinerja Anda Telah Disetujui')) {
            return 'penilaian_approved';
        } elseif (str_contains($subject, 'Pengingat: Deadline')) {
            return 'deadline_reminder';
        }

        return 'other';
    }
}
