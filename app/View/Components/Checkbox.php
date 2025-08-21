<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Checkbox extends Component
{
    public $name;
    public $id;
    public $label;
    public $helpText;

    public function __construct(
        $name, $label = '',
        $id = null, $helpText = null
    ) {
        $this->name = $name;
        $this->label = $label;
        $this->id = $id;
        $this->helpText = $helpText;
    }

    
    public function render(): View|Closure|string
    {
        return view('components.checkbox');
    }
}
