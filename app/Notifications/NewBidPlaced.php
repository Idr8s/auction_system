<?php

namespace App\Notifications;

use App\Models\Auction;
use App\Models\Bid;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewBidPlaced extends Notification
{
    use Queueable;

    public function __construct(
        public Auction $auction,
        public Bid $bid,
        public bool $isOutbid = false
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        if ($this->isOutbid) {
            return [
                'type'       => 'outbid',
                'title'      => 'You have been outbid!',
                'message'    => 'Someone placed a higher bid of $' . number_format($this->bid->amount, 2) . ' on "' . $this->auction->title . '".',
                'auction_id' => $this->auction->id,
                'auction_slug' => $this->auction->slug,
                'amount'     => $this->bid->amount,
                'icon'       => 'bi-arrow-up-circle',
                'color'      => 'warning',
            ];
        }

        return [
            'type'       => 'new_bid',
            'title'      => 'New bid on your auction!',
            'message'    => 'A bid of $' . number_format($this->bid->amount, 2) . ' was placed on "' . $this->auction->title . '".',
            'auction_id' => $this->auction->id,
            'auction_slug' => $this->auction->slug,
            'amount'     => $this->bid->amount,
            'icon'       => 'bi-currency-dollar',
            'color'      => 'success',
        ];
    }
}
