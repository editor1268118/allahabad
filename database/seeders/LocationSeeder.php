<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Location;
use Illuminate\Support\Str;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $areas = [
            'Civil Lines', 'Katra', 'Naini', 'Phaphamau', 'Jhalwa', 
            'Preetam Nagar', 'Teliyarganj', 'Georgetown', 'Ashok Nagar', 
            'Rajapur', 'Tagore Town', 'Allahapur', 'Mumfordganj', 'Daraganj',
            'Johnstonganj', 'Dhoomanganj', 'Himmatganj', 'Chowk', 'Rambagh',
            'Kalyani Devi', 'Meerapur', 'Mundera', 'Andawa', 'Phulpur',
            'Koraon', 'Meja', 'Handia', 'Soraon', 'Jhunsi', 'Bamrauli'
        ];

        foreach ($areas as $area) {
            Location::firstOrCreate(
                ['slug' => Str::slug($area)],
                ['name' => $area, 'pincode' => null]
            );
        }
    }
}
