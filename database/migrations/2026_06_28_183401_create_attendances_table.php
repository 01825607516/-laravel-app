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
       Schema::create('attendances', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade'); // কোন ইমপ্লয়ি
    $table->date('date'); // আজকের তারিখ
    $table->time('check_in')->nullable(); // কখন চেক-ইন করলেন
    $table->time('check_out')->nullable(); // কখন চেক-আউট করলেন
    $table->enum('status', ['Present', 'Absent', 'Late'])->default('Present'); // স্ট্যাটাস
    $table->timestamps();
});  
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
