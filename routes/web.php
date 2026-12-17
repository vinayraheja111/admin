<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\BranchController;
use App\Http\Controllers\Admin\OwnerController;
use App\Http\Controllers\Admin\StateController;
use App\Http\Controllers\Admin\CityController;
use App\Http\Controllers\Admin\DeliveryPartnerController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Owner\DashboardController as OwnerDashboardController;
use App\Http\Controllers\Owner\BranchController as OwnerBranchController;
use App\Http\Controllers\Owner\CategoryController;
use App\Http\Controllers\Owner\MenuItemController;
use App\Http\Controllers\Owner\ProfileController;
use App\Http\Controllers\Owner\OrderController;
use App\Http\Controllers\Owner\PaymentController;
use App\Http\Controllers\Owner\ReportController;
use App\Http\Controllers\Owner\BannerController;
use App\Http\Controllers\Customer\AuthController as CustomerAuthController;
use App\Http\Controllers\Customer\DashboardController;
use App\Http\Controllers\Customer\HomeController;
use App\Http\Controllers\Delivery\DashboardController as DeliveryDashboardController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\MenuController;
use App\Http\Controllers\Customer\CheckoutController;
use App\Http\Controllers\Customer\OrderController as CustomerOrderController;



Route::middleware('guest')->group(function () {
    Route::get('/', [LoginController::class, 'index'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
});

Route::middleware('auth')->group(function () {
        Route::get('/admin/dashboard', function () {
            return view('admin.dashboard');
        })->name('admin.dashboard');

    Route::prefix('admin')->name('admin.')->middleware('can:access-admin')->group(function () {
        Route::resource('branches', BranchController::class);
        Route::resource('owners', OwnerController::class);
        Route::resource('states', StateController::class);
        Route::resource('cities', CityController::class);
        Route::get('states/{state}/cities', [CityController::class, 'getByState'])->name('states.cities');
        Route::resource('delivery-partners', DeliveryPartnerController::class)->except(['show']);
        Route::resource('orders', AdminOrderController::class)->only(['index', 'show']);
        Route::resource('payments', AdminPaymentController::class)->only(['index', 'show']);
        Route::resource('customers', AdminCustomerController::class)->only(['index', 'show']);
        Route::get('reports', [AdminReportController::class, 'index'])->name('reports.index');
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/settings/{group?}', [SettingController::class, 'index'])->name('settings.index');
        Route::put('/settings/{group}', [SettingController::class, 'update'])->name('settings.update');
    });

    Route::prefix('owner')->name('owner.')->middleware(['auth', 'can:access-owner'])->group(function () {
        Route::get('/dashboard', [OwnerDashboardController::class, 'index'])->name('dashboard');
        Route::get('/branches', [OwnerBranchController::class, 'index'])->name('branches.index');
        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::resource('menu-items', MenuItemController::class)->except(['show']);
        Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::post('/orders/{order}/accept', [OrderController::class, 'accept'])->name('orders.accept');
        Route::post('/orders/{order}/reject', [OrderController::class, 'reject'])->name('orders.reject');
        Route::put('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
        Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
        Route::get('/payments/{payment}', [PaymentController::class, 'show'])->name('payments.show');
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::resource('banners', BannerController::class)->except(['show']);
    });

    Route::prefix('delivery')->name('delivery.')->middleware('auth')->group(function () {
        Route::get('/dashboard', [DeliveryDashboardController::class,'index'])->name('dashboard');
        Route::patch('/availability', [DeliveryDashboardController::class,'toggleAvailability'])->name('availability.toggle');
        Route::get('/assignments', [DeliveryDashboardController::class,'assignments'])->name('assignments');
        Route::post('/assignments/{id}/accept', [DeliveryDashboardController::class,'acceptAssignment'])->name('assignments.accept');
        Route::post('/assignments/{id}/reject', [DeliveryDashboardController::class,'rejectAssignment'])->name('assignments.reject');
        Route::get('/my-deliveries', [DeliveryDashboardController::class,'myDeliveries'])->name('deliveries.index');
        Route::patch('/my-deliveries/{id}/status', [DeliveryDashboardController::class,'updateDeliveryStatus'])->name('deliveries.status');
        Route::get('/history', [DeliveryDashboardController::class, 'history'])->name('history');
        Route::get('/earnings', [DeliveryDashboardController::class, 'earnings'])->name('earnings');
        Route::get('/profile', [DeliveryDashboardController::class, 'profile'])->name('profile');
        Route::put('/profile', [DeliveryDashboardController::class, 'updateProfile'])->name('profile.update');
        Route::post('/update-location', [DeliveryDashboardController::class, 'updateLocation'])->name('location.update');
    });
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});

// Customer Authentication
    Route::prefix('customer')->name('customer.')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/menu', [MenuController::class, 'index'])->name('menu');
    Route::get('/cart', [CartController::class, 'index'])->name('cart');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/update', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

    Route::middleware('guest')->group(function () {
        Route::get('/login', [CustomerAuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [CustomerAuthController::class, 'login'])->name('login.submit');
        Route::get('/register', [CustomerAuthController::class, 'showRegister'])->name('register');
        Route::post('/register', [CustomerAuthController::class, 'register'])->name('register.store');
    });
    // Checkout login ke baad hi accessible hoga
    Route::middleware('auth')->group(function () {
        Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
        Route::post('/checkout/place-order', [CheckoutController::class, 'placeOrder'])->name('checkout.place');
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/orders', [CustomerOrderController::class, 'index'])->name('orders');
        Route::get('/orders/{id}', [CustomerOrderController::class, 'show'])->name('orders.show');

    });
});

