<?php

namespace App\Livewire;

use App\Models\Task;
use Livewire\Component;

class TaskList extends Component
{
    public string $filter = 'all';
    public string $search = '';

    protected $listeners = ['task-created' => '$refresh'];

    public function toggleComplete(Task $task): void
    {
        $task->update(['completed' => !$task->completed]);
    }

    public function deleteTask(int $id): void
    {
        Task::findOrFail($id)->delete();
    }

    public function render()
    {
        $tasks = Task::with('category')
            ->when($this->filter === 'pending', fn($q) => $q->where('completed', false))
            ->when($this->filter === 'completed', fn($q) => $q->where('completed', true))
            ->when($this->search, fn($q) => $q->where('title', 'like', '%' . $this->search . '%'))
            ->orderByDesc('created_at')
            ->get();

        return view('livewire.task-list', ['tasks' => $tasks]);
    }
}