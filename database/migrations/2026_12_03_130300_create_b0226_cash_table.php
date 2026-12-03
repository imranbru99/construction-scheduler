<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0226_cash', function (Blueprint $table) {
            $table->id();
            $table->string('payer_name');
            $table->date('due_on')->nullable();
            $table->string('method_name');
            $table->string('money_state');
            $table->string('reference_code');
            $table->date('chase_on')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0226_cash');
    }
};
