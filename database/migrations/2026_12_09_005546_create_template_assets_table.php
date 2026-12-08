
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('template_assets', function (Blueprint $table) {
            $table->id();

            $table->foreignId('template_version_id')
                ->constrained('template_versions')
                ->cascadeOnDelete();

            $table->string('asset_name', 150);

            $table->string('asset_type', 50);

            $table->string('file_name', 255);

            $table->string('file_path', 255);

            $table->string('mime_type', 100);

            $table->unsignedBigInteger('file_size');

            $table->string('alt_text', 255)->nullable();

            $table->json('metadata')->nullable();

            $table->foreignId('uploaded_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamps();

            $table->index('asset_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('template_assets');
    }
};
