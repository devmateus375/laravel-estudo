<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_registered_user_can_log_in_and_log_out(): void
    {
        $user = User::factory()->create();

        $this->get(route('login'))->assertOk()->assertSee('Entrar');

        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])
            ->assertRedirectToRoute('home');

        $this->assertAuthenticatedAs($user);
        $this->get(route('home'))->assertSee($user->name)->assertSee('Sair');

        $this->post(route('logout'))
            ->assertRedirectToRoute('login')
            ->assertSessionHas('status', 'Você saiu da sua conta.');

        $this->assertGuest();
    }

    public function test_opening_the_logout_url_redirects_without_ending_the_session(): void
    {
        $this->get('/sair')->assertRedirectToRoute('login');

        $user = User::factory()->create();

        $this->actingAs($user)->get('/sair')->assertRedirectToRoute('home');

        $this->assertAuthenticatedAs($user);
    }

    public function test_repeated_failed_attempts_temporarily_block_login(): void
    {
        $this->freezeTime();

        $user = User::factory()->create();

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->from(route('login'))
                ->post(route('login.store'), ['email' => $user->email, 'password' => 'incorreta'])
                ->assertRedirectToRoute('login')
                ->assertSessionHasErrors(['email' => 'E-mail ou senha inválidos.']);
        }

        $this->from(route('login'))
            ->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])
            ->assertRedirectToRoute('login')
            ->assertSessionHasErrors(['email' => 'Muitas tentativas de login. Tente novamente em 60 segundos.']);

        $this->assertGuest();

        $this->travel(61)->seconds();

        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])
            ->assertRedirectToRoute('home');

        $this->assertAuthenticatedAs($user);
    }
}
