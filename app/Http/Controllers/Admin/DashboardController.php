<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Auction;
use App\Models\Bid;
use App\Models\Category;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users'          => User::where('role', 'user')->count(),
            'active_users'         => User::where('role', 'user')->where('status', 'active')->count(),
            'banned_users'         => User::where('role', 'user')->where('status', 'banned')->count(),
            'total_auctions'       => Auction::count(),
            'pending_auctions'     => Auction::where('status', 'pending')->count(),
            'active_auctions'      => Auction::where('status', 'active')->count(),
            'closed_auctions'      => Auction::where('status', 'closed')->count(),
            'total_bids'           => Bid::count(),
            'total_revenue'        => Auction::where('status', 'closed')->whereNotNull('winner_id')->sum('current_price'),
            'total_categories'     => Category::count(),
        ];

        $recentAuctions = Auction::with(['seller', 'category'])
            ->latest()
            ->take(8)
            ->get();

        $recentBids = Bid::with(['user', 'auction'])
            ->latest()
            ->take(8)
            ->get();

        // Chart data: auctions per month (last 6 months)
        $auctionChart = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $auctionChart[] = [
                'month' => $date->format('M'),
                'count' => Auction::whereYear('created_at', $date->year)
                                  ->whereMonth('created_at', $date->month)
                                  ->count(),
            ];
        }

        // Chart data: bids per month (last 6 months)
        $bidChart = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $bidChart[] = [
                'month' => $date->format('M'),
                'count' => Bid::whereYear('created_at', $date->year)
                              ->whereMonth('created_at', $date->month)
                              ->count(),
            ];
        }

        // Top categories by auction count
        $topCategories = Category::withCount('auctions')
            ->orderByDesc('auctions_count')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats', 'recentAuctions', 'recentBids', 'auctionChart', 'bidChart', 'topCategories'
        ));
    }
}
