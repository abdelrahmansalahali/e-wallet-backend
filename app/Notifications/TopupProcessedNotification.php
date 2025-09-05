<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\Topup;

class TopupProcessedNotification extends Notification
{
    use Queueable;

    protected $topup;

    public function __construct(Topup $topup)
    {
        $this->topup = $topup;
    }

    public function via($notifiable)
    {
        return ['database','mail'];
    }

    public function toMail($notifiable)
    {
        $status = ucfirst($this->topup->status);
        return (new MailMessage)
            ->subject("Top-up {$status}")
            ->line("Your top-up request of {$this->topup->amount} has been {$this->topup->status}.")
            ->action('View Wallet', url('/wallet'));
    }

    public function toArray($notifiable)
    {
        return [
            'topup_id' => $this->topup->id,
            'status' => $this->topup->status,
            'amount' => (string) $this->topup->amount,
        ];
    }
}
