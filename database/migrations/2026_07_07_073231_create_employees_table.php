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
        Schema::create('employees', function (Blueprint $table) {
            $table->id();

            // Employee basic information
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();

            // Employment details
            $table->string('department');
            $table->string('designation');
            $table->date('joining_date');

            // Financial details (Basic salary with 10 digits and 2 decimals)
            $table->decimal('basic_salary', 10, 2);

            // Employee status (1 = Active, 0 = Inactive)
            $table->boolean('is_active')->default(true);

            // Created at and updated at timestamps
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
