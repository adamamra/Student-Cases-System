<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::table('parcels', function (Blueprint $table) {
        $table->string('branch_name')->nullable()->change();
    });
}

public function down()
{
    Schema::table('parcels', function (Blueprint $table) {
        $table->string('branch_name')->nullable(false)->change();
    });
}
};
