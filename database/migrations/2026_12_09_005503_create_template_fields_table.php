
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('template_fields', function (Blueprint $table) {
            $table->id();

            $table->foreignId('template_version_id')
                ->constrained('template_versions')
                ->cascadeOnDelete();

            $table->string('field_key', 100);

            $table->string('field_label', 150);

            $table->enum('field_type', [
                'text',
                'textarea',
                'number',
                'date',
                'select',
                'radio',
                'checkbox',
                'file',
                'email'
            ]);

            $table->string('placeholder', 255)->nullable();

            $table->text('help_text')->nullable();

            $table->text('default_value')->nullable();

            $table->json('options')->nullable();

            $table->json('validation_rules')->nullable();

            $table->boolean('is_required')->default(false);

            $table->boolean('is_active')->default(true);

            $table->integer('sequence_number')->default(0);

            $table->timestamps();

            $table->unique([
                'template_version_id',
                'field_key'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('template_fields');
    }
};
