<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AdminInvestmentNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;

    public $investment;

    public function __construct($user, $investment)
    {
        $this->user = $user;
        $this->investment = $investment;
    }

    public function build()
    {
        return $this->subject('New Investment - '.config('app.name'))
            ->view('emails.admin-investment-notification');
    }
}
