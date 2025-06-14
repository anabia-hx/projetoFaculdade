<?php
namespace App\Http\Controllers;
use App\Models\Order;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use App\Models\ItemOrder;
use Carbon\Carbon;
use Illuminate\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    use \Illuminate\Foundation\Auth\Access\AuthorizesRequests;



    /**
     * Display the dashboard with statistics.
     */
    public function board()
    {
        $salesThisMonth = Order::whereMonth('created_at', now()->month)->sum('total');
        $activeMembers = User::where('type', 'member')->where('blocked', false)->count();
        $lowStockCount = Product::whereColumn('stock', '<', 'stock_lower_limit')->count();

        $last6Months = collect(range(0, 5))->map(fn($i) => now()->subMonths($i)->format('M-Y'))->reverse();
        $salesByMonth = $last6Months->map(
            fn($month) =>
            Order::whereBetween('created_at', [
                \Carbon\Carbon::createFromFormat('M-Y', $month)->startOfMonth(),
                \Carbon\Carbon::createFromFormat('M-Y', $month)->endOfMonth()
            ])->sum('total')
        );
        $categoryLabels = Category::pluck('name');
        $categoryProductCounts = Category::withCount('products')->pluck('products_count');

        $newMembers = User::selectRaw('MONTH(created_at) as month, COUNT(*) as total')
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $newMembersLabels = [];
        $newMembersData = [];

        foreach (range(0, 5) as $i) {
            $month = now()->subMonths(5 - $i);
            $label = $month->format('M');
            $newMembersLabels[] = $label;

            $data = $newMembers->firstWhere('month', $month->format('n'));
            $newMembersData[] = $data ? $data->total : 0;
        }

        $topProducts = ItemOrder::with('product')
            ->selectRaw('product_id, SUM(quantity) as total_sold')
            ->groupBy('product_id')
            ->orderByDesc('total_sold')
            ->take(5)
            ->get();

        $topProductsLabels = $topProducts->map(fn($item) => $item->product->name);
        $topProductsData = $topProducts->pluck('total_sold');

        return view('dashboard.board', compact(
            'salesThisMonth',
            'activeMembers',
            'lowStockCount',
            'last6Months',
            'salesByMonth',
            'categoryLabels',
            'categoryProductCounts',
            'newMembersLabels',
            'newMembersData',
            'topProductsLabels',
            'topProductsData'
        ));
    }
    /**
     * Display the member dashboard.
     */
    public function member()
    {
        $user = auth()->user();

        // Cartão
        $card = $user->card;

        // Gastos e Quantidades por mês (últimos 6 meses)
        $monthly = Order::selectRaw("DATE_FORMAT(created_at, '%Y-%m') as month, SUM(total) as total_spent")
            ->where('member_id', $user->id)
            ->where('status', 'completed')
            ->groupBy('month')
            ->orderBy('month')
            ->take(6)
            ->get();

        $monthlyLabels = $monthly->pluck('month');
        $monthlySpending = $monthly->pluck('total_spent');

        $monthlyQuantities = Order::join('items_orders', 'orders.id', '=', 'items_orders.order_id')
            ->selectRaw("DATE_FORMAT(orders.created_at, '%Y-%m') as month, SUM(items_orders.quantity) as total")
            ->where('member_id', $user->id)
            ->where('orders.status', 'completed')
            ->groupBy('month')
            ->orderBy('month')
            ->take(6)
            ->pluck('total');

        // Categorias mais compradas
        $topCategories = Category::select('categories.name')
            ->selectRaw('SUM(items_orders.quantity) as count')
            ->join('products', 'products.category_id', '=', 'categories.id')
            ->join('items_orders', 'items_orders.product_id', '=', 'products.id')
            ->join('orders', 'items_orders.order_id', '=', 'orders.id')
            ->where('orders.member_id', $user->id)
            ->where('orders.status', 'completed')
            ->groupBy('categories.name')
            ->orderByDesc('count')
            ->take(5)
            ->get();

        return view('dashboard.member', [
            'card' => $card,
            'monthlyLabels' => $monthlyLabels,
            'monthlySpending' => $monthlySpending,
            'monthlyQuantities' => $monthlyQuantities,
            'topCategories' => $topCategories->pluck('name'),
            'topCategoryCounts' => $topCategories->pluck('count'),
        ]);
    }
}