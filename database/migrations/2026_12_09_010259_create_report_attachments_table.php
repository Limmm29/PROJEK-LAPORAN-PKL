
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('report_attachments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('report_id')
                ->constrained('reports')
                ->cascadeOnDelete();

            $table->foreignId('report_section_id')
                ->nullable()
                ->constrained('report_sections')
                ->nullOnDelete();

            $table->foreignId('uploaded_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('file_name', 255);

            $table->string('file_path', 255);

            $table->string('file_type', 50);

            $table->string('mime_type', 100);

            $table->unsignedBigInteger('file_size');

            $table->text('description')->nullable();

            $table->boolean('is_included_in_pdf')->default(false);

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index(['report_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_attachments');
    }
};
