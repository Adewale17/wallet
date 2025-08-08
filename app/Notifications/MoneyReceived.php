<?php
namespace App\Notifications;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
class MoneyReceived extends Notification
{
    use Queueable;
    protected $amount;
    protected $senderName;
    public function
        __construct(
        $amount,
        $senderName
    ) {
        $this->amount = $amount;
        $this->senderName = $senderName;
    }

    public function via($notifiable)
    {
        return ['database']; // saves in database
    }

    public function toDatabase($notifiable)
    {
        return [
            'message' => "You received ₦" . number_format($this->amount, 2) . " from " . $this->senderName,
        ];
    }
}
