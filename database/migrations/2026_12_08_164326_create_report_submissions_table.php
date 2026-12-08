<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('report_submissions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('report_id')
                ->constrained('reports')
                ->restrictOnDelete();

            $table->foreignId('submitted_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('recipient_teacher_id')
                ->constrained('teacher_profiles')
                ->restrictOnDelete();

            $table->unsignedInteger('submission_number');

            $table->text('student_note')->nullable();

            $table->enum('status', [
                'submitted',
                'under_review',
                'revision_requested',
                'approved',
                'rejected'
            ])->default('submitted');

            $table->timestamp('submitted_at');

            $table->timestamps();

            $table->unique([
                'report_id',
                'submission_number'
            ]);

            $table->index([
                'recipient_teacher_id',
                'status'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_submissions');
    }
};