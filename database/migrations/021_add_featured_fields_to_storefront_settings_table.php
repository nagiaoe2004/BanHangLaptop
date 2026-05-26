<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('storefront_settings', function (Blueprint $table) {
            $table->string('featured_section_title')->nullable()->after('hero_side_image_path');
            $table->foreignId('featured_category_id')->nullable()->after('featured_section_title')->constrained('categories')->nullOnDelete();
            $table->json('price_tabs')->nullable()->after('featured_category_id');
        });
    }

    public function down(): void
    {
        Schema::table('storefront_settings', function (Blueprint $table) {
            $table->dropConstrainedForeignId('featured_category_id');
            $table->dropColumn(['featured_section_title', 'price_tabs']);
        });
    }
};
