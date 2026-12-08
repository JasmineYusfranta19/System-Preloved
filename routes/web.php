<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController\TesterController;
use App\Http\Controllers\AdminController\AuthController;
use App\Http\Controllers\AdminController\DashboardController as AdminDashboard;
use App\Http\Controllers\AdminController\ShopController as AdminShop;
use App\Http\Controllers\AdminController\UserController as AdminUser;
use App\Http\Controllers\AdminController\ProductController as AdminProduct;
use App\Http\Controllers\AdminController\OrderController as AdminOrder;
use App\Http\Controllers\Buyer\AuthController as BuyerAuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\Buyer\CartController;
use App\Http\Controllers\Buyer\CheckoutController;
use App\Http\Controllers\Buyer\AddressController;
use App\Http\Controllers\Buyer\ProfileController;
use App\Http\Controllers\Buyer\ReviewController;
use App\Http\Controllers\Buyer\WishlistController;
use App\Http\Controllers\Seller\DashboardController as SellerDashboard;
use App\Http\Controllers\Seller\ShopController as SellerShop;
use App\Http\Controllers\Seller\ProductController as SellerProduct;
use App\Http\Controllers\Seller\OrderController as SellerOrder;
use App\Http\Controllers\PaymentCallbackController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/test', [TesterController::class, 'index']);
    Route::get('/send-email', [TesterController::class, 'send']);
});
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/shops/{slug}', [ShopController::class, 'show'])->name('shops.show');

// ── Admin Routes ─────────────────────────────────────────────
Route::post('/midtrans/callback', [PaymentCallbackController::class, 'callback'])->name('midtrans.callback');
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');           // admin.login
        Route::post('/login', [AuthController::class, 'login']);
    });
    Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout'); // admin.logout

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
        Route::get('/shops', [AdminShop::class, 'index'])->name('shops.index');
        Route::get('/shops/{shop}', [AdminShop::class, 'show'])->name('shops.show');
        Route::patch('/shops/{shop}/toggle-status', [AdminShop::class, 'toggleStatus'])->name('shops.toggle-status');

        Route::get('/users', [AdminUser::class, 'index'])->name('users.index');
        Route::patch('/users/{user}/toggle-active', [AdminUser::class, 'toggleActive'])->name('users.toggle-active');

        Route::get('/products', [AdminProduct::class, 'index'])->name('products.index');
        Route::patch('/products/{product}/toggle-status', [AdminProduct::class, 'toggleStatus'])->name('products.toggle-status');

        Route::get('/orders', [AdminOrder::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [AdminOrder::class, 'show'])->name('orders.show');
    });
});

// ── Buyer Auth Routes ─────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/register', [BuyerAuthController::class, 'showRegister'])->name('register'); // register
    Route::post('/register', [BuyerAuthController::class, 'register']);
    Route::get('/login', [BuyerAuthController::class, 'showLogin'])->name('login');           // login
    Route::post('/login', [BuyerAuthController::class, 'login']);
});

Route::post('/logout', [BuyerAuthController::class, 'logout'])->middleware('auth')->name('logout'); // logout

// ── Seller Routes ─────────────────────────────────────────────
Route::middleware(['auth', 'seller'])
    ->prefix('seller')
    ->name('seller.')
    ->group(function () {
        Route::get('/shop/create', [SellerShop::class, 'create'])->name('shop.create');
        Route::post('/shop', [SellerShop::class, 'store'])->name('shop.store');

        Route::middleware('seller.has_shop')->group(function () {
            Route::get('/dashboard', [SellerDashboard::class, 'index'])->name('dashboard');
            Route::get('/shop/edit', [SellerShop::class, 'edit'])->name('shop.edit');
            Route::put('/shop', [SellerShop::class, 'update'])->name('shop.update');
            Route::resource('products', SellerProduct::class);
            Route::get('/orders', [SellerOrder::class, 'index'])->name('orders.index');
            Route::get('/orders/{order}', [SellerOrder::class, 'show'])->name('orders.show');
            Route::post('/orders/{order}/ship', [SellerOrder::class, 'ship'])->name('orders.ship');
        });
    });

// ── Address & Account Routes ──────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/account/profile', [ProfileController::class, 'edit'])->name('buyer.profile.edit');
    Route::put('/account/profile', [ProfileController::class, 'update'])->name('buyer.profile.update');
    Route::get('/account/password', [ProfileController::class, 'editPassword'])->name('buyer.password.edit');
    Route::put('/account/password', [ProfileController::class, 'updatePassword'])->name('buyer.password.update');

    Route::get('/account/addresses', [AddressController::class, 'index'])->name('buyer.addresses.index');
    Route::patch('/profile/address/{address}/default', [AddressController::class, 'setDefault'])->name('address.default');
    Route::post('/profile/address', [AddressController::class, 'store'])->name('address.store');
    Route::put('/profile/address/{address}', [AddressController::class, 'update'])->name('address.update');
    Route::post('/profile/address/{address}/delete', [AddressController::class, 'destroy'])->name('address.destroy');
});

// ── Buyer Routes ──────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::put('/cart/{cart}', [CartController::class, 'update'])->name('cart.update');
    Route::post('/cart/{cart}/remove', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/toggle', [WishlistController::class, 'toggle'])->name('wishlist.toggle');

    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
    Route::get('/checkout/payment/{order}', [CheckoutController::class, 'payment'])->name('orders.payment');
    Route::get('/checkout/success/{order}', [CheckoutController::class, 'success'])->name('orders.success');

    Route::get('/orders', [CheckoutController::class, 'orders'])->name('orders.index');
    Route::get('/orders/{order}', [CheckoutController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/cancel', [CheckoutController::class, 'cancel'])->name('orders.cancel');
    Route::post('/orders/{order}/confirm', [CheckoutController::class, 'confirm'])->name('orders.confirm');
    Route::post('/order-items/{orderItem}/review', [ReviewController::class, 'store'])->name('reviews.store');
});