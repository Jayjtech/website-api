<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStatusToBecomeAgentsAndCoverageRequestsTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('become_agents', function (Blueprint $table) {
            $table->string('status', 20)->default('new')->after('recruiter');
        });

        Schema::table('coverage_requests', function (Blueprint $table) {
            $table->string('status', 20)->default('new')->after('preferred_time');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('become_agents', function (Blueprint $table) {
            $table->dropColumn('status');
        });

        Schema::table('coverage_requests', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
}
