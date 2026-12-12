<?php
namespace App\Models;

use PDO;

/** Utilisateurs en dur (démo uniquement). */
class UserModel
{
    private const USERS = [
        'admin' => 'admin123',
    ];

    public function authenticate(string $login, string $password): bool
    {
        return isset(self::USERS[$login])
            && hash_equals(self::USERS[$login], $password);
    }

    // public function findUser(string $login, string $password){
    //     $result = $this->db->prepare('SELECT * FROM ');
    // }
}
