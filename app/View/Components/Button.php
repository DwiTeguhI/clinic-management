<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Button extends Component
{
    public $variant;
    public $size;
    public $type;
    public $href;

    public function __construct(
        $type = "submit", $variant = "primary", 
        $size = "base", $href = null,
        $full = false,
    ) {
        $this->type = $type;
        $this->variant = $variant;
        $this->size = $size;
        $this->href = $href;
    }

    public function render(): View|Closure|string {
        return view('components.button');
    }
}
