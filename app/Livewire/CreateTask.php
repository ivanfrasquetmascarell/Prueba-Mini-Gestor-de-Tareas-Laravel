<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Task;
use Livewire\Component;

class CreateTask extends Component
{
    public string $title = '';
    public ?int $category_id = null;

    protected function rules(): array
    {
        return [
            'title' => 'required|min:1|max:255',
            'category_id' => 'nullable|exists:categories,id',
        ];
    }

    public function save(): void
    {
        $this->validate();

        Task::create([
            'title' => trim($this->title),
            'category_id' => $this->category_id ?: null,
        ]);

        $this->reset(['title', 'category_id']);
        $this->dispatch('task-created');
        $this->dispatch('toast', type: 'success', message: 'Tarea creada correctamente');
    }

    public function render()
    {
        return view('livewire.create-task', [
            'categories' => Category::all(),
        ]);
    }
}