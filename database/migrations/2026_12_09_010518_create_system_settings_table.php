
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('system_settings', function (Blueprint $table) {
            $table->id();

            $table->string('setting_key', 100);

            $table->longText('setting_value')->nullable();

            $table->string('setting_type', 50);

            $table->string('setting_group', 100);

            $table->text('description')->nullable();

            $table->boolean('is_public')->default(false);

            $table->foreignId('updated_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('school_id')
                ->nullable()
                ->constrained('schools')
                ->restrictOnDelete();

            $table->timestamps();

            $table->index(['school_id', 'setting_group']);
            $table->index('setting_key');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('system_settings');
    }
};
