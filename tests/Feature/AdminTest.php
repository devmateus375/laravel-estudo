<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('admin.index'))->assertRedirectToRoute('login');
    }

    public function test_public_registration_cannot_grant_admin_access(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Maria Silva',
            'email' => 'maria@example.com',
            'password' => 'senha-de-teste',
            'password_confirmation' => 'senha-de-teste',
            'is_admin' => true,
        ])->assertRedirectToRoute('home');

        $this->actingAs(User::where('email', 'maria@example.com')->sole());
        $this->get(route('admin.index'))->assertForbidden();
        $this->get(route('home'))->assertDontSee('Painel administrativo');
    }

    public function test_a_promoted_account_can_access_the_admin_panel(): void
    {
        $user = User::factory()->create();

        $this->artisan('admin:promover', ['email' => $user->email])->assertSuccessful();

        $this->actingAs($user->refresh());
        $this->get(route('admin.index'))->assertOk()->assertSee('Painel administrativo');
        $this->get(route('home'))->assertSee(route('admin.index'));
    }
}
