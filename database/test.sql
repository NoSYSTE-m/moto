<<<<<<< Updated upstream
sqlite3 -header -column app.sqlite
SELECT a.jour as jour, m.immatriculation AS moto, l.nom AS livreur,
       SUM(t.distance_km * 2) AS km_effectues,
       SUM(tn.recette) AS montant_recette,
       SUM(tn.carburant) AS montant_carburant
=======
.headers on
.mode column

-- =====================================================
-- VUES pour le salaire (supprimées puis recréées
-- pour pouvoir relancer le fichier sans erreur)
-- =====================================================
DROP VIEW IF EXISTS v_salaire_jour;
DROP VIEW IF EXISTS v_versement_jour;

-- Versement du jour = total des recettes de la moto pour la journée
CREATE VIEW v_versement_jour AS
SELECT a.id AS affectation_id,
       a.jour,
       a.moto_id,
       a.livreur_id,
       COALESCE(SUM(tn.recette), 0) AS versement
>>>>>>> Stashed changes
FROM affectation a
LEFT JOIN tournee tn ON tn.affectation_id = a.id
GROUP BY a.id;

-- Versement + minimum et pourcentages en vigueur CE JOUR-LÀ
-- (dernière ligne dont date_effet <= jour, donc l'historique reste correct)
CREATE VIEW v_salaire_jour AS
SELECT v.jour,
       v.moto_id,
       v.livreur_id,
       v.versement,
       (SELECT vm.montant
        FROM versement_minimum vm
        WHERE vm.moto_id = v.moto_id AND vm.date_effet <= v.jour
        ORDER BY vm.date_effet DESC, vm.id DESC
        LIMIT 1) AS versement_min,
       (SELECT c.pct_haut
        FROM config_salaire c
        WHERE c.date_effet <= v.jour
        ORDER BY c.date_effet DESC, c.id DESC
        LIMIT 1) AS pct_haut,
       (SELECT c.pct_bas
        FROM config_salaire c
        WHERE c.date_effet <= v.jour
        ORDER BY c.date_effet DESC, c.id DESC
        LIMIT 1) AS pct_bas
FROM v_versement_jour v;

-- =====================================================
-- 1. Liste par jour des motos et du livreur
--    + km effectués, recette, carburant
--    (km = distance_km * 2 : aller + retour)
-- =====================================================
SELECT a.jour,
       m.immatriculation AS moto,
       l.nom AS livreur,
       COALESCE(SUM(t.distance_km * 2), 0) AS km_effectues,
       COALESCE(SUM(tn.recette), 0)        AS montant_recette,
       COALESCE(SUM(tn.carburant), 0)      AS montant_carburant
FROM affectation a
JOIN moto m    ON m.id = a.moto_id
JOIN livreur l ON l.id = a.livreur_id
LEFT JOIN tournee tn ON tn.affectation_id = a.id
LEFT JOIN trajet t   ON t.id = tn.trajet_id
GROUP BY a.id
ORDER BY a.jour, m.immatriculation;

-- =====================================================
-- 2. Total du bénéfice par moto (recette - carburant)
-- =====================================================
SELECT m.immatriculation AS moto,
       COALESCE(SUM(tn.recette - tn.carburant), 0) AS benefice_total
FROM moto m
LEFT JOIN affectation a ON a.moto_id = m.id
LEFT JOIN tournee tn    ON tn.affectation_id = a.id
GROUP BY m.id
ORDER BY benefice_total DESC;

-- =====================================================
-- 3. Total du bénéfice par jour
-- =====================================================
SELECT a.jour,
       SUM(tn.recette - tn.carburant) AS benefice_total
FROM affectation a
JOIN tournee tn ON tn.affectation_id = a.id
GROUP BY a.jour
ORDER BY a.jour;

-- =====================================================
-- 4. Tournées les plus rentables par jour
--    (bénéfice = MAX du jour ; les ex aequo sont tous affichés)
-- =====================================================
SELECT a.jour,
       tn.id AS tournee_id,
       m.immatriculation AS moto,
       l.nom AS livreur,
       tr.depot,
       tr.zone,
       tn.recette,
       tn.carburant,
       tn.recette - tn.carburant AS benefice
FROM tournee tn
JOIN affectation a ON a.id = tn.affectation_id
JOIN moto m        ON m.id = a.moto_id
JOIN livreur l     ON l.id = a.livreur_id
JOIN trajet tr     ON tr.id = tn.trajet_id
WHERE tn.recette - tn.carburant = (
    SELECT MAX(t2.recette - t2.carburant)
    FROM tournee t2
    JOIN affectation a2 ON a2.id = t2.affectation_id
    WHERE a2.jour = a.jour
)
ORDER BY a.jour;

-- =====================================================
-- 5. Motos disponibles à une date donnée
--    (changer la date ci-dessous)
-- =====================================================
SELECT m.id, m.immatriculation
FROM moto m
WHERE NOT EXISTS (
    SELECT 1
    FROM panne p
    WHERE p.moto_id = m.id
      AND '2026-12-01' >= p.date_debut
      AND '2026-12-01' <= COALESCE(p.date_fin, '9999-12-31')
);

SELECT * FROM moto m 
WHERE NOT EXISTS (
    SELECT 1
    FROM tournee p
    JOIN affectation a on a.id=p.affectation_id
    WHERE a.moto_id = m.id
      AND '2026-12-01' >= p.date_debut
      AND '2026-12-01' <= COALESCE(p.date_fin, '9999-12-31')
) 
AND NOT EXISTS (
    SELECT 1
    FROM panne p
    WHERE p.moto_id = m.id
      AND '2026-12-01' >= p.date_debut
      AND '2026-12-01' <= COALESCE(p.date_fin, '9999-12-31')
);

SELECT m.*
FROM moto m
WHERE NOT EXISTS (
    SELECT 1
    FROM tournee t
    JOIN affectation a ON a.id = t.affectation_id
    WHERE a.moto_id = m.id
      AND date(t.date_debut) <= ?
      AND date(t.date_fin) >= ?
)
AND NOT EXISTS (
    SELECT 1
    FROM panne p
    WHERE p.moto_id = m.id
      AND p.date_debut <= ?
      AND COALESCE(p.date_fin, '9999-12-31') >= ?
)
ORDER BY m.immatriculation;
-- =====================================================
-- 6. Taux de pannes par mois et par moto (en %)
--    1 moto doit travailler 25 jours par mois
--
--    Jours de panne dans un mois =
--      (plus petite date entre fin de panne et fin du mois)
--    - (plus grande date entre début de panne et début du mois)
--    + 1
--
--    Panne en cours (date_fin NULL) : comptée jusqu'à aujourd'hui.
--    Mois à afficher : à adapter dans la liste ci-dessous.
-- =====================================================
SELECT mo.mois,
       m.immatriculation AS moto,
       SUM(julianday(MIN(COALESCE(p.date_fin, date('now')),
                         date(mo.mois || '-01', '+1 month', '-1 day')))
         - julianday(MAX(p.date_debut, mo.mois || '-01'))
         + 1) AS jours_en_panne,
       ROUND(SUM(julianday(MIN(COALESCE(p.date_fin, date('now')),
                               date(mo.mois || '-01', '+1 month', '-1 day')))
               - julianday(MAX(p.date_debut, mo.mois || '-01'))
               + 1) * 100.0 / 25, 2) AS taux_panne_pct
FROM (SELECT '2026-11' AS mois
      UNION SELECT '2026-12') mo
JOIN panne p
  ON p.date_debut <= date(mo.mois || '-01', '+1 month', '-1 day')
 AND COALESCE(p.date_fin, date('now')) >= mo.mois || '-01'
JOIN moto m ON m.id = p.moto_id
GROUP BY mo.mois, p.moto_id
ORDER BY mo.mois, m.immatriculation;

-- =====================================================
-- 7. Salaire journalier de chaque livreur
--    25 % (pct_haut) si versement >= minimum, sinon 8 % (pct_bas)
-- =====================================================
SELECT s.jour,
       l.nom AS livreur,
       m.immatriculation AS moto,
       s.versement,
       s.versement_min,
       CASE WHEN s.versement >= s.versement_min
            THEN s.pct_haut ELSE s.pct_bas END AS pct_applique,
       ROUND(s.versement *
             CASE WHEN s.versement >= s.versement_min
                  THEN s.pct_haut ELSE s.pct_bas END / 100.0) AS salaire
FROM v_salaire_jour s
JOIN livreur l ON l.id = s.livreur_id
JOIN moto m    ON m.id = s.moto_id
ORDER BY s.jour, l.nom;