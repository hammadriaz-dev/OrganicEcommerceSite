<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('incomplete_orders', function (Blueprint $table) {
            DB::statement("ALTER TABLE incomplete_orders MODIFY phone VARCHAR(255) NULL");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('incomplete_orders', function (Blueprint $table) {
            DB::statement("ALTER TABLE incomplete_orders MODIFY phone VARCHAR(255) NOT NULL");
        });
    }
};
