<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\MembershipController;
use App\Http\Controllers\CardController;
use App\Http\Controllers\Auth\RegisterController;
use Livewire\Volt\Volt;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    // ⚙️ Settings com Livewire Volt
    Route::redirect('settings', 'settings/profile');
    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');

    // 📦 Gestão de Categorias e Produtos
    Route::resource('categories', CategoryController::class);
    Route::resource('products', ProductController::class);

    // 🔒 Apenas Admins (autorização por Policy)
    Route::middleware(['can:admin'])->group(function () {
        Route::delete('categories/{category}/image', [CategoryController::class, 'destroyImage'])->name('categories.image.destroy');
        Route::delete('products/{product}/image', [ProductController::class, 'destroyImage'])->name('products.image.destroy');
    });

    // 💳 Pagamento de Inscrição (Geração de Cartão de Membro)
    Route::get('/membership/payment', [MembershipController::class, 'showPaymentForm'])->name('membership.payment');
    Route::post('/membership/payment', [MembershipController::class, 'processPayment'])->name('membership.process');

    // 🪪 Cartão de Membro (painel, carregamento, histórico)
    Route::get('/user/card', [CardController::class, 'showCard'])->name('user.card');
    Route::get('/user/card/panel', [CardController::class, 'showCardPanel'])->name('user.card.panel');
    Route::get('/user/card/topup', [CardController::class, 'showTopUpForm'])->name('user.card.topup.form');
    Route::post('/user/card/topup', [CardController::class, 'topUp'])->name('user.card.topup');
    Route::get('/user/card/operations', [CardController::class, 'operations'])->name('user.card.operations');
});

// 📝 Registo (fora da autenticação)
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Auth routes (login, logout, etc.)
require __DIR__.'/auth.php';
