<?php

declare(strict_types=1);

namespace App\Model;

use Hyperf\DbConnection\Model\Model;

/**
 * Modelo de Usuário
 *
 * @property int    $id
 * @property string $name
 * @property string $email
 * @property string $password
 * @property string $phone
 * @property bool   $active
 * @property string $created_at
 * @property string $updated_at
 */
class User extends Model
{
    protected ?string $table = 'users';

    protected string $primaryKey = 'id';

    /**
     * Campos preenchíveis em massa (mass assignment)
     */
    protected array $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'active',
    ];

    /**
     * Campos ocultos na serialização (nunca retorna a senha em JSON)
     */
    protected array $hidden = [
        'password',
    ];

    /**
     * Conversão de tipos
     */
    protected array $casts = [
        'id'         => 'integer',
        'active'     => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Hash da senha antes de salvar
     */
    public function setPasswordAttribute(string $value): void
    {
        $this->attributes['password'] = password_hash($value, PASSWORD_BCRYPT);
    }
}
