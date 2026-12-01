<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('targetdivision')) {
            Schema::table('targetdivision', function (Blueprint $table) {
                if (!Schema::hasColumn('targetdivision', 'target_as')) {
                    $table->integer('target_as')->default(0)->after('target_s');
                }
                if (!Schema::hasColumn('targetdivision', 'target_bplus')) {
                    $table->integer('target_bplus')->default(0)->after('target_a');
                }
                if (!Schema::hasColumn('targetdivision', 'actual_as')) {
                    $table->integer('actual_as')->default(0)->after('actual_s');
                }
                if (!Schema::hasColumn('targetdivision', 'actual_bplus')) {
                    $table->integer('actual_bplus')->default(0)->after('actual_a');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('targetdivision')) {
            Schema::table('targetdivision', function (Blueprint $table) {
                $cols = array_filter(['target_as', 'target_bplus', 'actual_as', 'actual_bplus'], fn ($c) => Schema::hasColumn('targetdivision', $c));
                if (!empty($cols)) {
                    $table->dropColumn($cols);
                }
            });
        }
    }
};
