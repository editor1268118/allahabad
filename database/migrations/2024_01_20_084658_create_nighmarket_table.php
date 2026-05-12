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
        Schema::create('nighmarket', function (Blueprint $table) {
            $table->id();
            $table->string("banner")->nullable();
            $table->string("photo1")->nullable();
            $table->string("photo2")->nullable();
            $table->string("photo3")->nullable();
            $table->string("photo4")->nullable();
            $table->string("photo5")->nullable();
            $table->string("name")->nullable();
            $table->string("about")->nullable();
            $table->string("open")->nullable();
            $table->string("close")->nullable();
            $table->string("area")->nullable();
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
        Schema::dropIfExists('nighmarket');
    }
};
