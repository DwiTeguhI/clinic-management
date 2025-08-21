<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Input extends Component
{
    public $type;
    public $name;
    public $id;
    public $label;
    public $placeholder;
    public $helpText;
    public $leadingIcon;
    public $autocomplete;

    public function __construct(
        $type = 'text', $name, $label = '',
        $id = null, $placeholder = '',
        $helpText = null, $leadingIcon = '',
        $autocomplete = 'on',
    ) {
        $this->type = $type;
        $this->name = $name;
        $this->id = $id ?? $name;
        $this->label = $label;
        $this->placeholder = $placeholder;
        $this->helpText = $helpText;
        $this->leadingIcon = $leadingIcon;
        $this->autocomplete = $autocomplete;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.input');
    }
}
