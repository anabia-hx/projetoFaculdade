<?php
namespace App\Providers;

use App\Models\Category;
use App\Models\Product;
use App\Models\SettingsShippingCost;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Product::class => 'App\Policies\ProductPolicy',
        Category::class => 'App\Policies\CategoryPolicy',
        SettingsShippingCost::class => 'App\Policies\SettingsShippingCostsPolicy',
    ];

    public function boot()
    {
        $this->registerPolicies();

        Gate::define('board', function ($user) {
            return $user->type === 'board'; // ou a lógica do teu sistema
        });
    }
}