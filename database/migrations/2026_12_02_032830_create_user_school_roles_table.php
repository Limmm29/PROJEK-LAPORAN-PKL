
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_school_roles', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('school_id')
                ->nullable()
                ->constrained('schools')
                ->cascadeOnDelete();

            $table->string('role_key', 50);

            $table->timestamps();

            $table->unique([
                'user_id',
                'school_id',
                'role_key'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_school_roles');
    }
};
