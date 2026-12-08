
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('template_field_sections', function (Blueprint $table) {
            $table->id();

            $table->foreignId('template_field_id')
                ->constrained('template_fields')
                ->cascadeOnDelete();

            $table->foreignId('template_section_id')
                ->constrained('template_sections')
                ->cascadeOnDelete();

            $table->integer('sequence_number')->default(0);

            $table->json('settings')->nullable();

            $table->timestamps();

            $table->unique([
                'template_field_id',
                'template_section_id'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('template_field_sections');
    }
};
