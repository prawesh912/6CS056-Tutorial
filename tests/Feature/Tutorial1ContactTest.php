<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Tutorial1ContactTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_form_validation_and_submission(): void
    {
        $this->get('/contact')->assertOk()->assertSee('Contact Form');
        $this->post('/contact', ['name' => '', 'email' => 'bad'])->assertSessionHasErrors(['name', 'email']);

        $this->post('/contact', ['name' => 'Ram Sharma', 'email' => 'ram@example.com'])
            ->assertRedirect('/');

        $this->get('/')->assertOk()->assertSee('Ram Sharma')->assertSee('ram@example.com');
        $this->post('/contact', ['name' => 'Ram 2', 'email' => 'ram@example.com'])
            ->assertSessionHasErrors(['email']);
    }
}
