<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword as BaseResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

class ResetPasswordNotification extends BaseResetPassword
{
    /**
     * Build the mail representation of the notification using a clean HTML Blade view
     * (avoids Markdown/CommonMark rendering issues on PHP 8.5).
     */
    public function toMail($notifiable)
    {
        $url = url(route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ], false));

        $expireMinutes = config('auth.passwords.' . config('auth.defaults.passwords') . '.expire', 60);
        $userName = $notifiable->nama ?? $notifiable->name ?? 'Pengguna';

        return (new MailMessage)
            ->subject('Atur Ulang Kata Sandi — Ibekami POS')
            ->view('emails.reset-password', [
                'url' => $url,
                'userName' => $userName,
                'expireMinutes' => $expireMinutes,
            ]);
    }
}
