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
            $table->boolean('is_verified')->default(false)->after('is_claimed');
        });

        Schema::table('leads', function (Blueprint $table) {
            $table->unsignedBigInteger('business_listing_id')->nullable()->after('id');
            $table->foreign('business_listing_id')->references('id')->on('business_listings')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->dropForeign(['business_listing_id']);
            $table->dropColumn('business_listing_id');
        });

        Schema::table('business_listings', function (Blueprint $table) {
            $table->dropColumn('is_verified');
        });
    }
};
