<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * For write_code questions, the answer is the learner's program; these keep what
     * it printed and the error it hit, so the feedback can show them on any later visit.
     */
    public function up(): void
    {
        Schema::table('answers', function (Blueprint $table) {
            $table->text('output')->nullable()->after('answer');
            $table->text('error')->nullable()->after('output');
        });
    }

    public function down(): void
    {
        Schema::table('answers', function (Blueprint $table) {
            $table->dropColumn(['output', 'error']);
        });
    }
};
