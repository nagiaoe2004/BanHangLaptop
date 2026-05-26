<?php

use App\Models\PaymentMethod;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_methods', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255);
            $table->string('code', 60)->unique();
            $table->string('type', 32)->default(PaymentMethod::TYPE_COD);
            $table->string('description', 1000)->nullable();
            $table->string('qr_image_path', 500)->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        DB::table('payment_methods')->insert([
            'name' => 'Thanh toán khi nhận hàng (COD)',
            'code' => 'cod',
            'type' => PaymentMethod::TYPE_COD,
            'description' => 'Thanh toán tiền mặt khi nhận hàng.',
            'is_active' => true,
            'sort_order' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_methods');
    }
};
