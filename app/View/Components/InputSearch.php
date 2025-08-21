<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class InputSearch extends Component
{
    public string $name;
    public string $searchUrl;
    public string $placeholder;
    public string $displayColumn;
    public string $valueColumn;
    public string $id;

    public function __construct(
        string $name, string $searchUrl,
        string $placeholder,
        string $displayColumn, string $valueColumn = 'id',
    ) {
        $this->name = $name;
        $this->searchUrl = $searchUrl;
        $this->displayColumn = $displayColumn;
        $this->valueColumn = $valueColumn;
        $this->placeholder = $placeholder;
        $this->id = 'searchable-dropdown-' . uniqid();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.input-search');
    }
}
