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
    Schema::table('users', function (Blueprint $table) {
        // ইমপ্লয়ি কোন ডিপার্টমেন্টের, তার আইডি রাখার জন্য কলাম (এটি ফাকাও থাকতে পারে বা Nullable)
        $table->foreignId('department_id')->nullable()->constrained()->onDelete('set null');
    });
}

public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropConstrainedForeignId('department_id');
    });
}
    
};
