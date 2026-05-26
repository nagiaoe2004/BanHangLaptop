<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->string('approval_status', 20)->nullable()->after('payment_method');
        });

        // Đơn web cũ (trước khi có duyệt): coi như đã xử lý, tồn kho đã trừ đúng
        DB::table('invoices')
            ->where('invoice_code', 'like', 'WEB-%')
            ->whereNull('approval_status')
            ->update(['approval_status' => 'approved']);
    }

    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropColumn('approval_status');
        });
    }
};
