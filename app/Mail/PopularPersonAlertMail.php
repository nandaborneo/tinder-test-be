<?php

namespace App\Mail;

use App\Models\Person;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PopularPersonAlertMail extends Mailable
{
    use Queueable, SerializesModels;

    public Person $person;

    /**
     * Create a new message instance.
     */
    public function __construct(Person $person)
    {
        $this->person = $person;
    }

    /**
     * Build the message.
     */
    public function build(): self
    {
        return $this->subject('Popular person alert')
            ->view('emails.popular_person_alert')
            ->with([
                'person' => $this->person,
            ]);
    }
}
