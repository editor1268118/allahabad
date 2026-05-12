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
            $table->enum('verification_status', ['none', 'pending', 'verified', 'rejected'])->default('none')->after('status');
            $table->string('verification_document')->nullable()->after('verification_status');
            $table->timestamp('verified_at')->nullable()->after('verification_document');
            $table->text('verification_notes')->nullable()->after('verified_at');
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
            $table->dropColumn(['verification_status', 'verification_document', 'verified_at', 'verification_notes']);
        });
    }
};
