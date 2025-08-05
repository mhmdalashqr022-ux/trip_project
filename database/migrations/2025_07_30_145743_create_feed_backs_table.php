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
        Schema::create('feed_backs', function (Blueprint $table) {
                $table->id(); // المفتاح الأساسي (Primary Key - ID)

            // المفاتيح الخارجية (Foreign Keys)
            // المفتاح الخارجي 'traveler_id' يشير إلى جدول 'travelers' (المسافرين).
            // عند حذف مسافر، يتم حذف التقييمات/الملاحظات المرتبطة به تلقائياً.
            $table->foreignId('traveler_id')->constrained('travelers')->onDelete('cascade');

            // المفتاح الخارجي 'trip_id' يشير إلى جدول 'trips' (الرحلات).
            // (تم تصحيحه من 'tripe_id' إلى 'trip_id' بناءً على السياق السابق).
            // عند حذف رحلة، يتم حذف التقييمات/الملاحظات المرتبطة بها تلقائياً.
            $table->foreignId('trip_id')->constrained('trips')->onDelete('cascade');

            // تفاصيل التقييم/الملاحظة
            // عمود نصي للملاحظة/التعليق، يمكن أن يكون فارغاً (NULL) إذا تم توفير تقييم فقط.
            $table->text('comment')->nullable();
            // عمود عددي للتقييم (مثل 1-5 نجوم)، يمكن أن يكون فارغاً (NULL) إذا تم توفير تعليق فقط.
            $table->integer('rating')->nullable();
            // يمكنك إضافة قيود على مستوى قاعدة البيانات مثل ->min(1)->max(5) هنا إذا كانت قاعدة بياناتك تدعمها (مثل قيود CHECK في MySQL).

            $table->timestamps(); // ينشئ عمودي 'created_at' و 'updated_at' تلقائياً
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feed_backs');
    }
};
