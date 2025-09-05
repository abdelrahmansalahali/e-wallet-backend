<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\Topup;

class NewTopupNotification extends Notification
{
    use Queueable;

    protected $topup;

    public function __construct(Topup $topup)
    {
        $this->topup = $topup;
    }

    public function via($notifiable)
    {
        return ['database', 'mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject("New Top-up Request")
            ->line("User {$this->topup->user->email} requested a top-up of {$this->topup->amount}.")
            ->action('View Request', url('/admin/topups/'.$this->topup->id));
    }

    public function toArray($notifiable)
    {
        return [
            'topup_id' => $this->topup->id,
            'user_id' => $this->topup->user_id,
            'amount' => (string) $this->topup->amount,
        ];
    }
}
