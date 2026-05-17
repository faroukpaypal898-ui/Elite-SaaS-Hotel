<?php

namespace App\Mail\HR;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\PayrollRecord;

class PayrollSlipMail extends Mailable
{
    use Queueable, SerializesModels;

    public PayrollRecord $payroll;

    /**
     * Create a new message instance.
     */
    public function __construct(PayrollRecord $payroll)
    {
        $this->payroll = $payroll;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Payroll Slip: ' . $this->payroll->period_year . '-' . str_pad($this->payroll->period_month, 2, '0', STR_PAD_LEFT),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.hr.payroll_slip',
            with: [
                'payroll' => $this->payroll,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
