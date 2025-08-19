<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('seed_lims_year_masters', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('year')->unique();
            $table->enum('status', ['Active', 'Closed', 'Upcoming']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seed_lims_year_masters');
    }
};
