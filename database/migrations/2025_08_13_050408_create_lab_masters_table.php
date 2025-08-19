<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seed_lims_lab_masters', function (Blueprint $table) {
            $table->id();
            $table->string('lab_name', 100);
            $table->string('lab_id', 10)->unique();
            $table->string('lab_short_name', 30)->unique();
            $table->string('state');
            $table->string('district');
            $table->string('tehsil');
            $table->text('address');
            $table->string('city_town_village', 30);
            $table->string('pin_code', 6);
            $table->string('gst_number', 15);
            $table->string('pan_number', 10);
            $table->string('lab_logo_path')->nullable(); // Stores path to the logo
            $table->string('nabl_certificate_number')->nullable();
            $table->date('nabl_issue_date')->nullable();
            $table->date('nabl_valid_upto')->nullable();
            $table->string('nabl_certificate_path')->nullable(); // Stores path to cert
            $table->boolean('status')->default(true); // Active/Inactive
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seed_lims_lab_masters');
    }
};
