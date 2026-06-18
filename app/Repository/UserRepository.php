<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\User;
use Hyperf\DbConnection\Db;

class UserRepository
{
    /**
     * Retorna todos os usuários (paginado).
     *
     * @return \Hyperf\Paginator\LengthAwarePaginator
     */
    public function all(int $perPage = 15): mixed
    {
        return User::query()
            ->orderBy('id', 'asc')
            ->paginate($perPage);
    }

    /**
     * Busca um usuário pelo ID.
     */
    public function findById(int $id): ?User
    {
        return User::query()->find($id);
    }

    /**
     * Busca um usuário pelo e-mail.
     */
    public function findByEmail(string $email): ?User
    {
        return User::query()->where('email', $email)->first();
    }

    /**
     * Cria um novo usuário.
     */
    public function create(array $data): User
    {
        return User::query()->create($data);
    }

    /**
     * Atualiza um usuário existente.
     */
    public function update(int $id, array $data): ?User
    {
        $user = $this->findById($id);

        if (! $user) {
            return null;
        }

        $user->fill($data);
        $user->save();

        return $user->fresh();
    }

    /**
     * Remove um usuário pelo ID.
     */
    public function delete(int $id): bool
    {
        $user = $this->findById($id);

        if (! $user) {
            return false;
        }

        return (bool) $user->delete();
    }

    /**
     * Verifica se o e-mail já existe (exceto para o próprio usuário em updates).
     */
    public function emailExists(string $email, ?int $excludeId = null): bool
    {
        $query = User::query()->where('email', $email);

        if ($excludeId !== null) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->exists();
    }
}
