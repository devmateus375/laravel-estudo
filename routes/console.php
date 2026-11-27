<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('admin:promover {email : E-mail da conta cadastrada}', function (): int {
    $user = User::where('email', $this->argument('email'))->first();

    if ($user === null) {
        $this->error('Nenhuma conta encontrada com esse e-mail.');

        return 1;
    }

    $user->is_admin = true;
    $user->save();

    $this->info('A conta tem acesso ao painel administrativo.');

    return 0;
})->purpose('Conceder acesso administrativo a uma conta cadastrada');
