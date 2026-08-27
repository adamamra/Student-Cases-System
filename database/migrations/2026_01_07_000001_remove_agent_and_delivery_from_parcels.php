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
            // حذف الأعمدة غير المطلوبة فقط إذا كانت موجودة
            if (Schema::hasColumn('parcels', 'agent_name')) {
                $table->dropColumn('agent_name');
            }
            if (Schema::hasColumn('parcels', 'agent_phone')) {
                $table->dropColumn('agent_phone');
            }
            if (Schema::hasColumn('parcels', 'agent_id_number')) {
                $table->dropColumn('agent_id_number');
            }
        });

        // حذف delivery_agent_id بشكل منفصل لتجنب مشاكل الـ foreign key
        if (Schema::hasColumn('parcels', 'delivery_agent_id')) {
            // حذف الـ foreign key أولاً إن وجد
            Schema::table('parcels', function (Blueprint $table) {
                try {
                    $table->dropForeign(['delivery_agent_id']);
                } catch (\Exception $e) {
                    // تجاهل الخطأ إذا لم يكن هناك foreign key
                }
                $table->dropColumn('delivery_agent_id');
            });
        }

        // حذف expires_at
        if (Schema::hasColumn('parcels', 'expires_at')) {
            Schema::table('parcels', function (Blueprint $table) {
                $table->dropColumn('expires_at');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('parcels', function (Blueprint $table) {
            $table->string('agent_name')->nullable();
            $table->string('agent_phone')->nullable();
            $table->string('agent_id_number')->nullable();
            $table->unsignedBigInteger('delivery_agent_id')->nullable();
            $table->dateTime('expires_at')->nullable();
        });
    }
};
