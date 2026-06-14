<?php

namespace App\Services;

use App\Models\Auction;
use App\Models\Bid;
use App\Notifications\AuctionWon;
use App\Notifications\NewBidPlaced;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AuctionService
{
    /**
     * Place a bid on an auction.
     */
    public function placeBid(Auction $auction, int $userId, float $amount, string $ip): array
    {
        // Validations
        if (!$auction->isActive()) {
            return ['success' => false, 'message' => 'This auction is not currently active.'];
        }

        if ($auction->user_id === $userId) {
            return ['success' => false, 'message' => 'You cannot bid on your own auction.'];
        }

        $minBid = $auction->minimumBid();
        if ($amount < $minBid) {
            return ['success' => false, 'message' => "Minimum bid is $" . number_format($minBid, 2)];
        }

        DB::transaction(function () use ($auction, $userId, $amount, $ip, &$result) {
            // Mark old winning bid as not winning
            Bid::where('auction_id', $auction->id)->where('is_winning', true)->update(['is_winning' => false]);

            // Get the previously highest bidder before creating new bid
            $previousHighestBid = $auction->bids()->where('is_winning', false)->orderByDesc('amount')->first();

            // Create new bid
            $bid = Bid::create([
                'auction_id' => $auction->id,
                'user_id'    => $userId,
                'amount'     => $amount,
                'is_winning' => true,
                'ip_address' => $ip,
            ]);

            // Update auction
            $auction->update([
                'current_price' => $amount,
                'total_bids'    => $auction->total_bids + 1,
            ]);

            $auction->refresh();

            // Notify seller
            $auction->seller->notify(new NewBidPlaced($auction, $bid));

            // Notify outbid user if different from new bidder
            if ($previousHighestBid && $previousHighestBid->user_id !== $userId) {
                $previousHighestBid->user->notify(new NewBidPlaced($auction, $bid, true));
            }

            $result = ['success' => true, 'bid' => $bid, 'message' => 'Bid placed successfully!'];
        });

        return $result ?? ['success' => false, 'message' => 'Something went wrong.'];
    }

    /**
     * Close all expired auctions and select winners.
     */
    public function closeExpiredAuctions(): int
    {
        $count = 0;
        $expiredAuctions = Auction::where('status', 'active')
            ->where('end_time', '<=', now())
            ->get();

        foreach ($expiredAuctions as $auction) {
            $this->closeAuction($auction);
            $count++;
        }

        return $count;
    }

    /**
     * Close a single auction and select winner.
     */
    public function closeAuction(Auction $auction): void
    {
        $highestBid = $auction->bids()->orderByDesc('amount')->first();

        if ($highestBid) {
            $auction->update([
                'status'        => 'closed',
                'winner_id'     => $highestBid->user_id,
                'winner_bid_id' => $highestBid->id,
            ]);

            $highestBid->update(['is_winning' => true]);

            // Notify winner
            $highestBid->user->notify(new AuctionWon($auction, $highestBid));
        } else {
            $auction->update(['status' => 'closed']);
        }
    }

    /**
     * Generate a unique slug for an auction.
     */
    public function generateSlug(string $title): string
    {
        $slug = Str::slug($title);
        $original = $slug;
        $count = 1;

        while (Auction::where('slug', $slug)->exists()) {
            $slug = $original . '-' . $count++;
        }

        return $slug;
    }

    /**
     * Store uploaded auction images and return paths.
     */
    public function storeImages(array $images): array
    {
        $paths = [];
        foreach ($images as $image) {
            $path = $image->store('auctions', 'public');
            $paths[] = $path;
        }
        return $paths;
    }
}
