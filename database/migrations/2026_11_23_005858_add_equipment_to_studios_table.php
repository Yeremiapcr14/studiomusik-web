<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('studios', function (Blueprint $table) {
            // Daftar peralatan, contoh: ["Drum Pearl","Marshall","Yamaha PA"]
            $table->json('equipment')->nullable()->after('facilities');
        });
    }

    public function down(): void
    {
        Schema::table('studios', function (Blueprint $table) {
            $table->dropColumn('equipment');
        });
    }
};
