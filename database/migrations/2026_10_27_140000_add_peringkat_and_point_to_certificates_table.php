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
        Schema::table('certificates', function (Blueprint $table) {
            if (!Schema::hasColumn('certificates', 'peringkat')) {
                $table->string('peringkat')->nullable()->after('tingkat_prestasi');
            }
            if (!Schema::hasColumn('certificates', 'point')) {
                $table->integer('point')->nullable()->after('peringkat');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('certificates', function (Blueprint $table) {
            $table->dropColumn(['peringkat', 'point']);
        });
    }
};
