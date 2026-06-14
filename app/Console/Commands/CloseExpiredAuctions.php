<?php

namespace App\Console\Commands;

use App\Services\AuctionService;
use Illuminate\Console\Command;

class CloseExpiredAuctions extends Command
{
    protected $signature = 'auctions:close-expired';
    protected $description = 'Close all expired auctions and select winners';

    public function handle(AuctionService $auctionService): void
    {
        $count = $auctionService->closeExpiredAuctions();
        $this->info("Closed {$count} expired auction(s).");
    }
}
