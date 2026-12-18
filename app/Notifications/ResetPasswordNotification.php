<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword as BaseResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

class ResetPasswordNotification extends BaseResetPassword
{
    public function toMail($notifiable)
    {
        $url = url(config('app.url').route('password.reset', $this->token, false));

        return (new \Illuminate\Notifications\Messages\MailMessage)
            ->subject('Reset Kata Sandi Akun PSB Miftahul Ulum')
            ->view('emails.reset-password', ['url' => $url]);
    }
}