<?php

namespace App\Livewire;

use Livewire\Component;

class Dashboard extends Component
{
    public function render() {
        $data = [
            'breadcrumbs' => [['url' => '', 'name' => 'Beranda']],
        ];
        return view('livewire.dashboard', $data);
    }
}
