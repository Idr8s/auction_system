<?php

namespace Database\Seeders;

use App\Models\Auction;
use App\Models\Bid;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Admin User ─────────────────────────────────────────────────────────
        $admin = User::create([
            'name'     => 'Admin User',
            'email'    => 'admin@auction.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
            'status'   => 'active',
            'phone'    => '+1 555-0100',
        ]);

        // ── Regular Users ──────────────────────────────────────────────────────
        $users = [];
        $userData = [
            ['name' => 'Alice Johnson',  'email' => 'alice@example.com'],
            ['name' => 'Bob Smith',      'email' => 'bob@example.com'],
            ['name' => 'Carol White',    'email' => 'carol@example.com'],
            ['name' => 'David Brown',    'email' => 'david@example.com'],
            ['name' => 'Emma Wilson',    'email' => 'emma@example.com'],
            ['name' => 'Frank Miller',   'email' => 'frank@example.com'],
            ['name' => 'Grace Lee',      'email' => 'grace@example.com'],
            ['name' => 'Henry Clark',    'email' => 'henry@example.com'],
            ['name' => 'Iris Davis',     'email' => 'iris@example.com'],
            ['name' => 'Jack Martinez', 'email' => 'jack@example.com'],
        ];

        foreach ($userData as $u) {
            $users[] = User::create([
                'name'     => $u['name'],
                'email'    => $u['email'],
                'password' => Hash::make('password'),
                'role'     => 'user',
                'status'   => 'active',
                'phone'    => '+1 555-0' . rand(100, 999),
            ]);
        }

        // ── Categories ─────────────────────────────────────────────────────────
        $categoriesData = [
            ['name' => 'Electronics',   'icon' => 'bi-laptop',         'description' => 'Phones, laptops, gadgets & more'],
            ['name' => 'Vehicles',      'icon' => 'bi-car-front',      'description' => 'Cars, motorcycles, trucks'],
            ['name' => 'Art',           'icon' => 'bi-palette',        'description' => 'Paintings, sculptures, digital art'],
            ['name' => 'Jewelry',       'icon' => 'bi-gem',            'description' => 'Rings, necklaces, watches'],
            ['name' => 'Collectibles',  'icon' => 'bi-collection',     'description' => 'Coins, stamps, vintage items'],
            ['name' => 'Fashion',       'icon' => 'bi-bag',            'description' => 'Clothing, shoes, accessories'],
            ['name' => 'Real Estate',   'icon' => 'bi-house',          'description' => 'Properties and land'],
            ['name' => 'Sports',        'icon' => 'bi-trophy',         'description' => 'Equipment, memorabilia'],
        ];

        $categories = [];
        foreach ($categoriesData as $c) {
            $categories[] = Category::create([
                'name'        => $c['name'],
                'slug'        => Str::slug($c['name']),
                'description' => $c['description'],
                'icon'        => $c['icon'],
                'status'      => 'active',
            ]);
        }

        // ── Auctions ───────────────────────────────────────────────────────────
        $auctionsData = [
            ['title' => 'MacBook Pro 16" M3 Max', 'category' => 0, 'price' => 1800, 'status' => 'active', 'end' => '+3 days'],
            ['title' => 'iPhone 15 Pro Max 256GB', 'category' => 0, 'price' => 800, 'status' => 'active', 'end' => '+5 days'],
            ['title' => 'Sony PlayStation 5 Bundle', 'category' => 0, 'price' => 400, 'status' => 'active', 'end' => '+2 days'],
            ['title' => '2022 Tesla Model S Plaid', 'category' => 1, 'price' => 55000, 'status' => 'active', 'end' => '+7 days'],
            ['title' => 'Vintage Harley Davidson 1965', 'category' => 1, 'price' => 12000, 'status' => 'active', 'end' => '+10 days'],
            ['title' => 'Original Picasso Sketch 1943', 'category' => 2, 'price' => 5000, 'status' => 'active', 'end' => '+4 days'],
            ['title' => 'Diamond Engagement Ring 2ct', 'category' => 3, 'price' => 3500, 'status' => 'active', 'end' => '+6 days'],
            ['title' => 'Rolex Submariner 2021', 'category' => 3, 'price' => 8000, 'status' => 'active', 'end' => '+1 day'],
            ['title' => '1952 Mickey Mantle Baseball Card', 'category' => 4, 'price' => 2500, 'status' => 'active', 'end' => '+8 days'],
            ['title' => 'Louis Vuitton Handbag Collection', 'category' => 5, 'price' => 1500, 'status' => 'active', 'end' => '+3 days'],
            ['title' => 'Modern Studio Apartment - NYC', 'category' => 6, 'price' => 180000, 'status' => 'active', 'end' => '+14 days'],
            ['title' => 'Signed Michael Jordan Jersey', 'category' => 7, 'price' => 1200, 'status' => 'active', 'end' => '+2 days'],
            ['title' => 'DJI Mavic 3 Pro Drone', 'category' => 0, 'price' => 600, 'status' => 'pending', 'end' => '+5 days'],
            ['title' => 'Antique Oak Writing Desk 1890', 'category' => 4, 'price' => 800, 'status' => 'pending', 'end' => '+4 days'],
            ['title' => 'Samsung 85" QLED TV 2024', 'category' => 0, 'price' => 1200, 'status' => 'closed', 'end' => '-1 day'],
            ['title' => 'Gibson Les Paul Custom Guitar', 'category' => 7, 'price' => 2200, 'status' => 'closed', 'end' => '-2 days'],
        ];

        $auctions = [];
        foreach ($auctionsData as $i => $a) {
            $seller = $users[$i % count($users)];
            $startingPrice = $a['price'];

            $auction = Auction::create([
                'user_id'       => $seller->id,
                'category_id'   => $categories[$a['category']]->id,
                'title'         => $a['title'],
                'slug'          => Str::slug($a['title']),
                'description'   => 'This is a premium ' . $a['title'] . '. Excellent condition, fully authenticated. Don\'t miss this rare opportunity to own this incredible item. Shipping worldwide. All items come with certificate of authenticity.',
                'starting_price' => $startingPrice,
                'current_price' => $startingPrice,
                'bid_increment' => max(10, $startingPrice * 0.02),
                'status'        => $a['status'],
                'start_time'    => now()->subDays(1),
                'end_time'      => now()->modify($a['end']),
                'condition'     => 'used',
                'location'      => 'New York, USA',
            ]);

            $auctions[] = $auction;
        }

        // ── Bids (on active auctions) ──────────────────────────────────────────
        $activeAuctions = Auction::where('status', 'active')->get();

        foreach ($activeAuctions as $auction) {
            $bidAmount = (float) $auction->starting_price;
            $numBids = rand(3, 10);

            for ($b = 0; $b < $numBids; $b++) {
                $bidAmount += (float) $auction->bid_increment * rand(1, 3);
                $bidder = $users[array_rand($users)];

                // Skip if bidder is the seller
                if ($bidder->id === $auction->user_id) continue;

                Bid::create([
                    'auction_id' => $auction->id,
                    'user_id'    => $bidder->id,
                    'amount'     => $bidAmount,
                    'is_winning' => false,
                    'created_at' => now()->subHours(rand(1, 72)),
                ]);
            }

            // Mark highest bid as winning and update auction
            $highestBid = Bid::where('auction_id', $auction->id)->orderByDesc('amount')->first();
            if ($highestBid) {
                $highestBid->update(['is_winning' => true]);
                $auction->update([
                    'current_price' => $highestBid->amount,
                    'total_bids'    => Bid::where('auction_id', $auction->id)->count(),
                ]);
            }
        }

        // ── Closed auctions - set winners ──────────────────────────────────────
        $closedAuctions = Auction::where('status', 'closed')->get();
        foreach ($closedAuctions as $auction) {
            $bidAmount = (float) $auction->starting_price;
            for ($b = 0; $b < 5; $b++) {
                $bidAmount += (float) $auction->bid_increment * rand(1, 3);
                $bidder = $users[array_rand($users)];
                if ($bidder->id === $auction->user_id) continue;

                Bid::create([
                    'auction_id' => $auction->id,
                    'user_id'    => $bidder->id,
                    'amount'     => $bidAmount,
                    'is_winning' => false,
                    'created_at' => now()->subDays(rand(2, 5)),
                ]);
            }

            $highestBid = Bid::where('auction_id', $auction->id)->orderByDesc('amount')->first();
            if ($highestBid) {
                $highestBid->update(['is_winning' => true]);
                $auction->update([
                    'current_price' => $highestBid->amount,
                    'total_bids'    => Bid::where('auction_id', $auction->id)->count(),
                    'winner_id'     => $highestBid->user_id,
                    'winner_bid_id' => $highestBid->id,
                ]);
            }
        }

        $this->command->info('✅ Auction system seeded!');
        $this->command->info('   Admin: admin@auction.com / password');
        $this->command->info('   User:  alice@example.com / password');
    }
}
