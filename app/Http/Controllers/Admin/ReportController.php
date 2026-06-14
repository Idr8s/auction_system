<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Auction;
use App\Models\Bid;
use App\Models\User;
use App\Models\Category;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        // Monthly auction stats (last 12 months)
        $monthlyData = [];
        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthlyData[] = [
                'month'    => $date->format('M Y'),
                'auctions' => Auction::whereYear('created_at', $date->year)
                                     ->whereMonth('created_at', $date->month)->count(),
                'bids'     => Bid::whereYear('created_at', $date->year)
                                 ->whereMonth('created_at', $date->month)->count(),
                'revenue'  => Auction::where('status', 'closed')
                                     ->whereNotNull('winner_id')
                                     ->whereYear('created_at', $date->year)
                                     ->whereMonth('created_at', $date->month)
                                     ->sum('current_price'),
            ];
        }

        // Top 10 auctions by bid count
        $topAuctions = Auction::withCount('bids')
            ->orderByDesc('bids_count')
            ->take(10)
            ->get();

        // Top bidders
        $topBidders = User::withCount('bids')
            ->orderByDesc('bids_count')
            ->take(10)
            ->get();

        // Top sellers (by number of closed auctions)
        $topSellers = User::withCount(['auctions as closed_auctions_count' => function ($q) {
            $q->where('status', 'closed')->whereNotNull('winner_id');
        }])->orderByDesc('closed_auctions_count')->take(10)->get();

        // Category distribution
        $categoryStats = Category::withCount('auctions')
            ->orderByDesc('auctions_count')
            ->get();

        // Status distribution
        $statusStats = Auction::selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        $summary = [
            'total_revenue'    => Auction::where('status', 'closed')->whereNotNull('winner_id')->sum('current_price'),
            'avg_bid'          => Bid::avg('amount'),
            'avg_bids_per_auction' => Bid::count() > 0 ? round(Bid::count() / max(Auction::count(), 1), 1) : 0,
            'success_rate'     => Auction::where('status', 'closed')->count() > 0
                                  ? round(Auction::where('status', 'closed')->whereNotNull('winner_id')->count() / max(Auction::where('status', 'closed')->count(), 1) * 100, 1)
                                  : 0,
        ];

        return view('admin.reports.index', compact(
            'monthlyData', 'topAuctions', 'topBidders', 'topSellers', 'categoryStats', 'statusStats', 'summary'
        ));
    }
}
