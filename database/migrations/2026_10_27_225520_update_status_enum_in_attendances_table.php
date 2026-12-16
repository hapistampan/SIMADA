<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE `attendances` MODIFY COLUMN `status` ENUM('hadir', 'terlambat', 'izin', 'sakit', 'alpa', 'alfa') DEFAULT 'alpa'");
        } else {
            Schema::table('attendances', function (Blueprint $table) {
                $table->string('status', 32)->default('alpa')->change();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE `attendances` MODIFY COLUMN `status` ENUM('hadir', 'izin', 'sakit', 'alpa') DEFAULT 'alpa'");
        }
    }
};
