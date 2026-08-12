<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\GoodsReceipt;

class GoodsReceiptCreated extends Notification
{
    use Queueable;

    public $goodsReceipt;

    /**
     * Create a new notification instance.
     */
    public function __construct($goodsReceipt)
    {
        $this->goodsReceipt = $goodsReceipt;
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
            'message' => 'Goods Receipt #' . $this->goodsReceipt->receipt_id . ' has been created for PO #' . $this->goodsReceipt->po_id . '.',
            'link' => '/purchase-orders/' . $this->goodsReceipt->po_id
        ];
    }
}