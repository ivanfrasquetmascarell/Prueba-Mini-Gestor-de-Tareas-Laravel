<?php

use App\Models\Task;
use App\Models\Category;

test('can create a task', function () {
    $task = Task::create([
        'title' => 'Test task',
        'description' => null,
    ]);

    expect($task->title)->toBe('Test task');
    expect($task->description)->toBeNull();
    expect((bool) $task->completed)->toBeFalse();
});

test('can edit a task description', function () {
    $task = Task::create(['title' => 'Test task']);

    $task->update(['description' => 'Updated description']);

    expect($task->fresh()->description)->toBe('Updated description');
});

test('can delete a task', function () {
    $task = Task::create(['title' => 'Task to delete']);

    $task->delete();

    expect(Task::find($task->id))->toBeNull();
});

test('can view task detail', function () {
    $category = Category::create(['name' => 'Work']);

    $task = Task::create([
        'title' => 'Task with category',
        'category_id' => $category->id,
    ]);

    $found = Task::with('category')->find($task->id);

    expect($found->title)->toBe('Task with category');
    expect($found->category->name)->toBe('Work');
});

test('task creation fails without title', function () {
    $response = $this->post('/', ['title' => '']);

    expect(Task::count())->toBe(0);
});