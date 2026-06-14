<?php

namespace App\Notifications;

use App\Models\Auction;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class AuctionRejected extends Notification
{
    use Queueable;

    public function __construct(public Auction $auction, public string $reason) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type'       => 'auction_rejected',
            'title'      => 'Auction Rejected',
            'message'    => 'Your auction "' . $this->auction->title . '" was rejected. Reason: ' . $this->reason,
            'auction_id' => $this->auction->id,
            'auction_slug' => $this->auction->slug,
            'reason'     => $this->reason,
            'icon'       => 'bi-x-circle',
            'color'      => 'danger',
        ];
    }
}
