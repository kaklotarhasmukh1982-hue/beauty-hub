<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\SubCategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\ProductController as PublicProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\OrderController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and assigned to the "web" middleware group.
|
*/

// Public Home Page (show products)
Route::get('/', [PublicProductController::class, 'index'])->name('home');

// Authenticated User Dashboard
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';


// ---------------------------
// Admin Routes
// ---------------------------

// Admin Login (Guest only)
Route::middleware('guest:admin')->group(function() {
    Route::get('/admin/login', [AdminController::class,'AdminLogin'])->name('admin.login');
    Route::post('/admin/login_submit', [AdminController::class,'LoginSubmit'])->name('admin.login_submit');

    // Admin Forget Password
    Route::get('/admin/forgetpassword', [AdminController::class, 'AdminForgetPassword'])->name('admin.forgetpassword');
    Route::post('/admin/forgetpassword', [AdminController::class,'AdminForgetPasswordSubmit'])->name('admin.forget_password_submit');

    // Admin Reset Password
    Route::get('/admin/resetpassword/{token}', [AdminController::class,'AdminResetPassword'])->name('admin.reset_password');
    Route::post('/admin/resetpassword/{token}', [AdminController::class,'AdminResetPasswordSubmit'])->name('admin.reset_password_submit');
});

// Admin Dashboard & Protected Routes (Auth middleware)
Route::prefix('admin')->name('admin.')->middleware(['auth:admin'])->group(function() {
    Route::get('/dashboard', [AdminController::class,'AdminDashboard'])->name('dashboard');

    // Admin Logout
    Route::post('/logout', [AdminController::class,'logout'])->name('logout');

    //user management
    Route::get('/users', [AdminController::class,'Users'])->name('users');
    Route::get('/users/block/{id}', [AdminController::class,'BlockUser'])->name('users.block');
    Route::get('/users/delete/{id}', [AdminController::class,'DeleteUser'])->name('users.delete');
    Route::get('/users/orders/{id}', [AdminController::class,'UserOrders'])->name('users.orders');

    // Category Management
    Route::get('/categories', [AdminController::class,'Categories'])->name('categories');
    Route::get('/categories/create', [AdminController::class,'CreateCategory'])->name('categories.create');
    Route::post('/categories/store', [AdminController::class,'StoreCategory'])->name('categories.store');

    Route::get('/categories/edit/{id}', [AdminController::class,'EditCategory'])->name('categories.edit');
    Route::post('/categories/update/{id}', [AdminController::class,'UpdateCategory'])->name('categories.update');

    Route::get('/categories/delete/{id}', [AdminController::class,'DeleteCategory'])->name('categories.delete');

    // Brand Management
    Route::get('/brands', [AdminController::class,'Brands'])->name('brands');
    Route::get('/brands/create', [AdminController::class,'CreateBrand'])->name('brands.create');
    Route::post('/brands/store', [AdminController::class,'StoreBrand'])->name('brands.store');

    Route::get('/brands/edit/{id}', [AdminController::class,'EditBrand'])->name('brands.edit');
    Route::post('/brands/update/{id}', [AdminController::class,'UpdateBrand'])->name('brands.update');

    Route::get('/brands/delete/{id}', [AdminController::class,'DeleteBrand'])->name('brands.delete');

    
    // SubCategory Management
    Route::get('/subcategories', [SubCategoryController::class,'index'])->name('subcategories.index');
    Route::get('/subcategories/create', [SubCategoryController::class,'create'])->name('subcategories.create');
    Route::post('/subcategories/store', [SubCategoryController::class,'store'])->name('subcategories.store');

    Route::get('/subcategories/edit/{id}', [SubCategoryController::class,'edit'])->name('subcategories.edit');
    Route::post('/subcategories/update/{id}', [SubCategoryController::class,'update'])->name('subcategories.update');

    Route::get('/subcategories/delete/{id}', [SubCategoryController::class,'destroy'])->name('subcategories.delete');



    Route::resource('products', ProductController::class);
    Route::post('admin/products/status/{id}', [ProductController::class, 'toggleStatus'])->name('admin.products.status');



    Route::resource('coupons', CouponController::class);

    // Orders Management
    Route::get('/orders', [App\Http\Controllers\Admin\OrderController::class, 'index'])
        ->name('orders.index');

    Route::post('/orders/status/{id}', [App\Http\Controllers\Admin\OrderController::class, 'updateStatus'])
        ->name('orders.status');

});

// Public product pages and cart
Route::get('/products', [PublicProductController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [PublicProductController::class, 'show'])->name('products.show');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/apply-coupon', [CartController::class, 'applyCoupon'])->name('cart.apply_coupon');
Route::post('/cart/remove-coupon', [CartController::class, 'removeCoupon'])->name('cart.remove_coupon');
Route::post('/products/{product}/review', [ReviewController::class,'store'])
    ->middleware('auth')
    ->name('products.review');

Route::middleware('auth')->group(function(){
    Route::post('/place-order', [OrderController::class,'placeOrder'])->name('order.place');
});


Route::middleware('auth')->group(function () {
    Route::get('/my-orders', [OrderController::class, 'myOrders'])
        ->name('orders.my');
});

Route::middleware('auth')->group(function () {
    Route::post('/order/cancel/{id}', [OrderController::class, 'cancelOrder'])
        ->name('order.cancel');
});

// Bill Routes
Route::middleware('auth')->group(function () {
    Route::get('/bills', [OrderController::class, 'myBills'])->name('bill.index');
    Route::get('/bill/{id}', [OrderController::class, 'viewBill'])->name('bill.view');
    Route::get('/bill/{id}/download-pdf', [OrderController::class, 'downloadBillPDF'])->name('bill.download-pdf');
});
