<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id('id'); // ID column, auto-increment
            $table->string('user_name')->unique(); // Username column, unique
            $table->unsignedBigInteger('role_id'); // Role ID column (foreign key if needed)
            $table->unsignedBigInteger('user_detail_id'); // New user detail column
            $table->string('password'); // Password column
            $table->boolean('status')->default(true); // Status column (active/inactive)
            $table->timestamp('created_at')->useCurrent(); // Fixed to created_at
            $table->timestamp('updated_at')->nullable()->useCurrentOnUpdate(); // Fixed to updated_at

            // Foreign keys can be defined if you have the referenced tables
            // $table->foreign('role_id')->references('id')->on('roles');
            // $table->foreign('user_detail_id')->references('id')->on('user_details');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
