
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', [
                'student',
                'teacher',
                'admin'
            ])->nullable()->after('password');

            $table->boolean('is_active')
                ->default(true)
                ->after('role');

            $table->string('name', 100)->change();

            $table->string('email', 150)->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role',
                'is_active'
            ]);
        });
    }
};
