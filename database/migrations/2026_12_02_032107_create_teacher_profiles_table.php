
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teacher_profiles', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->unique()
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('school_id')
                ->constrained('schools')
                ->restrictOnDelete();

            $table->string('nip', 30)->nullable();

            $table->string('full_name', 150);

            $table->enum('gender', [
                'male',
                'female'
            ]);

            $table->string('phone', 20)->nullable();

            $table->text('address')->nullable();

            $table->string('position', 100)->nullable();

            $table->string('department', 100)->nullable();

            $table->timestamps();

            $table->index('school_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teacher_profiles');
    }
};
