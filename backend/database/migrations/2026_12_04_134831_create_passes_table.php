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
        Schema::create('passes', function (Blueprint $table) {
            $table->id();
            $table->string("name", 20);
            $table->enum("category", ["A", "B", "C", "D", "E", "F", "G", "global"]);
            $table->enum("validation_type", ["flexi", "containous"]);
            $table->enum("age_group", ["Adult 1st", "Adult 2nd", "Senior 1st", "Senior 2nd", "Twin 1st", "Twin 2nd", "Youth 1st", "Youth 2nd"]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('passes');
    }
};
