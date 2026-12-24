<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Tutorial5RiaTest extends TestCase
{
    use RefreshDatabase;

    public function test_task_search_and_ajax_delete(): void
    {
        $user = User::factory()->create();
        $task = $user->tasks()->create([
            'title' => 'AJAX Search Task',
            'description' => 'Test debounced fetch',
            'status' => 'pending',
        ]);

        $this->actingAs($user)->getJson('/tasks/search?search=AJAX')
            ->assertOk()
            ->assertSee('AJAX Search Task');

        $this->actingAs($user)->get("/tasks/{$task->id}/delete")
            ->assertOk()
            ->assertSee('AJAX Search Task');

        $this->actingAs($user)->delete("/tasks/{$task->id}", [], ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertNoContent();
    }
}
