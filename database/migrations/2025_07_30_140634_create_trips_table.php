<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('trips', function (Blueprint $table) {
              $table->id(); // PK Id

            // Foreign Keys
            // مفتاح خارجي لـ driver_id - يمكنك الإبقاء على cascade إذا كان حذف السائق يعني حذف الرحلات
            $table->foreignId('driver_id')->constrained('drivers')->onDelete('cascade');
            // مفتاح خارجي لـ vehicle_id - يمكنك الإبقاء على cascade إذا كان حذف المركبة يعني حذف الرحلات
            $table->foreignId('vehicle_id')->constrained('vehicles')->onDelete('cascade');

            // مفتاح خارجي لـ employee_id (الموظف الذي أنشأ الرحلة)
            // الآن employee_id يمكن أن يكون NULL عند حذف الموظف
            $table->foreignId('employee_id')->nullable()->constrained('employees')->onDelete('set null');

            // مفتاح خارجي لـ updated_by_employee_id (الموظف الذي قام بالتحديث الأخير)
            // هذا كان بالفعل nullable() و onDelete('set null') وهو صحيح
            $table->foreignId('updated_by_employee_id')->nullable()->constrained('employees')->onDelete('set null');

            // Trip Details
            $table->string('departure_city');
            $table->string('destination_city');
            $table->text('stops')->nullable();
            $table->decimal('price', 8, 2);
            $table->decimal('discounted_price', 8, 2)->nullable();
            $table->dateTime('departure_time');
            $table->enum('status', ['not_started', 'active', 'completed', 'cancelled', 'delayed'])->default('not_started'); // Add other states as needed
            $table->dateTime('status_updated_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trips');
    }
};
