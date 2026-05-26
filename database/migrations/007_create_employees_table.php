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
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('address')->nullable();
            $table->string('phone', 20)->nullable();
            $table->enum('position', [
                'quan-ly-cua-hang',
                'ky-thuat-vien',
                'ban-hang',
                'ke-toan',
                'giam-doc',
                'pho-giam-doc',
            ]);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
