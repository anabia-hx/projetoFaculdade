<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ShippingCostController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\MembershipFeeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StockAdjustmentController;
use Livewire\Volt\Volt;


Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/dashboard', function () {
    $user = auth()->user();

    return match ($user->type) {
        'board' => redirect()->route('dashboard.board'),
        'member' => redirect()->route('dashboard.member'),
        default => abort(403),
    };
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    // ⚙️ Settings com Livewire Volt
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');

    Route::resource('categories', CategoryController::class);
    Route::resource('products', ProductController::class);


    Route::get('/dashboard/member', [DashboardController::class, 'member'])
        ->name('dashboard.member');


    Route::middleware(['can:admin'])->group(function () {
        Route::get('/dashboard/board', [DashboardController::class, 'board'])
            ->name('dashboard.board');
        Route::resource('settings/shipping-costs', ShippingCostController::class)
            ->names('settings.shipping-costs');
        Route::resource('settings/membership-fees', MembershipFeeController::class)
            ->parameters(['membership-fees' => 'setting'])
            ->names('settings.membership-fees');
        Route::delete('categories/{category}/image', [CategoryController::class, 'destroyImage'])
            ->name('categories.image.destroy');
        Route::delete('products/{product}/image', [ProductController::class, 'destroyImage'])
            ->name('products.photo.destroy');
    });

    Route::patch('products/{product}/updateStock', [StockAdjustmentController::class, 'updateStock'])
        ->name('products.stock.update');
});

/*Route::get('courses/showcase', [CourseController::class, 'showCase'])
 ->name('courses.showcase');
Route::resource('courses', CourseController::class);
Route::resource('disciplines', DisciplineController::class);
Route::resource('departments', DepartmentController::class);*/

require __DIR__ . '/auth.php';


