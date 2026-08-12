<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\PurchaseRequest;

class PurchaseRequestCreated extends Notification
{
    use Queueable;

    public $purchaseRequest;

    /**
     * Create a new notification instance.
     */
    public function __construct($purchaseRequest)
    {
        $this->purchaseRequest = $purchaseRequest;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'message' => 'A new Purchase Request #' . $this->purchaseRequest->request_id . ' has been created.',
            'link' => '/purchase-requests/' . $this->purchaseRequest->request_id
        ];
    }
}