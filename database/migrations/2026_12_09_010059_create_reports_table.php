
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();

            $table->foreignId('student_id')
                ->constrained('student_profiles')
                ->restrictOnDelete();

            $table->foreignId('school_id')
                ->constrained('schools')
                ->restrictOnDelete();

            $table->foreignId('template_version_id')
                ->constrained('template_versions')
                ->restrictOnDelete();

            $table->string('report_code', 50)->unique();

            $table->string('report_title', 200);

            $table->json('school_snapshot');

            $table->enum('status', [
                'draft',
                'submitted',
                'revision',
                'approved'
            ])->default('draft');

            $table->timestamp('last_saved_at')->nullable();

            $table->timestamps();

            $table->softDeletes();

            $table->index(['student_id', 'status']);
            $table->index(['school_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
