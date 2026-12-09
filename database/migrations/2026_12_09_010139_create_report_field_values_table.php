
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('report_field_values', function (Blueprint $table) {
            $table->id();

            $table->foreignId('report_id')
                ->constrained('reports')
                ->cascadeOnDelete();

            $table->foreignId('template_field_id')
                ->constrained('template_fields')
                ->restrictOnDelete();

            $table->longText('field_value')->nullable();

            $table->timestamps();

            $table->unique([
                'report_id',
                'template_field_id'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_field_values');
    }
};
