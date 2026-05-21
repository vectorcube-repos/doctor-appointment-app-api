<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('doctors', function (Blueprint $table) {
            $table->dropForeign(['department_id']);
        });

        Schema::rename('departments', 'specialities');

        Schema::table('doctors', function (Blueprint $table) {
            $table->renameColumn('department_id', 'speciality_id');
        });

        Schema::table('doctors', function (Blueprint $table) {
            $table->foreign('speciality_id')->references('id')->on('specialities')->cascadeOnDelete();
        });

        DB::table('media')
            ->where('model_type', 'App\Models\Department')
            ->update(['model_type' => 'App\Models\Speciality']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('media')
            ->where('model_type', 'App\Models\Speciality')
            ->update(['model_type' => 'App\Models\Department']);

        Schema::table('doctors', function (Blueprint $table) {
            $table->dropForeign(['speciality_id']);
        });

        Schema::table('doctors', function (Blueprint $table) {
            $table->renameColumn('speciality_id', 'department_id');
        });

        Schema::rename('specialities', 'departments');

        Schema::table('doctors', function (Blueprint $table) {
            $table->foreign('department_id')->references('id')->on('departments')->cascadeOnDelete();
        });
    }
};
