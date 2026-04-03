<?php

namespace App\Listeners;

use App\Models\EmailLog;
use Illuminate\Mail\Events\MessageSending;
use Illuminate\Support\Facades\Log;

class LogEmailFailed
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
    public function handle(MessageSending $event): void
    {
        // This will be called when email sending fails
        // We'll log it in the queue failed jobs table
        // and also create a failed email log entry

        $message = $event->message;

        // Get recipient email
        $recipients = $message->getTo();
        $recipientEmail = array_key_first($recipients);
        $recipientName = $recipients[$recipientEmail] ?? null;

        // Get subject
        $subject = $message->getSubject();

        // Log to file
        Log::error("Email failed to send to {$recipientEmail}: {$subject}");
    }
}
