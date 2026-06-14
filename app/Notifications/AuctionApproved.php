<?php

namespace App\Notifications;

use App\Models\Auction;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class AuctionApproved extends Notification
{
    use Queueable;

    public function __construct(public Auction $auction) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type'       => 'auction_approved',
            'title'      => 'Auction Approved! 🎊',
            'message'    => 'Your auction "' . $this->auction->title . '" has been approved and is now live.',
            'auction_id' => $this->auction->id,
            'auction_slug' => $this->auction->slug,
            'icon'       => 'bi-check-circle',
            'color'      => 'success',
        ];
    }
}
