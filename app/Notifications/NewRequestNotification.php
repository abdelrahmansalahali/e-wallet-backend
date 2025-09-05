<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class NewRequestNotification extends Notification
{
    use Queueable;

    protected $model; // Topup or Withdrawal model
    protected $type;  // 'topup' or 'withdrawal'

    public function __construct($model, string $type)
    {
        $this->model = $model;
        $this->type = $type;
    }

    public function via($notifiable)
    {
        return ['database', 'mail'];
    }

    public function toMail($notifiable)
    {
        $amount = $this->model->amount;
        $title = $this->type === 'topup' ? 'New Top-up Request' : 'New Withdrawal Request';
        $line = $this->type === 'topup'
            ? "A new top-up request of $amount was created."
            : "A new withdrawal request of $amount was created.";

        $url = $this->type === 'topup' ? route('admin.topups.index') : route('admin.withdrawals.index');

        return (new MailMessage)
            ->subject($title)
            ->greeting('Hello Admin,')
            ->line($line)
            ->action('Open Panel', $url)
            ->line('You can check and process it from the admin panel.');
    }

    public function toDatabase($notifiable)
    {
        return [
            'type' => $this->type,
            'id' => $this->model->id,
            'amount' => $this->model->amount,
            'message' => $this->type === 'topup'
                ? "New top-up request of {$this->model->amount}"
                : "New withdrawal request of {$this->model->amount}",
            'link' => $this->type === 'topup' ? route('admin.topups.index') : route('admin.withdrawals.index'),
        ];
    }
}
