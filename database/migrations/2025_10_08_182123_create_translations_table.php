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
        Schema::create('translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->string('source_text', 2000);
            $table->string('source_language', 5)->default('en');
            $table->string('target_language', 5);
            $table->text('translated_text');
            $table->enum('source', ['google_api', 'human_edited'])->default('google_api');
            $table->boolean('is_approved')->default(false);
            $table->integer('usage_count')->default(1);
            $table->timestamp('last_used_at');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['source_language', 'target_language']);
            $table->index(['usage_count']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('translations');
    }
};
