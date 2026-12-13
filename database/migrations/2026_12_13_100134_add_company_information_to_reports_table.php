
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->string('company_name', 200)->nullable()->after('report_title');
            $table->text('company_address')->nullable()->after('company_name');
            $table->string('school_year', 20)->default('2027')->after('company_address');
        });
    }

    public function down(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->dropColumn([
                'company_name',
                'company_address',
                'school_year',
            ]);
        });
    }
};
