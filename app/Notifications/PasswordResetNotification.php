<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PasswordResetNotification extends Notification
{
    use Queueable;

    protected $token;

    public function __construct($token)
    {
        $this->token = $token;
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
                    ->subject('Kode Reset Password Anda')
                    ->line('Anda menerima email ini karena ada permintaan reset password untuk akun Anda.')
                    ->line('Kode reset password Anda adalah: ' . $this->token)
                    ->line('Kode ini akan kedaluwarsa dalam 60 menit.')
                    ->line('Jika Anda tidak merasa melakukan permintaan ini, abaikan email ini.');
    }

    public function toArray($notifiable): array
    {
        return [];
    }
}