-- sqlite3 database/app.sqlite;

PRAGMA foreign_keys = ON;

CREATE TABLE moto (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    immatriculation TEXT NOT NULL UNIQUE
);

CREATE TABLE livreur (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL
);

CREATE TABLE trajet (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    depot TEXT NOT NULL,
    zone TEXT NOT NULL,
    distance_km REAL NOT NULL CHECK (distance_km > 0),
    UNIQUE (depot, zone)
);

CREATE TABLE affectation (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    jour TEXT NOT NULL,                        -- 'YYYY-MM-DD'
    moto_id INTEGER NOT NULL REFERENCES moto(id),
    livreur_id INTEGER NOT NULL REFERENCES livreur(id),
    UNIQUE (jour, moto_id),
    UNIQUE (jour, livreur_id)
);

CREATE TABLE tournee (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    affectation_id INTEGER NOT NULL REFERENCES affectation(id),
    trajet_id INTEGER NOT NULL REFERENCES trajet(id),
    date_debut TEXT NOT NULL,                  -- 'YYYY-MM-DD HH:MM'
    date_fin TEXT NOT NULL,
    recette INTEGER NOT NULL CHECK (recette >= 0),
    carburant INTEGER NOT NULL CHECK (carburant >= 0),
    CHECK (date_fin > date_debut)
);

CREATE TABLE panne (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    moto_id INTEGER NOT NULL REFERENCES moto(id),
    date_debut TEXT NOT NULL,                  -- 'YYYY-MM-DD'
    date_fin TEXT,                             -- NULL = panne en cours
    CHECK (date_fin IS NULL OR date_fin >= date_debut)
);

CREATE TABLE versement_minimum (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    moto_id INTEGER NOT NULL REFERENCES moto(id),
    montant INTEGER NOT NULL CHECK (montant >= 0),
    date_effet TEXT NOT NULL
);

CREATE TABLE config_salaire (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    pct_haut REAL NOT NULL,                    -- ex: 25
    pct_bas REAL NOT NULL,                     -- ex: 8
    date_effet TEXT NOT NULL
);
-- pct: pourcentage du salaire du livreur


-- Vue 1 : versement de chaque moto, chaque jour
CREATE VIEW v_versement AS
SELECT a.id AS affectation_id,
       a.jour,
       a.moto_id,
       a.livreur_id,
       SUM(t.recette) AS versement
FROM affectation a
JOIN tournee t ON t.affectation_id = a.id
GROUP BY a.id;

-- Vue 2 : versement + minimum et pourcentages en vigueur CE JOUR-LÀ
CREATE VIEW v_salaire_base AS
SELECT v.jour,
       v.moto_id,
       v.livreur_id,
       v.versement,
       (SELECT montant FROM versement_minimum
        WHERE moto_id = v.moto_id AND date_effet <= v.jour
        ORDER BY date_effet DESC LIMIT 1) AS minimum,
       (SELECT pct_haut FROM config_salaire
        WHERE date_effet <= v.jour
        ORDER BY date_effet DESC LIMIT 1) AS pct_haut,
       (SELECT pct_bas FROM config_salaire
        WHERE date_effet <= v.jour
        ORDER BY date_effet DESC LIMIT 1) AS pct_bas
FROM v_versement v;
