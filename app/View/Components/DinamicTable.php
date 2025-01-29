<?php

namespace App\View\Components;

use Closure;
use Illuminate\View\Component;
use Illuminate\View\View;

class DinamicTable extends Component
{

    /**
     * Create a new component instance.
     */
    public function __construct(
        public array $arrayData,
    ) {}

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View
    {
        return view('components.dinamic-table');
    }
}
