<?php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class AdminCreatedUserNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public string $password,
        public string $verificationUrl,
    ) {}

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Your Account Has Been Created')
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line('An account has been created for you on ' . config('app.name') . '.')
            ->line('Here is your temporary password:')
            ->line('**' . $this->password . '**')
            ->line('Before you can log in, please verify your email address by clicking the button below.')
            ->action('Verify Email', $this->verificationUrl)
            ->line('After verifying, you can log in and change your password at any time.')
            ->salutation('Thanks, ' . config('app.name') . ' Team');
    }
}
