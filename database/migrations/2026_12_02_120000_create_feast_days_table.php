<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('feast_days', function (Blueprint $table) {
            $table->id();
            $table->string('feast_name');
            $table->date('falls_on')->nullable();
            $table->string('rank_name');
            $table->string('color_name');
            $table->string('reading_ref');
            $table->boolean('observed')->default(false);
            $table->text('notice')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feast_days');
    }
};
