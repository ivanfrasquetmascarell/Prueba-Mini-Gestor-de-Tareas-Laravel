<?php

namespace App\Livewire;

use App\Models\Task;
use Livewire\Component;

class TaskDetail extends Component
{
    public ?Task $task = null;
    public string $description = '';
    public bool $editing = false;

    protected $listeners = ['show-task-detail' => 'showDetail'];

    public function showDetail(int $id): void
    {
        $this->task = Task::with('category')->find($id);
        $this->description = $this->task->description ?? '';
        $this->editing = false;
    }

    public function saveDescription(): void
    {
        if (!$this->task) return;

        $this->task->update(['description' => $this->description]);
        $this->editing = false;
        $this->task->refresh();
        $this->dispatch('toast', type: 'success', message: 'Descripción actualizada correctamente');
    }

    public function render()
    {
        return view('livewire.task-detail');
    }
}