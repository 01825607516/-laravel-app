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
  
    Schema::create('salaries', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); // ইমপ্লয়ি আইডি
        $table->string('month'); // যেমন: June 2026
        $table->decimal('basic_salary', 10, 2); // মূল বেতন
        $table->decimal('allowance', 10, 2)->default(0); // বোনাস/অন্যান্য ভাতা
        $table->decimal('deduction', 10, 2)->default(0); // জরিমানা/কাটা টাকা
        $table->decimal('net_salary', 10, 2); // সর্বমোট বেতন
        $table->string('status')->default('Paid'); // Paid / Pending
        $table->timestamps();
    });
}
    

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salaries');
    }
};
