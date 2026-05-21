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
        Schema::table('doctors', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
        });

        Schema::rename('categories', 'departments');

        Schema::table('doctors', function (Blueprint $table) {
            $table->renameColumn('category_id', 'department_id');
        });

        Schema::table('doctors', function (Blueprint $table) {
            $table->foreign('department_id')->references('id')->on('departments')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('doctors', function (Blueprint $table) {
            $table->dropForeign(['department_id']);
        });

        Schema::table('doctors', function (Blueprint $table) {
            $table->renameColumn('department_id', 'category_id');
        });

        Schema::rename('departments', 'categories');

        Schema::table('doctors', function (Blueprint $table) {
            $table->foreign('category_id')->references('id')->on('categories')->cascadeOnDelete();
        });
    }
};
