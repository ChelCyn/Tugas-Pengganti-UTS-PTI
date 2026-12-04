<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AccessControlTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(string $role): User
    {
        return User::forceCreate([
            'name' => ucfirst($role),
            'email' => $role . '@contoh.test',
            'role' => $role,
            'password' => Hash::make('password'),
        ]);
    }

    public function test_login_page_can_be_opened(): void
    {
        $this->get('/login')->assertOk();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/customers')->assertRedirect('/login');
    }

    public function test_staff_can_open_customers_page(): void
    {
        $this->actingAs($this->makeUser('staff'))
            ->get('/customers')
            ->assertOk();
    }

    public function test_staff_cannot_open_game_create_form(): void
    {
        $this->actingAs($this->makeUser('staff'))
            ->get('/games/create')
            ->assertForbidden();
    }

    public function test_admin_can_open_game_create_form(): void
    {
        $this->actingAs($this->makeUser('admin'))
            ->get('/games/create')
            ->assertOk();
    }
}
