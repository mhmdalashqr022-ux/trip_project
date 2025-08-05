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
        Schema::create('tickets', function (Blueprint $table) {
              $table->id(); // مفتاح أساسي تلقائي (PK Id)

            // مفتاح خارجي (FK) يشير إلى جدول 'bookings'
            // عند حذف حجز، يتم حذف التذاكر المرتبطة به تلقائياً.
            $table->foreignId('booking_id')->constrained('bookings')->onDelete('cascade');

            // تفاصيل التذكرة
            $table->boolean('is_modified')->default(false); // عمود منطقي يشير إذا ما تم تعديل التذكرة، القيمة الافتراضية هي 'لا' (false)
            $table->dateTime('issued_at'); // تاريخ ووقت إصدار التذكرة

            $table->timestamps(); // ينشئ عمودي 'created_at' و 'updated_at' تلقائياً
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
