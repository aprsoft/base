<?php

namespace Tests\Feature\Auth;

use App\Models\Tenant\User;
use Tests\TenantTestCase as TestCase;

class RegistrationTest extends TestCase
{

    public function test_public_registration_screen_is_disabled(): void
    {
        $this->get('/register')->assertNotFound();
    }

    public function test_guest_cannot_register_through_a_direct_post(): void
    {
        $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertNotFound();

        $this->assertGuest('tenant');
        $this->assertDatabaseMissing('users', ['email' => 'test@example.com']);
    }
}
