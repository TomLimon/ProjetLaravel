<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('admin:key', function () {
    $key = bin2hex(random_bytes(16));

    try {
        DB::transaction(function () use ($key) {
            DB::table('admin_setup_keys')->upsert(
                ['id' => 1, 'key_hash' => hash('sha256', $key)],
                ['id'],
                ['key_hash'],
            );

            if (User::query()->where('role', 'admin')->exists()) {
                throw ValidationException::withMessages(['admin' => 'Un compte administrateur existe déjà.']);
            }
        });
    } catch (ValidationException $exception) {
        $this->error($exception->getMessage());

        return 1;
    }

    $this->line($key);

    return 0;
})->purpose('Générer une clé de création du compte administrateur');

Artisan::command('admin:create', function () {
    if (User::query()->where('role', 'admin')->exists()) {
        $this->error('Un compte administrateur existe déjà.');

        return 1;
    }

    $key = $this->secret('Clé de création (32 caractères)');
    if ($key === null || ! preg_match('/\A[a-f0-9]{32}\z/', $key)) {
        $this->error('Clé de création invalide.');

        return 1;
    }

    $credentials = [
        'email' => $this->ask('Adresse e-mail de l’administrateur'),
        'password' => $this->secret('Mot de passe'),
        'password_confirmation' => $this->secret('Confirmer le mot de passe'),
    ];

    try {
        $validated = Validator::make($credentials, [
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'confirmed'],
        ])->validate();

        DB::transaction(function () use ($key, $validated) {
            $consumed = DB::table('admin_setup_keys')
                ->where('id', 1)
                ->where('key_hash', hash('sha256', $key))
                ->update(['key_hash' => null]);

            if ($consumed !== 1) {
                throw ValidationException::withMessages(['key' => 'Clé de création invalide ou déjà utilisée.']);
            }

            User::query()->forceCreate([
                'name' => 'Administrateur',
                'email' => $validated['email'],
                'password' => $validated['password'],
                'role' => 'admin',
            ]);
        });
    } catch (ValidationException $exception) {
        $this->error($exception->getMessage());

        return 1;
    }

    $this->info('Compte administrateur créé.');

    return 0;
})->purpose('Créer le compte administrateur avec une clé à usage unique');
