<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ShippingCostController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\MembershipFeeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MembershipController;
use App\Http\Controllers\CardController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\StockAdjustmentController;
use Livewire\Volt\Volt;

// 🏠 Página inicial pública
Route::get('/', [ProductController::class, 'index'])->name('home');

// 🛒 Catálogo público (acesso anónimo permitido)
//Route::get('/products', [ProductController::class, 'index'])->name('products.index');

// 📊 Dashboard redireciona conforme o tipo de utilizador
Route::get('/dashboard', function () {
    $user = auth()->user();

    return match ($user->type) {
        'board' => redirect()->route('dashboard.board'),
        'member' => redirect()->route('dashboard.member'),
        default => abort(403),
    };
})->middleware(['auth', 'verified'])->name('dashboard');

// 🔐 Rotas autenticadas
Route::middleware(['auth', 'verified'])->group(function () {
    // ⚙️ Settings com Livewire Volt
    Route::redirect('settings', 'settings/profile');
    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');

    Route::resource('categories', CategoryController::class);
    Route::resource('products', ProductController::class);
        
    
    Route::prefix('cart')->group(function () {
        Route::get('/', [CartController::class, 'index'])->name('cart.index');
        Route::post('/add/{product}', [CartController::class, 'add'])->name('cart.add');
        Route::patch('/update', [CartController::class, 'update'])->name('cart.update');
        Route::delete('/remove/{product}', [CartController::class, 'remove'])->name('cart.remove');
        Route::delete('/clear', [CartController::class, 'clear'])->name('cart.clear');
        
        
        
    });

    Route::get('/cart/confirmation', [CartController::class, 'showConfirmationForm'])
        ->name('cart.confirmation');
        
    Route::post('/cart/checkout', [CartController::class, 'checkout'])
        ->name('cart.checkout');
        
    // 📊 Dashboard de membros
    Route::get('/dashboard/member', [DashboardController::class, 'member'])->name('dashboard.member');

    // 👨‍💼 Secção exclusiva do board
    Route::middleware(['can:admin'])->group(function () {
        Route::get('/dashboard/board', [DashboardController::class, 'board'])->name('dashboard.board');

        // 🧾 Custos de envio e quotas
        Route::resource('settings/shipping-costs', ShippingCostController::class)->names('settings.shipping-costs');
        Route::resource('settings/membership-fees', MembershipFeeController::class)
            ->parameters(['membership-fees' => 'setting'])
            ->names('settings.membership-fees');
        // 🧼 Remoção de imagens
        Route::delete('categories/{category}/image', [CategoryController::class, 'destroyImage'])->name('categories.image.destroy');
        Route::delete('products/{product}/image', [ProductController::class, 'destroyPhoto'])->name('products.photo.destroy');

        // 👥 Gestão de Utilizadores (board only)
        Route::prefix('boardManagement')
            ->name('boardManagement.')
            ->middleware('can:admin')
            ->group(function () {
                Route::get('/', [UserController::class, 'index'])->name('index');
                Route::get('/create', [UserController::class, 'create'])->name('create');
                Route::post('/', [UserController::class, 'store'])->name('store');
                Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit');
                Route::put('/{user}', [UserController::class, 'update'])->name('update');
                Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
                Route::put('/{user}/block', [UserController::class, 'block'])->name('block');
                Route::put('/{user}/promote', [UserController::class, 'promote'])->name('promote');
            });
    });

    Route::patch('products/{product}/updateStock', [StockAdjustmentController::class, 'updateStock'])
        ->name('products.stock.update');
      
        Route::patch('products/{product}/clear-Stock', [ProductController::class, 'clearStock'])
        ->name('products.clearStock');



     // 💳 Pagamento de inscrição
    Route::get('/membership/payment', [MembershipController::class, 'showPaymentForm'])->name('membership.payment');
    Route::post('/membership/payment', [MembershipController::class, 'processPayment'])->name('membership.process');

    // 🪪 Cartão de Membro
    Route::get('/user/card', [CardController::class, 'showCard'])->name('user.card');
    Route::get('/user/card/panel', [CardController::class, 'showCardPanel'])->name('user.card.panel');
    Route::get('/user/card/topup', [CardController::class, 'showTopUpForm'])->name('user.card.topup.form');
    Route::post('/user/card/topup', [CardController::class, 'topUp'])->name('user.card.topup');
    Route::get('/user/card/operations', [CardController::class, 'operations'])->name('user.card.operations');

    // ⚙️ Settings fora da secção do board
    Route::get('/livewire/settings/profile', [SettingsController::class, 'edit'])->name('settings.edit');
    Route::post('/settings/profile', [SettingsController::class, 'saveProfile'])->name('settings.saveProfile');
});

// 🔐 Auth (login, logout, registo, verificação de email)
require __DIR__.'/auth.php';

