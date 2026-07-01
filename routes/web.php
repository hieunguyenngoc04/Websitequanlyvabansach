<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Routes cho khách hàng (Tiếng Việt)
Route::get('tat-ca-sach', [App\Http\Controllers\BookController::class, 'index'])->name('books.index');
Route::get('chi-tiet-sach/{slug}', [App\Http\Controllers\BookController::class, 'show'])->name('books.show');
Route::get('danh-muc/{slug}', [App\Http\Controllers\BookController::class, 'category'])->name('books.category');
Route::get('tac-gia/{slug}', [App\Http\Controllers\BookController::class, 'author'])->name('books.author');

Route::get('tin-tuc', [App\Http\Controllers\NewsController::class, 'index'])->name('news.index');
Route::get('tin-tuc/{slug}', [App\Http\Controllers\NewsController::class, 'show'])->name('news.show');

Route::get('ma-giam-gia', [App\Http\Controllers\PromotionController::class, 'index'])->name('promotions.index');

Route::get('gio-hang', [App\Http\Controllers\CartController::class, 'index'])->name('cart.index');
Route::post('gio-hang/them', [App\Http\Controllers\CartController::class, 'add'])->name('cart.add');
Route::post('gio-hang/cap-nhat', [App\Http\Controllers\CartController::class, 'update'])->name('cart.update');
Route::delete('gio-hang/xoa/{id}', [App\Http\Controllers\CartController::class, 'remove'])->name('cart.remove');
Route::post('gio-hang/ap-ma', [App\Http\Controllers\CartController::class, 'applyCoupon'])->name('cart.coupon.apply');
Route::post('gio-hang/xoa-ma', [App\Http\Controllers\CartController::class, 'removeCoupon'])->name('cart.coupon.remove');

Route::get('thanh-toan/vnpay-return', [App\Http\Controllers\CheckoutController::class, 'vnpayReturn'])->name('vnpay.return');

Route::get('tra-cuu-don-hang', [App\Http\Controllers\OrderController::class, 'trackingForm'])->name('orders.tracking');
Route::post('tra-cuu-don-hang', [App\Http\Controllers\OrderController::class, 'track'])->name('orders.track');

Route::get('gioi-thieu', [App\Http\Controllers\PageController::class, 'about'])->name('pages.about');
Route::get('he-thong-cua-hang', [App\Http\Controllers\PageController::class, 'stores'])->name('pages.stores');
Route::get('lien-he', [App\Http\Controllers\ContactController::class, 'index'])->name('contact.index');
Route::post('lien-he', [App\Http\Controllers\ContactController::class, 'store'])->name('contact.store');

