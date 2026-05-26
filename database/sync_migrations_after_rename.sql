-- Chạy MỘT LẦN trong MySQL/MariaDB nếu project đã migrate trước khi đổi tên file.
-- (Bảng migrations lưu tên cũ; sau đổi tên file Laravel cần tên mới khớp.)

UPDATE migrations SET migration = '001_create_users_table' WHERE migration = '0001_01_01_000000_create_users_table';
UPDATE migrations SET migration = '002_create_cache_table' WHERE migration = '0001_01_01_000001_create_cache_table';
UPDATE migrations SET migration = '003_create_jobs_table' WHERE migration = '0001_01_01_000002_create_jobs_table';
UPDATE migrations SET migration = '004_create_roles_table' WHERE migration = '2026_04_17_184639_create_roles_table';
UPDATE migrations SET migration = '005_create_user_profiles_table' WHERE migration = '2026_04_17_184639_create_user_profiles_table';
UPDATE migrations SET migration = '006_create_categories_table' WHERE migration = '2026_04_17_184640_create_categories_table';
UPDATE migrations SET migration = '007_create_employees_table' WHERE migration = '2026_04_17_184640_create_employees_table';
UPDATE migrations SET migration = '008_create_suppliers_table' WHERE migration = '2026_04_17_184640_create_suppliers_table';
UPDATE migrations SET migration = '009_create_posts_table' WHERE migration = '2026_04_17_184641_create_posts_table';
UPDATE migrations SET migration = '010_create_product_images_table' WHERE migration = '2026_04_17_184641_create_product_images_table';
UPDATE migrations SET migration = '011_create_products_table' WHERE migration = '2026_04_17_184641_create_products_table';
UPDATE migrations SET migration = '012_create_invoice_items_table' WHERE migration = '2026_04_17_184642_create_invoice_items_table';
UPDATE migrations SET migration = '013_create_invoices_table' WHERE migration = '2026_04_17_184642_create_invoices_table';
UPDATE migrations SET migration = '014_create_warranties_table' WHERE migration = '2026_04_17_184642_create_warranties_table';
UPDATE migrations SET migration = '015_create_revenue_stats_table' WHERE migration = '2026_04_17_184643_create_revenue_stats_table';
UPDATE migrations SET migration = '016_create_storefront_settings_table' WHERE migration = '2026_04_18_100000_create_storefront_settings_table';
UPDATE migrations SET migration = '017_create_hero_slides_table' WHERE migration = '2026_04_18_100001_create_hero_slides_table';
UPDATE migrations SET migration = '018_add_slug_to_posts_table' WHERE migration = '2026_04_18_120000_add_slug_to_posts_table';
