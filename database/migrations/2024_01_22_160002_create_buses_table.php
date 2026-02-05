<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('buses', function (Blueprint $table) {
            $table->id();
            $table->string('bus_number')->unique();
            $table->string('bus_name');
            $table->enum('bus_type', ['AC', 'Non-AC', 'Sleeper', 'Semi-Sleeper', 'Volvo']);
            $table->integer('total_seats');
            $table->json('seat_layout');
            $table->text('amenities')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('buses');
    }
};