<?php
namespace App\View\Components\Products;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class FilterCard extends Component
{
    public array $listProducts;

    public function __construct(
        public array $categories,
        public string $filterAction,
        public string $resetUrl,
        public ?string $category = null,
        public ?string $name = null,
        public ?float $priceMin = null,
        public ?float $priceMax = null,
        public ?int $stockMin = null,
        public ?int $stockMax = null,
    ) {
        $this->listProducts = [null => 'Any product'] + $categories;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.products.filter-card');
    }
}
