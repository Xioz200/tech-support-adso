<?php
namespace App\Policies;
use App\Models\OrdenSoporte;
use App\Models\User;
class OrdenSoportePolicy
{
    public function before(User $user, string $ability): ?bool
    {
        return $user->isAdmin() ? true : null;
    }
    public function viewAny(User $user): bool { return in_array($user->role, ['instructor','aprendiz'], true); }
    public function view(User $user, OrdenSoporte $orden): bool { return in_array($user->role, ['instructor','aprendiz'], true); }
    public function create(User $user): bool { return $user->isInstructor(); }
    public function update(User $user, OrdenSoporte $orden): bool { return $user->isInstructor(); }
    public function delete(User $user, OrdenSoporte $orden): bool { return false; }
}
