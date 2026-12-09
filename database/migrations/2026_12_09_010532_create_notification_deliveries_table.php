
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notification_deliveries', function (Blueprint $table) {
            $table->id();

            $table->foreignUuid('notification_id')
                ->constrained('notifications')
                ->cascadeOnDelete();

            $table->string('channel', 20);

            $table->string('delivery_status', 20)
                ->default('pending');

            $table->timestamp('sent_at')->nullable();

            $table->text('error_message')->nullable();

            $table->timestamps();

            $table->index(['channel', 'delivery_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notification_deliveries');
    }
};
