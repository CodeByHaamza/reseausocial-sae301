<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

/** Ce que partagent les modèles : la connexion et l'exécution des requêtes préparées. */
abstract class Model
{
    protected function run(string $sql, array $values = []): PDOStatement
    {
        $statement = Database::getConnection()->prepare($sql);
        foreach (array_values($values) as $i => $value) {
            $statement->bindValue($i + 1, $value, match (true) {
                is_int($value)  => PDO::PARAM_INT,
                $value === null => PDO::PARAM_NULL,
                default         => PDO::PARAM_STR,
            });
        }
        $statement->execute();
        return $statement;
    }

    protected function row(string $sql, array $values = []): ?array
    {
        return $this->run($sql, $values)->fetch() ?: null;
    }

    protected function rows(string $sql, array $values = []): array
    {
        return $this->run($sql, $values)->fetchAll();
    }

    /** Compare un mot de passe, et convertit au passage les anciennes empreintes SHA-256. */
    protected function checkPassword(array $account, string $password, string $table, string $key): bool
    {
        $stored = (string) $account['password'];
        if (password_get_info($stored)['algo'] !== null) {
            return password_verify($password, $stored);
        }
        if (!hash_equals($stored, hash('sha256', $password))) {
            return false;
        }
        $this->run("UPDATE $table SET password = ? WHERE $key = ?", [password_hash($password, PASSWORD_DEFAULT), $account[$key]]);
        return true;
    }
}
