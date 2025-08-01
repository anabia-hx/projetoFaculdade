<?php
namespace App\Providers;

use App\Models\Category;
use App\Models\Product;
use App\Models\SettingsShippingCost;
use App\Models\User;
use App\Policies\MembershipFeePolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Product::class => 'App\Policies\ProductPolicy',
        Category::class => 'App\Policies\CategoryPolicy',
        SettingsShippingCost::class => 'App\Policies\SettingsShippingCostsPolicy',
        MembershipFeePolicy::class => 'App\Policies\MembershipFeePolicy',
        User::class => 'App\Policies\DashboardPolicy',
    ];

    public function boot()
    {
        $this->registerPolicies();

        //  Gate para identificar utilizadores 'board'
        Gate::define('admin', fn($user) => $user->type === 'board');
    }
     View::composer('*', function ($view) {
            $user = Auth::user();
            $balance = null;

            if ($user && $user->type === 'member') {
                $card = Card::where('user_id', $user->id)->first();
                $balance = $card ? $card->balance : 0;
            }

            $view->with('authenticatedMemberBalance', $balance);
        });
    
}
