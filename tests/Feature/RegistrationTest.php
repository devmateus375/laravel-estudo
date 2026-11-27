<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_can_register_with_a_unique_email_and_confirmed_password(): void
    {
        $this->get(route('register'))->assertOk()->assertSee('Criar conta');

        $data = [
            'name' => 'Maria Silva',
            'email' => 'maria@example.com',
            'password' => 'senha-de-teste',
            'password_confirmation' => 'senha-de-teste',
        ];

        $this->from(route('register'))
            ->post(route('register.store'), array_replace($data, ['password_confirmation' => 'diferente']))
            ->assertRedirectToRoute('register')
            ->assertSessionHasErrors('password');

        $this->assertDatabaseCount('users', 0);

        $this->post(route('register.store'), $data)
            ->assertRedirectToRoute('home')
            ->assertSessionHas('status', 'Cadastro concluído com sucesso.');

        $user = User::where('email', $data['email'])->sole();
        $this->assertSame($data['name'], $user->name);
        $this->assertTrue(Hash::check($data['password'], $user->password));

        $this->from(route('register'))->post(route('register.store'), $data)
            ->assertRedirectToRoute('register')
            ->assertSessionHasErrors('email');

        $this->assertDatabaseCount('users', 1);
    }
}
