<?php

namespace App\Http\Controllers;

use App\Models\Auction;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredAuctions = Auction::with(['seller', 'category'])
            ->where('status', 'active')
            ->where('end_time', '>', now())
            ->withCount('bids')
            ->orderByDesc('total_bids')
            ->take(8)
            ->get();

        $endingSoon = Auction::with(['seller', 'category'])
            ->where('status', 'active')
            ->where('end_time', '>', now())
            ->orderBy('end_time')
            ->take(4)
            ->get();

        $categories = Category::withCount('auctions')
            ->where('status', 'active')
            ->orderByDesc('auctions_count')
            ->take(8)
            ->get();

        $stats = [
            'total_auctions' => Auction::where('status', '!=', 'pending')->count(),
            'active_auctions' => Auction::where('status', 'active')->count(),
            'total_categories' => Category::where('status', 'active')->count(),
            'total_bids'     => \App\Models\Bid::count(),
        ];

        return view('home', compact('featuredAuctions', 'endingSoon', 'categories', 'stats'));
    }
}
