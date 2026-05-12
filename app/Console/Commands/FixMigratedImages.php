<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use App\Models\BusinessListing;

class FixMigratedImages extends Command
{
    protected $signature = 'fix:migrated-images';
    protected $description = 'Consolidate all migrated business images into the business_listings folder';

    public function handle()
    {
        $this->info("🚀 Consolidating images...");

        $folders = [
            'hospital', 'hotel', 'restaurant', 'school', 'beauty', 
            'shopping', 'place', 'temple', 'night', 'gallery'
        ];

        $targetFolder = 'public/business_listings';

        if (!Storage::exists($targetFolder)) {
            Storage::makeDirectory($targetFolder);
        }

        $listings = BusinessListing::whereNotNull('photo')->get();
        $count = 0;

        foreach ($listings as $listing) {
            $photo = $listing->photo;
            
            // If already in target folder, skip
            if (Storage::exists($targetFolder . '/' . $photo)) {
                continue;
            }

            $found = false;
            foreach ($folders as $folder) {
                $sourcePath = 'public/' . $folder . '/' . $photo;
                if (Storage::exists($sourcePath)) {
                    Storage::copy($sourcePath, $targetFolder . '/' . $photo);
                    $this->info("✅ Copied $photo from $folder");
                    $found = true;
                    $count++;
                    break;
                }
            }

            if (!$found) {
                $this->warn("⚠️ Could not find source for $photo");
            }
        }

        $this->info("✨ Finished! Consolidated $count images.");
        return 0;
    }
}
