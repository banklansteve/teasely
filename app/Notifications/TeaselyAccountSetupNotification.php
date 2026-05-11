<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\URL;

class TeaselyAccountSetupNotification extends Notification
{
    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            Carbon::now()->addMinutes((int) Config::get('auth.verification.expire', 60)),
            [
                'id' => $notifiable->getKey(),
                'hash' => sha1($notifiable->getEmailForVerification()),
            ]
        );

        $firstName = $notifiable->first_name ?: __('there');

        return (new MailMessage)
            ->subject(__('Welcome to :app — confirm your email', ['app' => config('app.name')]))
            ->markdown('mail.teasely.account-setup', [
                'user' => $notifiable,
                'firstName' => $firstName,
                'verificationUrl' => $verificationUrl,
                'supportCopy' => __('If you did not create an account, no action is needed.'),
            ]);
    }
}
