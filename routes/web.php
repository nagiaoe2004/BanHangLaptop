<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\Admin\WebOrderController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\RevenueController;
use App\Http\Controllers\Admin\StorefrontController;
use App\Http\Controllers\Admin\PaymentMethodController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\WarrantyController;
use App\Http\Controllers\Front\AuthController;
use App\Http\Controllers\Front\CartController;
use App\Http\Controllers\Front\CatalogController;
use App\Http\Controllers\Front\CheckoutController;
use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\Front\NewsController;
use App\Http\Controllers\Front\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('front.home');
Route::get('/gioi-thieu', [HomeController::class, 'about'])->name('front.about');
Route::get('/tim-kiem', [CatalogController::class, 'search'])->name('front.search');
Route::get('/danh-muc/{category:slug}', [CatalogController::class, 'category'])->name('front.category.show');
Route::get('/san-pham/{product:slug}', [CatalogController::class, 'product'])->name('front.product.show');
Route::get('/tin-tuc', [NewsController::class, 'index'])->name('front.news.index');
Route::get('/tin-tuc/{post:slug}', [NewsController::class, 'show'])->name('front.news.show');

Route::get('/gio-hang', [CartController::class, 'index'])->name('front.cart.index');
Route::post('/gio-hang/them', [CartController::class, 'add'])->name('front.cart.add');
Route::post('/gio-hang/cap-nhat', [CartController::class, 'update'])->name('front.cart.update');
Route::post('/gio-hang/xoa/{product}', [CartController::class, 'remove'])->name('front.cart.remove');
Route::post('/mua-ngay', [CartController::class, 'buyNow'])->name('front.cart.buy_now');

Route::get('/thanh-toan', [CheckoutController::class, 'show'])->name('front.checkout.show');
Route::post('/thanh-toan', [CheckoutController::class, 'store'])->name('front.checkout.store');

Route::get('/dang-nhap', [AuthController::class, 'login'])->name('front.login');
Route::post('/dang-nhap', [AuthController::class, 'authenticate'])->name('front.login.submit');
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::get('/dang-ky', [AuthController::class, 'register'])->name('front.register');
Route::post('/dang-ky', [AuthController::class, 'registerStore'])->name('front.register.submit');
Route::post('/dang-xuat', [AuthController::class, 'logout'])->name('front.logout')->middleware('auth:web');

Route::middleware('auth:web')->group(function () {
    Route::get('/tai-khoan', [ProfileController::class, 'index'])->name('front.account.index');
    Route::put('/tai-khoan/thong-tin', [ProfileController::class, 'updateProfile'])->name('front.account.update');
    Route::put('/tai-khoan/doi-mat-khau', [ProfileController::class, 'updatePassword'])->name('front.account.password');
    Route::get('/tai-khoan/don-hang/{invoice}', [ProfileController::class, 'showOrder'])->name('front.account.orders.show');
});

Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout')->middleware('auth:admin');
});

Route::get('/admin', function () {
    return redirect()->route('admin.dashboard');
})->middleware(['auth:admin', 'admin'])->name('admin.home');

