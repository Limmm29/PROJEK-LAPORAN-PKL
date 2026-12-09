
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('report_status_histories', function (Blueprint $table) {
            $table->id();

            $table->foreignId('report_id')
                ->constrained('reports')
                ->cascadeOnDelete();

            $table->foreignId('submission_id')
                ->nullable()
                ->constrained('report_submissions')
                ->nullOnDelete();

            $table->foreignId('review_id')
                ->nullable()
                ->constrained('report_reviews')
                ->nullOnDelete();

            $table->enum('old_status', [
                'draft',
                'submitted',
                'revision',
                'approved'
            ])->nullable();

            $table->enum('new_status', [
                'draft',
                'submitted',
                'revision',
                'approved'
            ]);

            $table->foreignId('changed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->text('change_reason')->nullable();

            $table->timestamp('changed_at')->useCurrent();

            $table->index(['report_id', 'changed_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_status_histories');
    }
};
