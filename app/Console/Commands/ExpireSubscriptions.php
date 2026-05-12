<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

use App\Models\BusinessListing;
use App\Models\Subscription;
use Carbon\Carbon;

class ExpireSubscriptions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'subscriptions:expire';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Expire subscriptions that have passed their end date';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $now = Carbon::now();

        // Find active subscriptions that have expired
        $expiredSubscriptions = Subscription::where('status', 'active')
            ->where('end_date', '<', $now)
            ->get();

        foreach ($expiredSubscriptions as $sub) {
            $sub->update(['status' => 'expired']);

            // Update the business listing
            $business = $sub->business;
            if ($business && $business->featured_until && $business->featured_until < $now) {
                $business->update([
                    'is_featured' => false,
                ]);
            }
        }

        $this->info(count($expiredSubscriptions) . ' subscriptions expired.');
        return Command::SUCCESS;
    }
}
