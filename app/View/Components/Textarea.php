<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Textarea extends Component
{
    public $name;
    public $id;
    public $label;
    public $placeholder;
    public $helpText;
    public $rows;

    public function __construct(
        $name, $id = null, $label = '',
        $helpText = null, $placeholder = '',
        $rows = 4,
    ) {
        $this->name = $name;
        $this->id = $id ?? $name;
        $this->label = $label;
        $this->placeholder = $placeholder;
        $this->helpText = $helpText;
        $this->rows = $rows;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.textarea');
    }
}
