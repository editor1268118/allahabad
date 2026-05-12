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
        Schema::create('school', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('photo')->nullable();
            $table->string('when')->nullable();
            $table->string('area')->nullable();
            $table->string('board')->nullable();
            $table->string('type')->nullable();
            $table->string('principal')->nullable(); 
            $table->string('website')->nullable(); 
            $table->string('contact')->nullable();
            $table->string('about')->nullable();
            $table->string('features')->nullable();
            $table->string('open')->nullable();
            $table->string('close')->nullable();
            $table->string('fees')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('school');
    }
};
