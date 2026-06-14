<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Auction;
use App\Notifications\AuctionApproved;
use App\Notifications\AuctionRejected;
use App\Services\AuctionService;
use Illuminate\Http\Request;

class AuctionController extends Controller
{
    public function __construct(private AuctionService $auctionService) {}

    public function index(Request $request)
    {
        $query = Auction::with(['seller', 'category'])->withCount('bids');

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->search) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->category) {
            $query->where('category_id', $request->category);
        }

        $auctions   = $query->latest()->paginate(15);
        $categories = \App\Models\Category::all();

        return view('admin.auctions.index', compact('auctions', 'categories'));
    }

    public function show(Auction $auction)
    {
        $auction->load(['seller', 'category', 'bids.user', 'winner']);
        return view('admin.auctions.show', compact('auction'));
    }

    public function approve(Auction $auction)
    {
        $auction->update([
            'status'     => 'active',
            'start_time' => now(),
        ]);

        $auction->seller->notify(new AuctionApproved($auction));

        return back()->with('success', 'Auction approved and now live!');
    }

    public function reject(Request $request, Auction $auction)
    {
        $request->validate(['reason' => 'required|string|max:500']);

        $auction->update([
            'status'           => 'rejected',
            'rejection_reason' => $request->reason,
        ]);

        $auction->seller->notify(new AuctionRejected($auction, $request->reason));

        return back()->with('success', 'Auction rejected and seller notified.');
    }

    public function forceClose(Auction $auction)
    {
        $this->auctionService->closeAuction($auction);
        return back()->with('success', 'Auction closed successfully.');
    }

    public function destroy(Auction $auction)
    {
        $auction->delete();
        return redirect()->route('admin.auctions.index')->with('success', 'Auction deleted.');
    }
}
