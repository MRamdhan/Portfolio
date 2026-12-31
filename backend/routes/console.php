<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;

Artisan::command('portfolio:admin', function () {
    $email = $this->ask('Email admin');
    $password = $this->secret('Password (minimal 12 karakter)');
    validator(compact('email', 'password'), [
        'email' => 'required|email|max:255|unique:users',
        'password' => 'required|string|min:12|max:72',
    ])->validate();
    $user = new User(compact('email', 'password') + ['name' => 'Admin']);
    $user->is_admin = true;
    $user->save();
    $this->info('Admin berhasil dibuat.');
})->purpose('Buat admin portofolio');
