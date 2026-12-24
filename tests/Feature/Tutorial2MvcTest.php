<?php

namespace Tests\Feature;

use App\Models\Contact;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Tutorial2MvcTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_mvc_crud(): void
    {
        $this->post(route('contacts.store'), ['name' => 'Anita Rai', 'email' => 'anita@example.com'])
            ->assertRedirect(route('contacts.index'));

        $contact = Contact::firstOrFail();
        $this->get(route('contacts.show', $contact))->assertOk()->assertSee('Anita Rai');
        $this->put(route('contacts.update', $contact), ['name' => 'Anita G. Rai', 'email' => 'anita@example.com'])
            ->assertRedirect(route('contacts.index'));
        $this->assertDatabaseHas('contacts', ['name' => 'Anita G. Rai']);
        $this->delete(route('contacts.destroy', $contact))->assertRedirect(route('contacts.index'));
        $this->assertDatabaseCount('contacts', 0);
    }
}
