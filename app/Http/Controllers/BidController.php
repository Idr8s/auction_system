<?php

namespace App\Http\Controllers;

use App\Models\Auction;
use App\Services\AuctionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BidController extends Controller
{
    public function __construct(private AuctionService $auctionService) {}

    public function store(Request $request, Auction $auction)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01',
        ]);

        $result = $this->auctionService->placeBid(
            $auction,
            Auth::id(),
            (float) $request->amount,
            $request->ip()
        );

        if ($request->expectsJson()) {
            return response()->json($result, $result['success'] ? 200 : 422);
        }

        if ($result['success']) {
            return back()->with('success', $result['message']);
        }

        return back()->with('error', $result['message']);
    }

    public function history(Auction $auction)
    {
        $bids = $auction->bids()->with('user')->orderByDesc('amount')->get();
        return response()->json($bids);
    }
}
