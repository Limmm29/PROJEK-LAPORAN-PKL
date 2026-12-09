
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('report_exports', function (Blueprint $table) {
            $table->id();

            $table->foreignId('report_id')
                ->constrained('reports')
                ->cascadeOnDelete();

            $table->foreignId('report_version_id')
                ->constrained('report_versions')
                ->restrictOnDelete();

            $table->foreignId('exported_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('file_name', 255);

            $table->string('file_path', 255);

            $table->unsignedBigInteger('file_size');

            $table->unsignedInteger('page_count')->nullable();

            $table->string('paper_size', 20)->default('A4');

            $table->enum('export_status', [
                'processing',
                'completed',
                'failed'
            ])->default('processing');

            $table->text('error_message')->nullable();

            $table->timestamps();

            $table->index(['report_id', 'export_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_exports');
    }
};
