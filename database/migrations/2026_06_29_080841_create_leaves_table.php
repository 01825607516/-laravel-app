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
         Schema::create('leaves', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade'); // কোন ইমপ্লয়ি
    $table->string('leave_type'); // ছুটির ধরন (Sick, Casual, ইত্যাদি)
    $table->date('start_date'); // কবে থেকে ছুটি শুরু
    $table->date('end_date'); // কবে ছুটি শেষ
    $table->text('reason')->nullable(); // ছুটির কারণ
    $table->enum('status', ['Pending', 'Approved', 'Rejected'])->default('Pending'); // আবেদনের অবস্থা
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leaves');
    }
};
