<?php

declare(strict_types=1);

require_once __DIR__ . '/Model.php';

class Admin extends Model
{
    public function verifyLogin(string $email, string $password): ?array
    {
        $admin = $this->row('SELECT * FROM admins WHERE email = ?', [$email]);
        return $admin && $this->checkPassword($admin, $password, 'admins', 'id_admin') ? $admin : null;
    }
}
