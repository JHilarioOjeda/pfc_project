<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('timeouts', function (Blueprint $table) {
            $table->unsignedInteger('minutes')->nullable()->after('type');
        });

        // Convierte los registros existentes de horas a minutos.
        DB::statement('UPDATE timeouts SET minutes = ROUND(hours * 60) WHERE hours IS NOT NULL');

        Schema::table('timeouts', function (Blueprint $table) {
            $table->dropColumn('hours');
        });
    }

    public function down(): void
    {
        Schema::table('timeouts', function (Blueprint $table) {
            $table->decimal('hours', 10, 6)->nullable()->after('type');
        });

        DB::statement('UPDATE timeouts SET hours = minutes / 60 WHERE minutes IS NOT NULL');

        Schema::table('timeouts', function (Blueprint $table) {
            $table->dropColumn('minutes');
        });
    }
};
