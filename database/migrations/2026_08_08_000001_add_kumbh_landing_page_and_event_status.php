<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up()
    {
        if (Schema::hasTable('kumbh') && ! Schema::hasColumn('kumbh', 'status')) {
            Schema::table('kumbh', function (Blueprint $table) {
                $table->string('status')->default('published')->after('eye');
            });
        }

        if (Schema::hasTable('pages')) {
            DB::table('pages')->updateOrInsert(
                ['slug' => 'kumbh-mela'],
                [
                    'title' => 'Kumbh Mela Guide',
                    'content' => $this->defaultKumbhContent(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }

    public function down()
    {
        if (Schema::hasTable('kumbh') && Schema::hasColumn('kumbh', 'status')) {
            Schema::table('kumbh', function (Blueprint $table) {
                $table->dropColumn('status');
            });
        }
    }

    private function defaultKumbhContent(): string
    {
        return Str::of(<<<'HTML'
<h2>About Kumbh Mela</h2>
<p>Kumbh Mela is one of India's most important spiritual gatherings, bringing pilgrims, saints, travellers, and cultural explorers together for sacred bathing, rituals, discourses, and community celebrations.</p>
<p>The festival rotates among four holy cities: Prayagraj at the confluence of the Ganges, Yamuna, and the mythical Saraswati; Haridwar on the Ganges River; Nashik on the Godavari River; and Ujjain on the Shipra River.</p>
<p>For Prayagraj visitors, Kumbh is deeply connected with the Sangam, local heritage, akharas, spiritual camps, cultural programmes, food, accommodation, transport, and city services. This page brings together useful Kumbh information and current event listings published by the admin team.</p>
HTML)->toString();
    }
};
