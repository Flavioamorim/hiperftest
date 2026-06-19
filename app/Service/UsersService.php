<?php

declare(strict_types=1);

namespace App\Service;

use App\Model\User;
use App\Repository\UserRepository;
use Hyperf\Di\Annotation\Inject;

class UsersService
{
    #[Inject]
    protected UserRepository $userRepository;

    /**
     * Lista todos os usuários com paginação.
     */
    public function listAll(int $perPage = 15): mixed
    {
        return $this->userRepository->all($perPage);
    }

    /**
     * Busca um usuário por ID.
     *
     * @throws \RuntimeException se não encontrado
     */
    public function findById(int $id): User
    {
        $user = $this->userRepository->findById($id);

        if (! $user) {
            throw new \RuntimeException("Usuário com ID {$id} não encontrado.", 404);
        }

        return $user;
    }

    /**
     * Cria um novo usuário.
     *
     * @throws \RuntimeException se e-mail já existe
     */
    public function create(array $data): User
    {
        $this->validateEmailUnique($data['email']);

        return $this->userRepository->create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => $data['password'],
            'phone'    => $data['phone'] ?? null,
            'active'   => $data['active'] ?? true,
        ]);
    }

    /**
     * Atualiza os dados de um usuário existente.
     *
     * @throws \RuntimeException se não encontrado ou e-mail duplicado
     */
    public function update(int $id, array $data): User
    {
        // Garante que o usuário existe
        $this->findById($id);

        // Valida e-mail único (exceto para o próprio usuário)
        if (isset($data['email'])) {
            $this->validateEmailUnique($data['email'], $id);
        }

        $updateData = array_filter([
            'name'   => $data['name']   ?? null,
            'email'  => $data['email']  ?? null,
            'phone'  => $data['phone']  ?? null,
            'active' => $data['active'] ?? null,
        ], fn ($v) => $v !== null);

        // Senha é tratada separadamente para evitar sobreescrever com null
        if (! empty($data['password'])) {
            $updateData['password'] = $data['password'];
        }

        $updated = $this->userRepository->update($id, $updateData);

        if (! $updated) {
            throw new \RuntimeException("Falha ao atualizar usuário com ID {$id}.", 500);
        }

        return $updated;
    }

    /**
     * Remove um usuário.
     *
     * @throws \RuntimeException se não encontrado
     */
    public function delete(int $id): void
    {
        // Garante que existe
        $this->findById($id);

        $deleted = $this->userRepository->delete($id);

        if (! $deleted) {
            throw new \RuntimeException("Falha ao deletar usuário com ID {$id}.", 500);
        }
    }

    /**
     * Valida que o e-mail não está em uso.
     *
     * @throws \RuntimeException
     */
    private function validateEmailUnique(string $email, ?int $excludeId = null): void
    {
        if ($this->userRepository->emailExists($email, $excludeId)) {
            throw new \RuntimeException("O e-mail '{$email}' já está em uso...", 422);
        }
    }
}
