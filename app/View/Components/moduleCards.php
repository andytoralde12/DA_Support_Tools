<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class moduleCards extends Component
{
    /**
     * Create a new component instance.
     */
    public $title;
    public $description;
    public $icon;
    public $link;

    public function __construct($title, $description, $icon, $link)
    {
        $this->title = $title;
        $this->description = $description;
        $this->icon = $icon;
        $this->link = $link;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.module-cards');
    }
}
