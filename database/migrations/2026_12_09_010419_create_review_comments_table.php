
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

            $table->foreignId('review_id')
                ->constrained('report_reviews')
                ->cascadeOnDelete();

            $table->foreignId('report_section_id')
                ->nullable()
                ->constrained('report_sections')
                ->nullOnDelete();

            $table->foreignId('parent_comment_id')
                ->nullable()
                ->constrained('review_comments')
                ->cascadeOnDelete();

            $table->foreignId('commented_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('comment_type', 50);

            $table->text('comment_content');

            $table->enum('resolution_status', [
                'open',
                'student_fixed',
                'resolved',
                'reopened'
            ])->default('open');

            $table->timestamp('resolved_at')->nullable();

            $table->timestamps();

            $table->index(['review_id', 'resolution_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('review_comments');
    }
};
