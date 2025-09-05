<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class RequestStatusChangedNotification extends Notification
{
    use Queueable;

    protected $model;
    protected $type;   // 'topup'|'withdrawal'
    protected $status; // 'approved'|'rejected'
    protected $admin;

    public function __construct($model, string $type, string $status, $admin = null)
    {
        $this->model = $model;
        $this->type = $type;
        $this->status = $status;
        $this->admin = $admin;
    }

    public function via($notifiable)
    {
        return ['database', 'mail'];
    }

    public function toMail($notifiable)
    {
        $title = $this->type === 'topup' ? 'Top-up Request Update' : 'Withdrawal Request Update';
        $line = $this->status === 'approved'
            ? "Your {$this->type} request of {$this->model->amount} has been approved."
            : "Your {$this->type} request of {$this->model->amount} has been rejected.";

        return (new MailMessage)
            ->subject($title)
            ->greeting("Hello {$notifiable->name},")
            ->line($line)
            ->line($this->admin ? "Processed by: {$this->admin->name}" : '')
            ->action('Open Wallet', url('/')) // يمكنك تعديل الرابط لصفحة الـ wallet في الواجهة الأمامية
            ->line('Thank you for using our service.');
    }

    public function toDatabase($notifiable)
    {
        return [
            'type' => $this->type,
            'id' => $this->model->id,
            'amount' => $this->model->amount,
            'status' => $this->status,
            'message' => $this->status === 'approved' ? 'Your request was approved' : 'Your request was rejected',
        ];
    }
}
