<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('review_comments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('submission_id')
                ->constrained('report_submissions')
                ->restrictOnDelete();

            $table->foreignId('report_section_id')
                ->nullable()
                ->constrained('report_sections')
                ->restrictOnDelete();

            $table->foreignId('author_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('parent_id')
                ->nullable()
                ->constrained('review_comments')
                ->restrictOnDelete();

            $table->text('comment');

            $table->boolean('is_resolved')->default(false);

            $table->foreignId('resolved_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('resolved_at')->nullable();

            $table->timestamps();

            $table->index([
                'submission_id',
                'report_section_id'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('review_comments');
    }
};