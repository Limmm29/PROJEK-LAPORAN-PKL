
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schools', function (Blueprint $table) {
            $table->id();

            $table->string('school_code', 30)->unique();
            $table->string('school_name', 150);

            $table->string('npsn', 20)
                ->nullable()
                ->unique();

            $table->string('school_level', 30);

            $table->text('address')->nullable();

            $table->string('phone', 20)->nullable();
            $table->string('email', 150)->nullable();
            $table->string('website', 255)->nullable();

            $table->string('logo', 255)->nullable();

            $table->string('principal_name', 150)->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schools');
    }
};
