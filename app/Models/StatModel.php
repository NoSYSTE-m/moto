<?php
namespace App\Models;

use PDO;

/** Utilisateurs en dur (démo uniquement). */
class StatModel
{
    public function __construct(private PDO $db) {}

    public function liste_moto(): ?array
    {
        $st = $this->db->prepare('SELECT a.jour as jour, m.immatriculation as moto, l.nom as livreur,
                                       SUM(t.distance_km * 2) as km_effectues,
                                       SUM(tn.recette) as montant_recette,
                                       SUM(tn.carburant) as montant_carburant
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

    public function total_benefice_moto(): ?array {
        $stm = $this->db->prepare('
                                        SELECT m.immatriculation as moto,
                                            COALESCE(SUM(tn.recette - tn.carburant), 0) as benefice_total
                                        FROM moto m
                                        LEFT JOIN affectation a ON a.moto_id = m.id
                                        LEFT JOIN tournee tn    ON tn.affectation_id = a.id
                                        GROUP BY m.id
                                        ORDER BY benefice_total DESC
                                    ');
        $stm->execute();

        return $stm->fetchAll() ?: null;
    }


    public function total_benefice_journalier(): ?array {
        $stm = $this->db->prepare('
                                    SELECT a.jour as jour,
                                    SUM(tn.recette - tn.carburant) as benefice_total
                                FROM affectation a
                                JOIN tournee tn ON tn.affectation_id = a.id
                                GROUP BY a.jour
                                ORDER BY a.jour;
                                ');
        $stm->execute();

        return $stm->fetchAll() ?: null;
    }

    public function tournees_rentables_jour(): ?array {
        $stm = $this->db->prepare('
                                    SELECT a.jour as jour,
                                        tn.id as tournee_id,
                                        m.immatriculation as moto,
                                        l.nom as livreur,
                                        tr.depot as depot,
                                        tr.zone as zone,
                                        tn.recette as recette,
                                        tn.carburant as carburant,
                                        tn.recette - tn.carburant as benefice
                                    FROM tournee tn
                                    JOIN affectation a ON a.id = tn.affectation_id
                                    JOIN moto m        ON m.id = a.moto_id
                                    JOIN livreur l     ON l.id = a.livreur_id
                                    JOIN trajet tr     ON tr.id = tn.trajet_id
                                    WHERE (tn.recette - tn.carburant) = (
                                        SELECT MAX(t2.recette - t2.carburant)
                                        FROM tournee t2
                                        JOIN affectation a2 ON a2.id = t2.affectation_id
                                        WHERE a2.jour = a.jour
                                    )
                                    ORDER BY a.jour;
                                ');
        $stm->execute();

        return $stm->fetchAll() ?: null;
    }
/*
SELECT m.id as id,
        m.immatriculation as numero
FROM moto m
WHERE NOT EXISTS (
    SELECT 1
    FROM panne p
    JOIN tournee t on p.id = t.tournee_id
    WHERE p.moto_id = m.id
      AND '2026-12-01' >= p.date_debut
      AND '2026-12-01' <= COALESCE(p.date_fin, '9999-12-31')
      AND p.id not in ( select id from tournee)
);
*/

    public function moto_dispo(string $date): ?array {
        $result = null;
        $stm = $this->db->prepare("SELECT * FROM moto m 
                                    WHERE NOT EXISTS (
                                        SELECT 1
                                        FROM tournee t
                                        JOIN affectation a on a.id=t.affectation_id
                                        WHERE a.moto_id = m.id
                                          AND ? >= t.date_debut
                                          AND ? <= COALESCE(t.date_fin, '9999-12-31')
                                    ) 
                                    AND NOT EXISTS (
                                        SELECT 1
                                        FROM panne p
                                        WHERE p.moto_id = m.id
                                          AND ? >= p.date_debut
                                          AND ? <= COALESCE(p.date_fin, '9999-12-31')
                                    )");
        $stm->execute([$date, $date, $date, $date]);
        $result = $stm->fetchAll() ?: null;
        return $result;
    }

    public function salaire_journalier_livreur(): ?array {
        $result = null;
        $stm = $this->db->prepare("SELECT s.jour as jour
                                        l.nom AS livreur,
                                        m.immatriculation AS moto,
                                        s.versement as versement,
                                        s.minimum,
                                        CASE WHEN s.versement >= s.minimum
                                            THEN s.pct_haut
                                            ELSE s.pct_bas 
                                            END AS pct_applique,
                                        ROUND(s.versement * CASE WHEN s.versement >= s.minimum THEN s.pct_haut ELSE s.pct_bas END / 100) AS salaire
                                    FROM v_salaire_base s
                                    JOIN livreur l ON l.id = s.livreur_id
                                    JOIN moto m ON m.id = s.moto_id
                                    ORDER BY s.jour, l.nom;
                                    ");
        $stm->execute();
        $result = $stm->fetchAll() ?: null;
        return $result;
    }
}


