<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jadwals', function (Blueprint $table) {
            // add hari and periode for schedule positioning
            if (!Schema::hasColumn('jadwals', 'hari')) {
                $table->string('hari')->nullable()->after('kelas_id');
            }
            if (!Schema::hasColumn('jadwals', 'periode')) {
                $table->unsignedTinyInteger('periode')->nullable()->after('hari');
            }
        });
    }

    public function down(): void
    {
        Schema::table('jadwals', function (Blueprint $table) {
            if (Schema::hasColumn('jadwals', 'periode')) {
                $table->dropColumn('periode');
            }
            if (Schema::hasColumn('jadwals', 'hari')) {
                $table->dropColumn('hari');
            }
        });
    }
};
