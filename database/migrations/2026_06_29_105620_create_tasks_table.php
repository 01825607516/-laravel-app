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
         Schema::create('tasks', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade'); // কোন ইমপ্লয়িকে কাজ দেওয়া হচ্ছে
    $table->string('title'); // টাস্কের নাম
    $table->text('description')->nullable(); // কাজের বিবরণ
    $table->date('due_date'); // জমা দেওয়ার শেষ তারিখ
    $table->enum('status', ['Pending', 'In Progress', 'Completed'])->default('Pending'); // কাজের অবস্থা
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
