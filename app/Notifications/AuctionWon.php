<?php

namespace App\Notifications;

use App\Models\Auction;
use App\Models\Bid;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class AuctionWon extends Notification
{
    use Queueable;

    public function __construct(public Auction $auction, public Bid $bid) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type'       => 'auction_won',
            'title'      => '🎉 You won an auction!',
            'message'    => 'Congratulations! You won "' . $this->auction->title . '" with a bid of $' . number_format($this->bid->amount, 2) . '.',
            'auction_id' => $this->auction->id,
            'auction_slug' => $this->auction->slug,
            'amount'     => $this->bid->amount,
            'icon'       => 'bi-trophy',
            'color'      => 'warning',
        ];
    }
}
