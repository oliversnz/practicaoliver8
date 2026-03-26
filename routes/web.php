<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\ConfirmPasswordController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\PaypalController;
use App\Http\Controllers\StripeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\CommentController;

use App\Http\Controllers\UserController;

Route::get("/", [ProductController::class , "welcome"])->name("welcome");

// ── Carrito (accesible para todos, invitados y autenticados) ──
Route::get('/cart', [CartController::class , 'index'])->name('cart.index');
Route::post('/cart/add/{product}', [CartController::class , 'add'])->name('cart.add');
Route::post('/cart/update/{productId}', [CartController::class , 'update'])->name('cart.update');
Route::post('/cart/remove/{productId}', [CartController::class , 'remove'])->name('cart.remove');
Route::post('/cart/clear', [CartController::class , 'clear'])->name('cart.clear');

// ── Productos públicos ──
Route::get('products/{product}', [ProductController::class, 'show'])->name('products.show');

// ── PayPal ──
Route::post('/paypal/create-order', [PaypalController::class , 'createOrder'])->name('paypal.create');
Route::post('/paypal/capture-order', [PaypalController::class , 'captureOrder'])->name('paypal.capture');

// ── Stripe ──
Route::post('/stripe/create-checkout', [StripeController::class, 'createCheckout'])->name('stripe.create');
Route::get('/stripe/success', [StripeController::class, 'success'])->name('stripe.success');
Route::get('/stripe/cancel', [StripeController::class, 'cancel'])->name('stripe.cancel');

// ── Comentarios ──
Route::middleware(['auth'])->group(function () {
    Route::post('products/{product}/comments', [CommentController::class, 'store'])->name('comments.store');
});

// Custom auth routes with better control
Route::get("login", [LoginController::class , "showLoginForm"])->name("login");
Route::post("login", [LoginController::class , "login"]);
Route::match (["get", "post"], "logout", [LoginController::class , "logout"])
    ->name("logout")
    ->middleware(["auth", "security:logout"]);

Route::get("register", [
    RegisterController::class ,
    "showRegistrationForm",
])->name("register");
Route::post("register", [RegisterController::class , "register"]);

Route::get("password/reset", [
    ForgotPasswordController::class ,
    "showLinkRequestForm",
])->name("password.request");
Route::post("password/email", [
    ForgotPasswordController::class ,
    "sendResetLinkEmail",
])->name("password.email");
Route::get("password/reset/{token}", [
    ResetPasswordController::class ,
    "showResetForm",
])->name("password.reset");
Route::post("password/reset", [ResetPasswordController::class , "reset"])->name(
    "password.update",
);
Route::get("password/confirm", [
    ConfirmPasswordController::class ,
    "showConfirmForm",
])->name("password.confirm");
Route::post("password/confirm", [ConfirmPasswordController::class , "confirm"]);

Route::middleware(["auth", "security:auth"])->group(function () {
    Route::get("/home", [HomeController::class , "index"])->name("home");

    // ── Perfil del usuario autenticado ──
    Route::get('/profile', [ProfileController::class , 'edit'])->name('profile.edit');
    Route::post('/profile', [ProfileController::class , 'update'])->name('profile.update');
    Route::post('/profile/remove-avatar', [ProfileController::class , 'removeAvatar'])->name('profile.remove-avatar');

    // ── Favoritos (solo usuarios autenticados) ──
    Route::get('/favorites', [FavoriteController::class , 'index'])->name('favorites.index');
    Route::post('/favorites/toggle/{product}', [FavoriteController::class , 'toggle'])->name('favorites.toggle');

    // ── Historial de compras del usuario ──
    Route::get('/mis-compras', [TicketController::class, 'myHistory'])->name('purchases.history');

    // Rutas de productos
    Route::resource("products", ProductController::class)->except([
        "show",
        "update",
    ]);
    Route::get("productos", [ProductController::class , "index"])->name(
        "productos.index",
    );
    Route::get("productos/agregar", [ProductController::class , "create"])->name(
        "productos.create",
    );
    Route::get("products/data", [ProductController::class , "dataTable"])->name(
        "products.data",
    );
    Route::get("products/{product}/download-image", [
        ProductController::class ,
        "downloadImage",
    ])->name("products.download-image");

    // Rutas de empresas
    Route::resource('companies', CompanyController::class)->except(['show', 'update']);
    Route::get('companies/data', [CompanyController::class , 'dataTable'])->name('companies.data');

    // Rutas de usuarios y tickets (Solo Admin)
    Route::middleware(["role:admin"])->group(function () {
            Route::resource("users", UserController::class)->except([
                "show",
                "update",
            ]);
            Route::get("users/data", [UserController::class , "dataTable"])->name(
                "users.data",
            );
            Route::get("users/{user}/download-avatar", [
                UserController::class ,
                "downloadAvatar",
            ])->name("users.download-avatar");
            
            Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
        }
    );
});
