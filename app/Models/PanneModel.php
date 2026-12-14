<?php
namespace App\Models;

use PDO;

/** Utilisateurs en dur (démo uniquement). */
class PanneModel
{
    public function __construct(private PDO $db) {}

    public function save($id_moto, string $date_debut, string $date_fin): ?bool
    {
        $st = $this->db->prepare("INSERT INTO panne (moto_id, date_debut, date_fin) VALUES
        (?, ?, ?)");
        $st->execute([$id_moto, $date_debut, $date_fin]);
        return $this->db->lastInsertId();
    }
}