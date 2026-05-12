<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('business_listings', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->after('id'); // owner
            $table->unsignedBigInteger('location_id')->nullable()->after('business_category_id');
            $table->boolean('is_featured')->default(false)->after('status');
            $table->string('price_range')->nullable()->after('description'); // e.g. ₹₹, ₹₹₹
            $table->decimal('rating_avg', 3, 2)->default(0)->after('is_featured');
            $table->string('open_time')->nullable();
            $table->string('close_time')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('business_listings', function (Blueprint $table) {
            //
        });
    }
};
