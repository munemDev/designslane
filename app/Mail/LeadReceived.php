<?php

namespace App\Mail;

use App\Models\Lead;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class LeadReceived extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public Lead $lead) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: ($this->lead->type === 'package' ? 'New order: ' : 'New lead: ').$this->lead->name.' — '.$this->lead->subject(), replyTo: [new \Illuminate\Mail\Mailables\Address($this->lead->email, $this->lead->name)]);
    }

    public function content(): Content
    {
        return new Content(markdown: 'emails.lead-received');
    }
}
