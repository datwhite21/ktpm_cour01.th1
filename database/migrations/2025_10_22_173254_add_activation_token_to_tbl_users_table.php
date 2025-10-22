<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::table('tbl_users', function (Blueprint $table) {
        $table->string('activation_token', 100)->nullable();
    });
}

public function down()
{
    Schema::table('tbl_users', function (Blueprint $table) {
        $table->dropColumn('activation_token');
    });
}


};
