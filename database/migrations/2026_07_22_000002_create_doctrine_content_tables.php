<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('doctrine_denominations', function (Blueprint $table): void {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->text('summary');
            $table->string('status', 80)->default('Em breve');
            $table->string('review_status', 80)->default('Pendente');
            $table->date('last_reviewed_at')->nullable();
            $table->unsignedInteger('position')->default(0);
            $table->timestamps();
        });

        Schema::create('doctrine_topics', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('doctrine_denomination_id')->constrained('doctrine_denominations')->cascadeOnDelete();
            $table->string('slug');
            $table->string('title');
            $table->text('description');
            $table->unsignedInteger('position')->default(0);
            $table->timestamps();

            $table->unique(['doctrine_denomination_id', 'slug']);
        });

        Schema::create('doctrine_questions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('doctrine_topic_id')->constrained('doctrine_topics')->cascadeOnDelete();
            $table->text('question');
            $table->text('short_answer');
            $table->string('category', 120);
            $table->string('classification', 80);
            $table->json('references')->nullable();
            $table->string('review_status', 80)->default('Revisão inicial');
            $table->text('editorial_note')->nullable();
            $table->json('sources')->nullable();
            $table->unsignedInteger('position')->default(0);
            $table->timestamps();
        });

        Schema::create('doctrine_comparison_topics', function (Blueprint $table): void {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->text('summary');
            $table->unsignedInteger('position')->default(0);
            $table->timestamps();
        });

        Schema::create('doctrine_comparison_positions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('doctrine_comparison_topic_id');
            $table->foreignId('doctrine_denomination_id');
            $table->string('status', 80)->default('Pendente');
            $table->string('classification', 120)->default('Pendente de curadoria');
            $table->text('stance');
            $table->json('references')->nullable();
            $table->text('review_note')->nullable();
            $table->unsignedInteger('position')->default(0);
            $table->timestamps();

            $table->unique(['doctrine_comparison_topic_id', 'doctrine_denomination_id'], 'doctrine_pos_topic_denom_unique');
            $table->foreign('doctrine_comparison_topic_id', 'doctrine_pos_topic_fk')
                ->references('id')
                ->on('doctrine_comparison_topics')
                ->cascadeOnDelete();
            $table->foreign('doctrine_denomination_id', 'doctrine_pos_denom_fk')
                ->references('id')
                ->on('doctrine_denominations')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doctrine_comparison_positions');
        Schema::dropIfExists('doctrine_comparison_topics');
        Schema::dropIfExists('doctrine_questions');
        Schema::dropIfExists('doctrine_topics');
        Schema::dropIfExists('doctrine_denominations');
    }
};
