<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;

class TaskPolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_cannot_edit_task_of_another_user(): void
    {
        // Creamos dos usuarios
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        // Creamos una tarea para user1
        $task = Task::factory()->create([
            'user_id' => $user1->id,
        ]);

        // Actuamos como user2
        $response = $this->actingAs($user2)
            ->get(route('tasks.edit', $task));

        // Esperamos 403
        $response->assertForbidden();
    }
}
