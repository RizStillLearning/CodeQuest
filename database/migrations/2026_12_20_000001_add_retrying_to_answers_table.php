<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Retrying a practice opens its wrong questions again. The wrong answer stays
     * until a new one replaces it, so a learner who leaves halfway still sees which
     * questions were wrong.
     */
    public function up(): void
    {
        Schema::table('answers', function (Blueprint $table) {
            $table->boolean('retrying')->default(false)->after('correct');
        });
    }

    public function down(): void
    {
        Schema::table('answers', function (Blueprint $table) {
            $table->dropColumn('retrying');
        });
    }
};
