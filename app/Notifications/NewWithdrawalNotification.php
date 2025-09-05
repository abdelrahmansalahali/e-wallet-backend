<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\Withdrawal;

class NewWithdrawalNotification extends Notification
{
    use Queueable;

    protected $withdrawal;

    public function __construct(Withdrawal $withdrawal)
    {
        $this->withdrawal = $withdrawal;
    }

    public function via($notifiable)
    {
        return ['database', 'mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject("New Withdrawal Request")
            ->line("User {$this->withdrawal->user->email} requested a withdrawal of {$this->withdrawal->amount}.")
            ->action('View Request', url('/admin/withdrawals/'.$this->withdrawal->id));
    }

    public function toArray($notifiable)
    {
        return [
            'withdrawal_id' => $this->withdrawal->id,
            'user_id'       => $this->withdrawal->user_id,
            'amount'        => (string) $this->withdrawal->amount,
        ];
    }
}
