
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('template_sections', function (Blueprint $table) {
            $table->id();

            $table->foreignId('template_version_id')
                ->constrained('template_versions')
                ->cascadeOnDelete();

            $table->foreignId('parent_id')
                ->nullable()
                ->constrained('template_sections')
                ->cascadeOnDelete();

            $table->string('section_code', 50);

            $table->string('section_title', 150);

            $table->enum('section_type', [
                'cover',
                'approval',
                'preface',
                'toc',
                'chapter',
                'subchapter',
                'content',
                'bibliography',
                'appendix'
            ]);

            $table->text('description')->nullable();

            $table->longText('default_content')->nullable();

            $table->integer('sequence_number');

            $table->boolean('is_required')->default(true);

            $table->boolean('is_editable')->default(true);

            $table->boolean('page_break_before')->default(false);

            $table->json('settings')->nullable();

            $table->timestamps();

            $table->index([
                'template_version_id',
                'sequence_number'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('template_sections');
    }
};
