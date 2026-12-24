<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Tutorial3ApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_tasks_api_crud(): void
    {
        $this->getJson('/api/tasks')->assertOk();

        $res = $this->postJson('/api/tasks', [
            'title' => 'Learn REST API',
            'description' => 'Build Task API in Laravel',
            'status' => 'pending',
            'due_date' => '2026-12-31',
        ])->assertCreated();

        $id = $res->json('data.id') ?? $res->json('id');
        $this->getJson("/api/tasks/{$id}")->assertOk();
        $this->putJson("/api/tasks/{$id}", [
            'title' => 'Master REST API',
            'description' => 'Updated',
            'status' => 'completed',
            'due_date' => '2026-12-31',
        ])->assertOk();
        $this->deleteJson("/api/tasks/{$id}")->assertNoContent();
    }
}
