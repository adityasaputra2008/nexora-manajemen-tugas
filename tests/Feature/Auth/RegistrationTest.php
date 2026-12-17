<?php

namespace Tests\Feature\Auth;

use App\Models\Department;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_redirects_to_portal_home(): void
    {
        $response = $this->get('/register');

        $response->assertRedirect(route('home'));
    }

    public function test_new_users_can_register_and_await_approval(): void
    {
        $dept = Department::create([
            'name' => 'Dept. Operasional & IT',
            'code' => 'OPS-IT',
        ]);

        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'nip' => '19990101-777',
            'department_id' => $dept->id,
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertGuest();
        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
            'status' => 'pending',
        ]);
        $response->assertRedirect(route('registration.status', ['identifier' => '19990101-777']));
    }
}
