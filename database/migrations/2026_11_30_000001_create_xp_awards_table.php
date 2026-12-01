<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * XP a learner earned: for a lesson (by lesson id) the first time it's
     * completed, and for a practice question (by question id) the first time
     * it's answered correctly. The unique key makes each one count once, and
     * the amount is kept as it was when earned.
     */
    public function up(): void
    {
        Schema::create('xp_awards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('type', 20);
            $table->string('content_id', 100);
            $table->unsignedInteger('xp');
            $table->timestamps();

            $table->unique(['user_id', 'type', 'content_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('xp_awards');
    }
};
