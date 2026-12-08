<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('departments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('school_id')
                ->constrained('schools')
                ->cascadeOnDelete();

            $table->string('department_name', 100);

            $table->string('department_code', 20)->nullable();

            $table->timestamps();

            $table->unique(['school_id', 'department_name']);
            $table->unique(['school_id', 'department_code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('departments');
    }
};
