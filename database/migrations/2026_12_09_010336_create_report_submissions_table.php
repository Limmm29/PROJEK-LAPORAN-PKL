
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
                ->cascadeOnDelete();

            $table->foreignId('report_version_id')
                ->constrained('report_versions')
                ->restrictOnDelete();

            $table->foreignId('submitted_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('teacher_id')
                ->constrained('teacher_profiles')
                ->restrictOnDelete();

            $table->unsignedInteger('submission_number');

            $table->text('submission_note')->nullable();

            $table->enum('status', [
                'pending',
                'revision',
                'approved'
            ])->default('pending');

            $table->timestamp('submitted_at');

            $table->timestamps();

            $table->unique([
                'report_id',
                'submission_number'
            ]);

            $table->index(['teacher_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_submissions');
    }
};
