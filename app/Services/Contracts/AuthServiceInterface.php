<?php

namespace App\Services\Contracts;

use App\Models\User;

interface AuthServiceInterface
{
    public function register(array $data): array;

    public function login(string $email, string $password): array;

    public function logout(User $user): void;

    public function attemptWebLogin(array $credentials): bool;

    public function registerWebUser(array $data): User;
}
