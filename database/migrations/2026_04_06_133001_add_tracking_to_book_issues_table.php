<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTrackingToBookIssuesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('book_issues', function (Blueprint $table) {
            $table->enum('issue_status', ['N', 'Y'])->default('N')->after('return_date');
            $table->timestamp('actual_return_date')->nullable()->after('issue_status');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('book_issues', function (Blueprint $table) {
            $table->dropColumn(['issue_status', 'actual_return_date']);
        });
    }
}
