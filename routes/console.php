<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Models\User;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('cargotrace:assign-role {email} {role : admin, operator, or customer}', function (string $email, string $role) {
    if (! in_array($role, ['admin', 'operator', 'customer'], true)) {
        $this->error('Role harus admin, operator, atau customer.');

        return self::FAILURE;
    }

    $user = User::where('email', $email)->first();

    if (! $user) {
        $this->error("Akun dengan email {$email} tidak ditemukan. Daftarkan akun tersebut terlebih dahulu.");

        return self::FAILURE;
    }

    $user->forceFill(['role' => $role])->save();
    $this->info("Peran {$role} berhasil diberikan kepada {$user->name} ({$user->email}).");

    return self::SUCCESS;
})->purpose('Mengatur peran akun CargoTrace dari terminal lokal');
