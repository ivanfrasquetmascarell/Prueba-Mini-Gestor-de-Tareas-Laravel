<?php

namespace App\Livewire;

use App\Models\Category;
use Livewire\Component;

class CreateCategory extends Component
{
    public string $name = '';

    protected function rules(): array
    {
        return [
            'name' => 'required|min:1|max:255|unique:categories,name',
        ];
    }

    public function save(): void
    {
        $this->validate();

        Category::create(['name' => trim($this->name)]);

        $this->reset('name');
        $this->dispatch('category-created');
    }

    public function render()
    {
        return view('livewire.create-category');
    }
}