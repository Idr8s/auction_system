<?php

namespace App\Http\Controllers;

use App\Models\Auction;
use App\Models\Bid;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $stats = [
            'my_auctions'  => $user->auctions()->count(),
            'active_auctions' => $user->auctions()->where('status', 'active')->count(),
            'my_bids'      => $user->bids()->count(),
            'auctions_won' => $user->wonAuctions()->count(),
            'watching'     => $user->watchedAuctions()->count(),
            'total_spent'  => $user->wonAuctions()->sum('current_price'),
        ];

        $recentBids = $user->bids()->with('auction')->latest()->take(5)->get();
        $recentAuctions = $user->auctions()->with('category')->latest()->take(5)->get();

        return view('dashboard.index', compact('stats', 'recentBids', 'recentAuctions'));
    }

    public function myAuctions(Request $request)
    {
        $query = Auth::user()->auctions()->with(['category'])->withCount('bids');

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $auctions = $query->latest()->paginate(10);
        return view('dashboard.my-auctions', compact('auctions'));
    }

    public function myBids(Request $request)
    {
        $bids = Auth::user()->bids()
            ->with(['auction.category'])
            ->latest()
            ->paginate(15);

        return view('dashboard.my-bids', compact('bids'));
    }

    public function wonAuctions()
    {
        $auctions = Auth::user()->wonAuctions()
            ->with(['category', 'seller'])
            ->latest()
            ->paginate(10);

        return view('dashboard.won', compact('auctions'));
    }

    public function watchlist()
    {
        $auctions = Auth::user()->watchedAuctions()
            ->with(['category', 'seller'])
            ->where('status', 'active')
            ->paginate(10);

        return view('dashboard.watchlist', compact('auctions'));
    }
}
