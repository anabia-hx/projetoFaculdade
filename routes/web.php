<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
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
        
    Route::resource('categories', CategoryController::class);
    Route::resource('products', ProductController::class);
    Route::middleware(['can:admin'])->group(function () {
        Route::delete('categories/{category}/image', [CategoryController::class, 'destroyImage'])
        ->name('categories.image.destroy');
        Route::delete('products/{product}/image', [ProductController::class, 'destroyImage'])
        ->name('products.image.destroy');
    });
});

/*Route::get('courses/showcase', [CourseController::class, 'showCase'])
 ->name('courses.showcase');
Route::resource('courses', CourseController::class);
Route::resource('disciplines', DisciplineController::class);
Route::resource('departments', DepartmentController::class);*/

require __DIR__.'/auth.php';


