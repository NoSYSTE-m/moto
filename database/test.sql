-- 1. Liste par jour des motos et du livreur
--    + km effectués, recette, carburant
--    (km = distance_km * 2 : aller + retour)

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


-- 2. Total du bénéfice par moto (recette - carburant)

SELECT m.immatriculation AS moto,
       COALESCE(SUM(tn.recette - tn.carburant), 0) AS benefice_total
FROM moto m
LEFT JOIN affectation a ON a.moto_id = m.id
LEFT JOIN tournee tn    ON tn.affectation_id = a.id
GROUP BY m.id
ORDER BY benefice_total DESC;

-- 3. Total du bénéfice par jour

SELECT a.jour,
       SUM(tn.recette - tn.carburant) AS benefice_total
FROM affectation a
JOIN tournee tn ON tn.affectation_id = a.id
GROUP BY a.jour
ORDER BY a.jour;


-- 4. Tournées les plus rentables par jour
--    (bénéfice = MAX du jour ; les ex aequo sont tous affichés)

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


-- 5. Motos disponibles à une date donnée
--    (changer la date ci-dessous)

SELECT m.id, m.immatriculation
FROM moto m
WHERE NOT EXISTS (
    SELECT 1
    FROM panne p
    WHERE p.moto_id = m.id
      AND '2026-12-01' >= p.date_debut
      AND '2026-12-01' <= COALESCE(p.date_fin, '9999-12-31')
);


-- 6. Taux de pannes par mois et par moto (en %)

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



-- avant modification
SELECT s.jour,
       l.nom AS livreur,
       m.immatriculation AS moto,
       s.versement,
       s.minimum,
       CASE WHEN s.versement >= s.minimum THEN s.pct_haut ELSE s.pct_bas END AS pct_applique,
       ROUND(s.versement * CASE WHEN s.versement >= s.minimum THEN s.pct_haut ELSE s.pct_bas END / 100) AS salaire
FROM v_salaire_base s
JOIN livreur l ON l.id = s.livreur_id
JOIN moto m ON m.id = s.moto_id
ORDER BY s.jour, l.nom;

-- APRÈS modification (mêmes lignes jusqu'au 03/12)
SELECT s.jour, l.nom AS livreur, m.immatriculation AS moto, s.versement, s.minimum,
       CASE WHEN s.versement >= s.minimum THEN s.pct_haut ELSE s.pct_bas END AS pct_applique,
       ROUND(s.versement * CASE WHEN s.versement >= s.minimum THEN s.pct_haut ELSE s.pct_bas END / 100) AS salaire
FROM v_salaire_base s
JOIN livreur l ON l.id = s.livreur_id
JOIN moto m ON m.id = s.moto_id
ORDER BY s.jour, l.nom;