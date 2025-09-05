<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReferralCodesTable extends Migration
{
    public function up()
    {
        Schema::create('referral_codes', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();

            // صاحب الكود (User أو Admin)
            $table->morphs('generated_by'); // generated_by_type, generated_by_id

            // قيمة المكافأة
            $table->decimal('reward_amount', 8, 2)
                  ->default(config('referral.bonus_amount', 10));

            // عدد مرات الاستخدام
            $table->integer('max_uses')->nullable();
            $table->integer('uses_count')->default(0);

            // حالة الكود (مفعل / متوقف)
            $table->boolean('is_active')->default(true);

            // تاريخ انتهاء الصلاحية (اختياري)
            $table->timestamp('expires_at')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('referral_codes');
    }
}
