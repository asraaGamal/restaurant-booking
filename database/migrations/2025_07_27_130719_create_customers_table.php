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
        Schema::create('customers', function (Blueprint $table) {
            $table->id();// INT NOT NULL PRIMREY KEY UNSIGNED OUTA_INCREMENT
            $table->timestamps(); // created_at ,updated_at
            $table->string('cuts_name',100);
            $table->string('custs_email');
            $table->date('birth_data')->nullable();
            $table->enum('gender',['male','famle'])->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