Route::middleware(['auth'])->group(function () {
    Route::get('tai-khoan', [App\Http\Controllers\ProfileController::class, 'dashboard'])->name('profile.dashboard');
    Route::get('lich-su-don-hang', [App\Http\Controllers\OrderController::class, 'index'])->name('orders.index');
    Route::get('chi-tiet-don-hang/{order_code}', [App\Http\Controllers\OrderController::class, 'show'])->name('orders.show');
    Route::post('don-hang/huy/{order_code}', [App\Http\Controllers\OrderController::class, 'cancel'])->name('orders.cancel');
    
    Route::get('thong-tin-ca-nhan', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('thong-tin-ca-nhan', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::put('doi-mat-khau', [App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('profile.password.update');

    Route::get('yeu-thich', [App\Http\Controllers\WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('yeu-thich/toggle', [App\Http\Controllers\WishlistController::class, 'toggle'])->name('wishlist.toggle');

    Route::post('danh-gia', [App\Http\Controllers\ReviewController::class, 'store'])->name('reviews.store');

    Route::get('thanh-toan', [App\Http\Controllers\CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('thanh-toan', [App\Http\Controllers\CheckoutController::class, 'process'])->name('checkout.process');
    Route::get('thanh-toan/thanh-cong/{order_code}', [App\Http\Controllers\CheckoutController::class, 'success'])->name('checkout.success');
});

Route::get('dang-nhap', [App\Http\Controllers\CustomerAuthController::class, 'showLoginForm'])->name('login');
Route::post('dang-nhap', [App\Http\Controllers\CustomerAuthController::class, 'login'])->name('login.submit');
Route::get('dang-ky', [App\Http\Controllers\CustomerAuthController::class, 'showRegisterForm'])->name('register');
Route::post('dang-ky', [App\Http\Controllers\CustomerAuthController::class, 'register'])->name('register.submit');
Route::post('dang-xuat', [App\Http\Controllers\CustomerAuthController::class, 'logout'])->name('logout');

Route::get('api/faqs', [App\Http\Controllers\Admin\FaqController::class, 'apiIndex'])->name('api.faqs');

Route::get('admin/login', [App\Http\Controllers\Admin\AuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('admin/login', [App\Http\Controllers\Admin\AuthController::class, 'login'])->name('admin.login.submit');
Route::post('admin/logout', [App\Http\Controllers\Admin\AuthController::class, 'logout'])->name('admin.logout');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    
    // Profile
    Route::get('/profile', [App\Http\Controllers\Admin\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [App\Http\Controllers\Admin\ProfileController::class, 'update'])->name('profile.update');
    
    // Export routes
    Route::get('books/export', [App\Http\Controllers\Admin\BookController::class, 'export'])->name('books.export');
    Route::get('orders/export', [App\Http\Controllers\Admin\OrderController::class, 'export'])->name('orders.export');

    // Trash management
    Route::post('books/{id}/restore', [App\Http\Controllers\Admin\BookController::class, 'restore'])->name('books.restore');
    Route::delete('books/{id}/force-delete', [App\Http\Controllers\Admin\BookController::class, 'forceDelete'])->name('books.force-delete');
    Route::post('orders/{id}/restore', [App\Http\Controllers\Admin\OrderController::class, 'restore'])->name('orders.restore');
    Route::delete('orders/{id}/force-delete', [App\Http\Controllers\Admin\OrderController::class, 'forceDelete'])->name('orders.force-delete');
    
    Route::post('categories/{id}/restore', [App\Http\Controllers\Admin\CategoryController::class, 'restore'])->name('categories.restore');
    Route::delete('categories/{id}/force-delete', [App\Http\Controllers\Admin\CategoryController::class, 'forceDelete'])->name('categories.force-delete');
    
    Route::post('authors/{id}/restore', [App\Http\Controllers\Admin\AuthorController::class, 'restore'])->name('authors.restore');
    Route::delete('authors/{id}/force-delete', [App\Http\Controllers\Admin\AuthorController::class, 'forceDelete'])->name('authors.force-delete');
    
    Route::post('publishers/{id}/restore', [App\Http\Controllers\Admin\PublisherController::class, 'restore'])->name('publishers.restore');
    Route::delete('publishers/{id}/force-delete', [App\Http\Controllers\Admin\PublisherController::class, 'forceDelete'])->name('publishers.force-delete');

    // Bulk actions
    Route::post('books/bulk-action', [App\Http\Controllers\Admin\BookController::class, 'bulkAction'])->name('books.bulk_action');
    Route::post('categories/bulk-action', [App\Http\Controllers\Admin\CategoryController::class, 'bulkAction'])->name('categories.bulk_action');
    Route::post('authors/bulk-action', [App\Http\Controllers\Admin\AuthorController::class, 'bulkAction'])->name('authors.bulk_action');
    Route::post('publishers/bulk-action', [App\Http\Controllers\Admin\PublisherController::class, 'bulkAction'])->name('publishers.bulk_action');
    Route::post('orders/bulk-action', [App\Http\Controllers\Admin\OrderController::class, 'bulkAction'])->name('orders.bulk_action');

    Route::resource('books', App\Http\Controllers\Admin\BookController::class);
    Route::resource('categories', App\Http\Controllers\Admin\CategoryController::class);
    Route::resource('orders', App\Http\Controllers\Admin\OrderController::class);
    Route::resource('authors', App\Http\Controllers\Admin\AuthorController::class);
    Route::resource('publishers', App\Http\Controllers\Admin\PublisherController::class);
    Route::resource('promotions', App\Http\Controllers\Admin\PromotionController::class);
    
    // Settings
    Route::get('settings', [App\Http\Controllers\Admin\SettingController::class, 'index'])->name('settings.index');
    Route::post('settings', [App\Http\Controllers\Admin\SettingController::class, 'update'])->name('settings.update');
    
    // Reviews
    Route::get('reviews', [App\Http\Controllers\Admin\ReviewController::class, 'index'])->name('reviews.index');
    Route::post('reviews/{review}/toggle', [App\Http\Controllers\Admin\ReviewController::class, 'toggleApproval'])->name('reviews.toggle');
    Route::post('reviews/{review}/reply', [App\Http\Controllers\Admin\ReviewController::class, 'reply'])->name('reviews.reply');
    Route::delete('reviews/{review}', [App\Http\Controllers\Admin\ReviewController::class, 'destroy'])->name('reviews.destroy');

    // Users
    Route::resource('users', App\Http\Controllers\Admin\UserController::class)->only(['index', 'destroy']);

    // FAQs
    Route::resource('faqs', App\Http\Controllers\Admin\FaqController::class);
    });


