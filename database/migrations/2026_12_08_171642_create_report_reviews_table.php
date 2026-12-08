<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('report_reviews', function (Blueprint $table) {
            $table->id();

            $table->foreignId('submission_id')
                ->constrained('report_submissions')
                ->restrictOnDelete();

            $table->foreignId('reviewer_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->unsignedInteger('review_number');

            $table->enum('decision', [
                'revision_requested',
                'approved',
                'rejected'
            ])->nullable();

            $table->text('general_comment')->nullable();

            $table->timestamp('reviewed_at')->nullable();

            $table->timestamps();

            $table->unique([
                'submission_id',
                'review_number'
            ]);

            $table->index([
                'reviewer_id',
                'decision'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_reviews');
    }
};