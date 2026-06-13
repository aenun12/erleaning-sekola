<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jadwals', function (Blueprint $table) {
            if (! Schema::hasColumn('jadwals', 'periode_text')) {
                $table->string('periode_text')->nullable()->after('periode');
            }
        });

        // Optionally copy existing numeric periode into periode_text so old data is preserved
        if (Schema::hasTable('jadwals')) {
            \DB::table('jadwals')->whereNotNull('periode')->whereNull('periode_text')->chunkById(100, function ($rows) {
                foreach ($rows as $r) {
                    \DB::table('jadwals')->where('id', $r->id)->update(['periode_text' => (string) $r->periode]);
                }
            });
        }
    }

    public function down(): void
    {
        Schema::table('jadwals', function (Blueprint $table) {
            if (Schema::hasColumn('jadwals', 'periode_text')) {
                $table->dropColumn('periode_text');
            }
        });
    }
};
