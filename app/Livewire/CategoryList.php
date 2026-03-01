<?php

namespace App\Livewire;

use App\Models\Category;
use Livewire\Component;

class CategoryList extends Component
{
    protected $listeners = ['category-created' => '$refresh'];

    public function render()
    {
        return view('livewire.category-list', [
            'categories' => Category::all(),
        ]);
    }
}