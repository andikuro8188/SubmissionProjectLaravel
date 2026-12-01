<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jurusans', function (Blueprint $table) {
            if (!Schema::hasColumn('jurusans', 'jenjang')) {
                $table->string('jenjang')->nullable();
            }

            if (!Schema::hasColumn('jurusans', 'akreditasi')) {
                $table->string('akreditasi', 30)->nullable();
            }

            if (!Schema::hasColumn('jurusans', 'keterangan')) {
                $table->text('keterangan')->nullable();
            }
        });

        DB::statement(
            'ALTER TABLE jurusans MODIFY akreditasi VARCHAR(30) NULL'
        );
    }

    public function down(): void
    {
        Schema::table('jurusans', function (Blueprint $table) {
            if (Schema::hasColumn('jurusans', 'keterangan')) {
                $table->dropColumn('keterangan');
            }
        });
    }
};
