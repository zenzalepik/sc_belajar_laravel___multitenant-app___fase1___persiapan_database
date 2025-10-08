<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Schema::create('tenants', function (Blueprint $table) {
        //     $table->id();
        //     $table->timestamps();
        // });
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();
            $table->string('name');           // Nama tenant
            $table->string('domain')->unique(); // Subdomain atau domain tenant
            $table->string('db_name');        // Nama database tenant
            $table->string('db_username');    // Username database tenant
            $table->string('db_password');    // Password database tenant
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tenants');
    }
};
