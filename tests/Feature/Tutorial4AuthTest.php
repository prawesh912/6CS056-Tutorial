<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Tutorial4AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_redirected_and_admin_can_access_all_tasks(): void
    {
        $this->get('/tasks')->assertRedirect('/login');
        $this->seed(AdminSeeder::class);
        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $this->actingAs($admin)->get('/tasks')->assertOk();
    }
}
