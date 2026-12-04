<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cbt_student_exams', function (Blueprint $table) {
            $table->integer('extra_minutes')->default(0)->after('score');
        });
    }

    public function down(): void
    {
        Schema::table('cbt_student_exams', function (Blueprint $table) {
            $table->dropColumn('extra_minutes');
        });
    }
};
