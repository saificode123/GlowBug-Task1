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
    Schema::create('students', function (Blueprint $table) {
        $table->id();
        $table->string('full_name'); // [cite: 6]
        $table->string('email')->unique(); // [cite: 7]
        $table->string('phone'); // [cite: 8]
        $table->string('degree'); // e.g., 'CS' or 'SE' [cite: 9]
        $table->string('university'); // [cite: 10]
        $table->boolean('is_graduated')->default(false); // Graduated Yes/No [cite: 11]
        $table->year('graduation_year')->nullable(); // Graduated in (year) [cite: 12]
        $table->boolean('had_internship')->default(false); // Had Internship [cite: 13]
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
