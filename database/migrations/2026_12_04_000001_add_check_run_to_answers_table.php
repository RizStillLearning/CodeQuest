<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * A write_code question with a check runs the learner's program a second time with
     * other starting values. These keep what that run printed and the error it hit
     * (null when it didn't run), so the feedback can show why the answer failed.
     */
    public function up(): void
    {
        Schema::table('answers', function (Blueprint $table) {
            $table->text('check_output')->nullable()->after('error');
            $table->text('check_error')->nullable()->after('check_output');
        });
    }

    public function down(): void
    {
        Schema::table('answers', function (Blueprint $table) {
            $table->dropColumn(['check_output', 'check_error']);
        });
    }
};
