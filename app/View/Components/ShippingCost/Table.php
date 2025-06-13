<?php

namespace App\View\Components\ShippingCost;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Table extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(
        public object $shippingCosts,
        public bool $showEdit = true,
        public bool $showDelete = true,
    ) {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.shipping-cost.table');
    }
}
