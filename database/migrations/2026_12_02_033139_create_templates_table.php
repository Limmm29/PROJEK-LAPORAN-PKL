
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('templates', function (Blueprint $table) {
            $table->id();

            $table->string('template_code', 50)->unique();

            $table->string('template_name', 150);

            $table->text('description')->nullable();

            $table->string('category', 100);

            $table->foreignId('school_id')
                ->nullable()
                ->constrained('schools')
                ->restrictOnDelete();

            $table->string('thumbnail', 255)->nullable();

            $table->boolean('is_public')->default(false);

            $table->enum('status', [
                'draft',
                'published',
                'archived'
            ])->default('draft');

            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('updated_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index(['school_id', 'status']);
            $table->index(['is_public', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('templates');
    }
};
