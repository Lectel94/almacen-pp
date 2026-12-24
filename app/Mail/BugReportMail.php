<?php

namespace App\Mail;

use App\Models\BugReport;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BugReportMail extends Mailable
{
    use Queueable, SerializesModels;

    public $bugReport;

    public function __construct(BugReport $bugReport)
    {
        $this->bugReport = $bugReport;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "[BUG] Nuevo reporte - {$this->bugReport->title}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.bug-report',
        );
    }
}
