
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_profiles', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->unique()
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('nis', 30)->unique();
            $table->string('nisn', 30)->unique();

            $table->string('full_name', 150);

            $table->enum('gender', [
                'male',
                'female'
            ]);

            $table->string('birth_place', 100)->nullable();
            $table->date('birth_date')->nullable();

            $table->string('phone', 20)->nullable();
            $table->text('address')->nullable();

            $table->string('class_name', 50);
            $table->string('major', 100);

            $table->foreignId('school_id')
                ->constrained('schools')
                ->restrictOnDelete();

            $table->string('school_year', 20);

            $table->timestamps();

            $table->index('school_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_profiles');
    }
};
