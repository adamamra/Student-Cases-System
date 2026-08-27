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
        Schema::table('parcels', function (Blueprint $table) {
            // إضافة معلومات الطالب
            $table->string('student_name')->nullable()->after('agent_name');
            $table->string('student_number')->nullable()->after('student_name');
            $table->string('college')->nullable()->after('student_number');
            
            // إضافة معلومات القضية
            $table->string('case_title')->nullable()->after('parcel_number');
            $table->longText('case_content')->nullable()->after('case_title');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('parcels', function (Blueprint $table) {
            $table->dropColumn(['student_name', 'student_number', 'college', 'case_title', 'case_content']);
        });
    }
};
