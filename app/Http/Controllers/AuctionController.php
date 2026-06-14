<?php

namespace App\Http\Controllers;

use App\Models\Auction;
use App\Models\Category;
use App\Services\AuctionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuctionController extends Controller
{
    public function __construct(private AuctionService $auctionService) {}

    public function index(Request $request)
    {
        $query = Auction::with(['seller', 'category'])->withCount('bids')
                        ->where('status', 'active')
                        ->where('end_time', '>', now());

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->category) {
            $query->where('category_id', $request->category);
        }

        if ($request->min_price) {
            $query->where('current_price', '>=', $request->min_price);
        }

        if ($request->max_price) {
            $query->where('current_price', '<=', $request->max_price);
        }

        if ($request->sort === 'price_asc')  $query->orderBy('current_price');
        elseif ($request->sort === 'price_desc') $query->orderByDesc('current_price');
        elseif ($request->sort === 'ending_soon') $query->orderBy('end_time');
        elseif ($request->sort === 'most_bids') $query->orderByDesc('bids_count');
        else $query->latest();

        $auctions   = $query->paginate(12)->withQueryString();
        $categories = Category::where('status', 'active')
                              ->withCount(['auctions' => fn($q) => $q->where('status', 'active')->where('end_time', '>', now())])
                              ->get();

        return view('auctions.index', compact('auctions', 'categories'));
    }

    public function show(Auction $auction)
    {
        if (!in_array($auction->status, ['active', 'closed'])) {
            abort(404);
        }

        $auction->increment('views');
        $auction->load(['seller', 'category', 'bids.user', 'winner']);

        $isWatching = false;
        if (Auth::check()) {
            $isWatching = Auth::user()->watchedAuctions()->where('auction_id', $auction->id)->exists();
        }

        $relatedAuctions = Auction::where('category_id', $auction->category_id)
            ->where('status', 'active')
            ->where('id', '!=', $auction->id)
            ->take(4)
            ->get();

        return view('auctions.show', compact('auction', 'isWatching', 'relatedAuctions'));
    }

    public function create()
    {
        $categories = Category::where('status', 'active')->get();
        return view('auctions.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'          => 'required|string|max:255',
            'category_id'    => 'required|exists:categories,id',
            'description'    => 'required|string|min:20',
            'starting_price' => 'required|numeric|min:0.01',
            'reserve_price'  => 'nullable|numeric|min:0',
            'bid_increment'  => 'required|numeric|min:0.01',
            'end_time'       => 'required|date|after:+1 hour',
            'condition'      => 'required|in:new,used,refurbished',
            'location'       => 'nullable|string|max:100',
            'images.*'       => 'nullable|image|max:2048',
        ]);

        $imagePaths = [];
        if ($request->hasFile('images')) {
            $imagePaths = $this->auctionService->storeImages($request->file('images'));
        }

        Auction::create([
            ...$data,
            'user_id'       => Auth::id(),
            'slug'          => $this->auctionService->generateSlug($data['title']),
            'current_price' => $data['starting_price'],
            'images'        => $imagePaths,
            'status'        => 'pending',
        ]);

        return redirect()->route('dashboard.my-auctions')
                         ->with('success', 'Auction submitted for admin approval!');
    }

    public function edit(Auction $auction)
    {
        $this->authorize('update', $auction);

        if (!in_array($auction->status, ['pending', 'rejected'])) {
            return back()->with('error', 'Only pending or rejected auctions can be edited.');
        }

        $categories = Category::where('status', 'active')->get();
        return view('auctions.edit', compact('auction', 'categories'));
    }

    public function update(Request $request, Auction $auction)
    {
        $this->authorize('update', $auction);

        $data = $request->validate([
            'title'          => 'required|string|max:255',
            'category_id'    => 'required|exists:categories,id',
            'description'    => 'required|string|min:20',
            'starting_price' => 'required|numeric|min:0.01',
            'reserve_price'  => 'nullable|numeric|min:0',
            'bid_increment'  => 'required|numeric|min:0.01',
            'end_time'       => 'required|date|after:+1 hour',
            'condition'      => 'required|in:new,used,refurbished',
            'location'       => 'nullable|string|max:100',
            'images.*'       => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('images')) {
            $data['images'] = $this->auctionService->storeImages($request->file('images'));
        }

        $data['current_price'] = $data['starting_price'];
        $data['status'] = 'pending';
        $data['slug'] = $this->auctionService->generateSlug($data['title']);

        $auction->update($data);

        return redirect()->route('dashboard.my-auctions')
                         ->with('success', 'Auction updated and resubmitted for approval.');
    }

    public function destroy(Auction $auction)
    {
        $this->authorize('delete', $auction);

        if ($auction->status === 'active') {
            return back()->with('error', 'Cannot delete an active auction.');
        }

        $auction->delete();
        return redirect()->route('dashboard.my-auctions')->with('success', 'Auction deleted.');
    }

    public function toggleWatch(Auction $auction)
    {
        $user = Auth::user();
        $exists = $user->watchedAuctions()->where('auction_id', $auction->id)->exists();

        if ($exists) {
            $user->watchedAuctions()->detach($auction->id);
            $message = 'Auction removed from watchlist.';
        } else {
            $user->watchedAuctions()->attach($auction->id);
            $message = 'Auction added to watchlist!';
        }

        return back()->with('success', $message);
    }

    public function currentPrice(Auction $auction)
    {
        return response()->json([
            'current_price' => $auction->current_price,
            'total_bids'    => $auction->total_bids,
            'minimum_bid'   => $auction->minimumBid(),
            'time_left'     => $auction->timeLeft(),
            'is_active'     => $auction->isActive(),
        ]);
    }
}