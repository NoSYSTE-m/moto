<?php
namespace App\Models;

use PDO;

/** Utilisateurs en dur (démo uniquement). */
class StatModel
{
    public function __construct(private PDO $db) {}

    public function save($id_moto, string $date_debut, string $date_fin): ?bool
    {
        $st = $this->db->prepare('SELECT *');
        $st->execute();
        return $st->fetch() ?: null;
    }
}