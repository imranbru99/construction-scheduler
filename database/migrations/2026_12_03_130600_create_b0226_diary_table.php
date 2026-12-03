<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0226_diary', function (Blueprint $table) {
            $table->id();
            $table->string('location_name');
            $table->string('severity');
            $table->string('witness_name');
            $table->unsignedInteger('minutes_spent')->default(0);
            $table->string('next_step');
            $table->date('happened_on')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0226_diary');
    }
};
