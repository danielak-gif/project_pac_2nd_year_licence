<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class PredictionSidebar extends Component
{
    /**
     * Create a new component instance.
     */

    public $newyear;
    
    public function __construct($newyear)
    {
        $this->newyear = $newyear;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.prediction-sidebar');
    }
}
