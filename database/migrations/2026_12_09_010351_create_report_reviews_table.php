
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
                ->unique()
                ->constrained('report_submissions')
                ->cascadeOnDelete();

            $table->foreignId('reviewed_by')
                ->constrained('teacher_profiles')
                ->restrictOnDelete();

            $table->enum('review_status', [
                'revision',
                'approved'
            ]);

            $table->text('general_feedback')->nullable();

            $table->timestamp('reviewed_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_reviews');
    }
};
