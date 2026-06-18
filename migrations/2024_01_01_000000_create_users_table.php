<?php

declare(strict_types=1);

use Hyperf\Database\Schema\Schema;
use Hyperf\Database\Schema\Blueprint;
use Hyperf\Database\Migrations\Migration;

class CreateUsersTable extends Migration
{
    /**
     * Cria a tabela users.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name', 100)->comment('Nome completo do usuário');
            $table->string('email', 150)->unique()->comment('E-mail (único)');
            $table->string('password')->comment('Senha em hash bcrypt');
            $table->string('phone', 20)->nullable()->comment('Telefone');
            $table->boolean('active')->default(true)->comment('Usuário ativo?');
            $table->timestamps(); // created_at e updated_at
        });
    }

    /**
     * Reverte a migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
}
