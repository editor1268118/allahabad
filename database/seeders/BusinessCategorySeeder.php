<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BusinessCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $categories = [
            'Packers & Movers', 'Courier Services', 'Pest Control', 'AC Repair', 'Electricians', 
            'Plumbers', 'Home Cleaning', 'Beauty Parlours', 'Schools', 'Colleges', 
            'Hospitals', 'Doctors', 'Restaurants', 'Hotels', 'Real Estate Agents', 
            'Car Rentals', 'Wedding Photographers', 'Yoga Classes', 'Gyms', 
            'Internet Service Providers', 'Solar Power Dealers', 'Painters', 
            'Interior Designers', 'Jewellery Showrooms', 'Automobile Showrooms',
            'Tailors', 'Laundry Services', 'Pet Shops', 'Book Shops', 'Gift Shops',
            'Hardware Stores', 'Electrical Shops', 'Mobile Repair', 'Computer Repair',
            'Advocates', 'Chartered Accountants', 'Insurance Agents', 'Driving Schools',
            'Security Services', 'Printing Services', 'Event Organisers', 'Travel Agents'
        ];

        foreach ($categories as $cat) {
            \App\Models\BusinessCategory::create([
                'name' => $cat,
                'slug' => \Illuminate\Support\Str::slug($cat)
            ]);
        }
    }
}
