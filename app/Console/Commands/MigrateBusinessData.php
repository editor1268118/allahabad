<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use App\Models\BusinessListing;
use App\Models\BusinessCategory;
use App\Models\Location;

class MigrateBusinessData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'migrate:business-data';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Migrate data from old legacy tables to unified business_listings table';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info("🚀 Starting data migration from legacy tables...");

        $mappings = [
            'hospital'    => 'Hospitals',
            'hotels'      => 'Hotels',
            'restaurants' => 'Restaurants',
            'school'      => 'Schools',
            'beauty'      => 'Beauty Parlours',
            'shopping'    => 'Gift Shops',
            'places'      => 'Tourist Places',
            'temple'      => 'Temples',
            'nighmarket'  => 'Night Markets',
            'gallery'     => 'Colleges',
        ];

        foreach ($mappings as $table => $categoryName) {
            if (!Schema::hasTable($table)) {
                $this->warn("⚠️ Table '$table' does not exist. Skipping...");
                continue;
            }

            $categoryId = $this->getCategoryIdByName($categoryName);
            if (!$categoryId) {
                // Scalability: Create category if it doesn't exist
                $categoryId = BusinessCategory::create([
                    'name' => $categoryName,
                    'slug' => Str::slug($categoryName)
                ])->id;
                $this->info("✨ Created new category: $categoryName");
            }

            $this->migrateTable($table, $categoryId);
        }

        $this->info("✅ Migration finished!");
        $this->verifyMigration();

        return 0;
    }

    /**
     * Get Category ID by Name
     */
    private function getCategoryIdByName($name)
    {
        return BusinessCategory::where('name', $name)->value('id');
    }

    /**
     * Migrate specific table
     */
    private function migrateTable($table, $categoryId)
    {
        $this->info("📦 Processing table: $table...");
        
        $records = DB::table($table)->get();
        $success = 0;
        $skipped = 0;

        foreach ($records as $record) {
            // Normalize name
            $name = $record->name ?? $record->business_name ?? null;
            if (!$name) {
                $this->warn("❌ Skipping ID {$record->id} in $table: Missing name");
                continue;
            }

            // Normalize phone
            $phone = $record->contact ?? $record->phone ?? null;

            // Find Location ID from Area name (Search for location name WITHIN the address string)
            $locationId = isset($record->area) ? $this->findLocationId($record->area) : null;

            // Duplicate Check (Name or Phone)
            $existingListing = BusinessListing::where('business_name', $name)
                ->when($phone, function ($q) use ($phone) {
                    return $q->orWhere('phone', $phone);
                })
                ->first();

            if ($existingListing) {
                // If it exists but missing location_id, update it
                if ($locationId && !$existingListing->location_id) {
                    $existingListing->update(['location_id' => $locationId]);
                    $success++;
                } else {
                    $skipped++;
                }
                continue;
            }

            DB::beginTransaction();
            try {
                $locationId = null;
                if (!empty($record->area)) {
                    $locationId = Location::where('name', 'like', '%' . trim($record->area) . '%')->value('id');
                }

                // Prepare extra_data (JSON)
                $commonColumns = ['id', 'name', 'slug', 'about', 'area', 'photo', 'rating', 'open', 'close', 'timing', 'website', 'created_at', 'updated_at', 'price', 'type', 'facilites', 'establish', 'photo1', 'photo2', 'photo3', 'photo4', 'photo5', 'banner', 'categorie', 'user'];
                
                $extraData = [];
                foreach ((array)$record as $key => $value) {
                    if (!in_array($key, $commonColumns) && $value !== null) {
                        $extraData[$key] = $value;
                    }
                }

                // Add useful but non-mapped fields to extra_data
                $extraMap = ['website', 'facilites', 'type', 'establish', 'categorie'];
                foreach ($extraMap as $field) {
                    if (isset($record->$field)) $extraData[$field] = $record->$field;
                }

                BusinessListing::create([
                    'business_name'        => $name,
                    'slug'                 => $this->generateSlug($name),
                    'business_category_id' => $categoryId,
                    'location_id'          => $locationId,
                    'owner_name'           => $record->user ?? 'Admin',
                    'phone'                => $phone ?? 'N/A',
                    'address'              => $record->area ?? 'Prayagraj',
                    'description'          => $record->about ?? null,
                    'photo'                => $record->photo ?? $record->banner ?? $record->photo1 ?? null,
                    'status'               => 'approved',
                    'listing_source'       => 'admin',
                    'is_claimed'           => false,
                    'rating_avg'           => floatval($record->rating ?? 0),
                    'open_time'            => $record->open ?? $record->timing ?? null,
                    'close_time'           => $record->close ?? null,
                    'price_range'          => $record->price ?? null,
                    'extra_data'           => !empty($extraData) ? $extraData : null,
                    'created_at'           => $record->created_at ?? now(),
                    'updated_at'           => $record->updated_at ?? now(),
                ]);

                DB::commit();
                $success++;
            } catch (\Exception $e) {
                DB::rollBack();
                $this->error("🔥 Error migrating ID {$record->id} from $table: " . $e->getMessage());
            }
        }

        $this->line("📊 Results for $table: $success migrated/updated, $skipped duplicates skipped.");
    }

    /**
     * Search for location name WITHIN the address string
     */
    private function findLocationId($address)
    {
        if (empty($address)) return null;

        $locations = Location::all();
        foreach ($locations as $location) {
            if (stripos($address, $location->name) !== false) {
                return $location->id;
            }
        }
        return null;
    }

    /**
     * Generate Unique Slug
     */
    private function generateSlug($name)
    {
        $slug = Str::slug($name);
        $original = $slug;
        $i = 1;
        while (BusinessListing::where('slug', $slug)->exists()) {
            $slug = $original . '-' . $i++;
        }
        return $slug;
    }

    /**
     * Verification
     */
    private function verifyMigration()
    {
        $this->info("🔎 Verifying migration results...");
        
        $total = BusinessListing::count();
        $nullNames = BusinessListing::whereNull('business_name')->count();
        $missingCategory = BusinessListing::whereNull('business_category_id')->count();

        $this->line("Total listings: $total");
        $this->line("Listings with null names: $nullNames");
        $this->line("Listings with missing category: $missingCategory");

        if ($nullNames == 0 && $missingCategory == 0) {
            $this->info("✅ Data integrity check passed!");
        } else {
            $this->warn("⚠️ Data integrity check found issues.");
        }
    }
}
