<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class Email extends Mailable
{
    use Queueable, SerializesModels;

    public string $emailSubject;
    public string $content;
    public array $ccReceiver;
    public array $emailAttachments;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(string $subject, string $content, array $ccReceiver, array $emailAttachments)
    {
        $this->emailSubject = $subject;
        $this->content = $content;
        $this->ccReceiver = $ccReceiver;
        $this->emailAttachments = $emailAttachments;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $mail = $this->subject($this->emailSubject)
            ->cc($this->ccReceiver)
            ->view('emails.email_template');

        foreach ($this->emailAttachments as $file) {
            $mail->attach(public_path($file['path']), [
                'as'   => $file['name'],
                'mime' => $file['mime'],
            ]);
        }

        return $mail;
    }
}
