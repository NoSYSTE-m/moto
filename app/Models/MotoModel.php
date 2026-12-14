<?php
namespace App\Models;

use PDO;

/** Utilisateurs en dur (démo uniquement). */
class MotoModel{
    public function __construct(private PDO $db) {}

    public function findAll(): ?array
    {
        $st = $this->db->prepare('SELECT * FROM moto');
        $st->execute();
        return $st->fetchAll() ?: null;
    }

}