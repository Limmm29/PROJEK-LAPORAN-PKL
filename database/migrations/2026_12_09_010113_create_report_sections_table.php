
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('report_sections', function (Blueprint $table) {
            $table->id();

            $table->foreignId('report_id')
                ->constrained('reports')
                ->cascadeOnDelete();

            $table->foreignId('template_section_id')
                ->nullable()
                ->constrained('template_sections')
                ->nullOnDelete();

            $table->foreignId('parent_id')
                ->nullable()
                ->constrained('report_sections')
                ->cascadeOnDelete();

            $table->string('section_code', 50);

            $table->string('section_title', 150);

            $table->string('section_type', 50);

            $table->longText('content')->nullable();

            $table->integer('sequence_number')->default(0);

            $table->boolean('is_required')->default(true);

            $table->boolean('is_editable')->default(true);

            $table->boolean('is_custom')->default(false);

            $table->boolean('is_completed')->default(false);

            $table->timestamp('last_saved_at')->nullable();

            $table->timestamps();

            $table->index(['report_id', 'sequence_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_sections');
    }
};
