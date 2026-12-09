
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('report_versions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('report_id')
                ->constrained('reports')
                ->cascadeOnDelete();

            $table->unsignedInteger('version_number');

            $table->string('version_name', 150)->nullable();

            $table->string('version_type', 50);

            $table->json('snapshot_data');

            $table->text('change_notes')->nullable();

            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamp('created_at')->useCurrent();

            $table->unique([
                'report_id',
                'version_number'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_versions');
    }
};