Route::prefix('admin')->middleware(['auth:admin', 'admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    Route::middleware(['role:admin'])->group(function () {
        Route::get('/users', [UserManagementController::class, 'index'])->name('admin.users.index');
        Route::get('/users/create', [UserManagementController::class, 'create'])->name('admin.users.create');
        Route::post('/users', [UserManagementController::class, 'store'])->name('admin.users.store');
        Route::get('/users/{user}/edit', [UserManagementController::class, 'edit'])->name('admin.users.edit');
        Route::put('/users/{user}', [UserManagementController::class, 'update'])->name('admin.users.update');
        Route::delete('/users/{user}', [UserManagementController::class, 'destroy'])->name('admin.users.destroy');

        Route::get('/categories', [CategoryController::class, 'index'])->name('admin.categories.index');
        Route::get('/categories/create', [CategoryController::class, 'create'])->name('admin.categories.create');
        Route::post('/categories', [CategoryController::class, 'store'])->name('admin.categories.store');
        Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('admin.categories.edit');
        Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('admin.categories.update');
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('admin.categories.destroy');

        Route::get('/suppliers', [SupplierController::class, 'index'])->name('admin.suppliers.index');
        Route::get('/suppliers/create', [SupplierController::class, 'create'])->name('admin.suppliers.create');
        Route::post('/suppliers', [SupplierController::class, 'store'])->name('admin.suppliers.store');
        Route::get('/suppliers/{supplier}/edit', [SupplierController::class, 'edit'])->name('admin.suppliers.edit');
        Route::put('/suppliers/{supplier}', [SupplierController::class, 'update'])->name('admin.suppliers.update');
        Route::delete('/suppliers/{supplier}', [SupplierController::class, 'destroy'])->name('admin.suppliers.destroy');

        Route::get('/payment-methods', [PaymentMethodController::class, 'index'])->name('admin.payment-methods.index');
        Route::get('/payment-methods/create', [PaymentMethodController::class, 'create'])->name('admin.payment-methods.create');
        Route::post('/payment-methods', [PaymentMethodController::class, 'store'])->name('admin.payment-methods.store');
        Route::get('/payment-methods/{paymentMethod}/edit', [PaymentMethodController::class, 'edit'])->name('admin.payment-methods.edit');
        Route::put('/payment-methods/{paymentMethod}', [PaymentMethodController::class, 'update'])->name('admin.payment-methods.update');
        Route::delete('/payment-methods/{paymentMethod}', [PaymentMethodController::class, 'destroy'])->name('admin.payment-methods.destroy');
    });

    Route::middleware(['role:admin,manager'])->group(function () {
        Route::get('/employees', [EmployeeController::class, 'index'])->name('admin.employees.index');
        Route::get('/employees/create', [EmployeeController::class, 'create'])->name('admin.employees.create');
        Route::post('/employees', [EmployeeController::class, 'store'])->name('admin.employees.store');
        Route::get('/employees/{employee}/edit', [EmployeeController::class, 'edit'])->name('admin.employees.edit');
        Route::put('/employees/{employee}', [EmployeeController::class, 'update'])->name('admin.employees.update');
        Route::delete('/employees/{employee}', [EmployeeController::class, 'destroy'])->name('admin.employees.destroy');
    });

    Route::middleware(['role:admin,manager,staff'])->group(function () {
        Route::get('/products', [ProductController::class, 'index'])->name('admin.products.index');
        Route::get('/products/create', [ProductController::class, 'create'])->name('admin.products.create');
        Route::post('/products', [ProductController::class, 'store'])->name('admin.products.store');
        Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('admin.products.edit');
        Route::put('/products/{product}', [ProductController::class, 'update'])->name('admin.products.update');
        Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('admin.products.destroy');

        Route::get('/posts', [PostController::class, 'index'])->name('admin.posts.index');
        Route::get('/posts/create', [PostController::class, 'create'])->name('admin.posts.create');
        Route::post('/posts', [PostController::class, 'store'])->name('admin.posts.store');
        Route::post('/posts/upload-image', [PostController::class, 'uploadEditorImage'])->name('admin.posts.upload-image');
        Route::get('/posts/{post}/edit', [PostController::class, 'edit'])->name('admin.posts.edit');
        Route::put('/posts/{post}', [PostController::class, 'update'])->name('admin.posts.update');
        Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('admin.posts.destroy');

        Route::get('/storefront', [StorefrontController::class, 'edit'])->name('admin.storefront.edit');
        Route::put('/storefront', [StorefrontController::class, 'updateLayout'])->name('admin.storefront.update');
        Route::post('/storefront/clear-asset', [StorefrontController::class, 'clearAsset'])->name('admin.storefront.clear-asset');
        Route::post('/storefront/slides', [StorefrontController::class, 'storeSlide'])->name('admin.storefront.slides.store');
        Route::put('/storefront/slides/{heroSlide}', [StorefrontController::class, 'updateSlide'])->name('admin.storefront.slides.update');
        Route::delete('/storefront/slides/{heroSlide}', [StorefrontController::class, 'destroySlide'])->name('admin.storefront.slides.destroy');
    });

    Route::middleware(['role:admin,manager,staff,accountant'])->group(function () {
        Route::get('/don-hang', [WebOrderController::class, 'index'])->name('admin.orders.index');
        Route::post('/don-hang/{invoice}/phe-duyet', [WebOrderController::class, 'approve'])->name('admin.orders.approve');
        Route::post('/don-hang/{invoice}/tu-choi', [WebOrderController::class, 'reject'])->name('admin.orders.reject');

        Route::get('/invoices', [InvoiceController::class, 'index'])->name('admin.invoices.index');
        Route::get('/invoices/{invoice}', [InvoiceController::class, 'show'])->name('admin.invoices.show');
    });

    Route::middleware(['role:admin,manager,technician'])->group(function () {
        Route::get('/warranties', [WarrantyController::class, 'index'])->name('admin.warranties.index');
        Route::get('/warranties/create', [WarrantyController::class, 'create'])->name('admin.warranties.create');
        Route::post('/warranties', [WarrantyController::class, 'store'])->name('admin.warranties.store');
        Route::get('/warranties/{warranty}/edit', [WarrantyController::class, 'edit'])->name('admin.warranties.edit');
        Route::put('/warranties/{warranty}', [WarrantyController::class, 'update'])->name('admin.warranties.update');
        Route::delete('/warranties/{warranty}', [WarrantyController::class, 'destroy'])->name('admin.warranties.destroy');
    });

    Route::middleware(['role:admin,accountant'])->group(function () {
        Route::get('/revenues', [RevenueController::class, 'index'])->name('admin.revenues.index');
    });
});
