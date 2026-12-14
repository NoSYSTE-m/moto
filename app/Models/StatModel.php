<?php
namespace App\Models;

use PDO;

/** Utilisateurs en dur (démo uniquement). */
class StatModel
{
    public function __construct(private PDO $db) {}

    public function liste_moto(): ?array
    {
        $st = $this->db->prepare('SELECT a.jour as jour, m.immatriculation AS moto, l.nom AS livreur,
                                       SUM(t.distance_km * 2) AS km_effectues,
                                       SUM(tn.recette) AS montant_recette,
                                       SUM(tn.carburant) AS montant_carburant
                                FROM affectation a
                                JOIN moto m ON m.id = a.moto_id
                                JOIN livreur l ON l.id = a.livreur_id
                                LEFT JOIN tournee tn ON tn.affectation_id = a.id
                                LEFT JOIN trajet t ON t.id = tn.trajet_id
                                GROUP BY a.id
                                ORDER BY a.jour, m.immatriculation');
        $st->execute();
        return $st->fetchAll() ?: null;
    }
}


