<?php

namespace App\View\Components\importablesLookUp;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class replicateAction extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.importables-look-up.replicate-action');
    }
}
