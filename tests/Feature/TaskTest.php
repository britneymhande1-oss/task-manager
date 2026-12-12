<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_title_and_status_are_required(): void
    {
        $this->post('/tasks', [])->assertSessionHasErrors(['title', 'status']);
    }

    public function test_a_task_can_be_created_toggled_and_deleted(): void
    {
        $this->post('/tasks', ['title' => 'Write README', 'status' => 'pending'])->assertRedirect('/tasks');
        $task = Task::firstOrFail();
        $this->get('/tasks')->assertSee('Write README');

        $this->patch("/tasks/{$task->id}/toggle");
        $this->assertSame('completed', $task->fresh()->status);

        $this->delete("/tasks/{$task->id}");
        $this->assertDatabaseCount('tasks', 0);
    }
}
