# To-do du projet (binôme)

## Phase 1 : Base de données
- [x] Créer schema.sql
    - moto,
    - livreur,
    - trajet,
    - affectation,
    - tournee,
    - panne,
    - versement_minimum,
    - config_salaire

- [x] Créer app.sqlite à partir de schema.sql
- [x] Créer des données de test dans data.sql
- [x] Charger les données et vérifier avec quelques SELECT

## Phase 2 : Requêtes SQL (requetes.sql)
- [ ] Créer la requête 1 : liste par jour moto/livreur + km, recette, carburant
- [ ] Créer la requête 2 : bénéfice total par moto
- [ ] Créer la requête 3 : bénéfice total par jour
- [ ] Créer la requête 4 : tournées les plus rentables par jour
- [ ] Créer la requête 5 : motos disponibles à une date donnée
- [ ] Créer la requête 6 : taux de pannes par mois (%) par moto
- [ ] Créer la requête 7 : salaire journalier par livreur
- [ ] Tester chaque requête sur un petit exemple

## Phase 3 : Squelette Flight
- [ ] Installer Flight (composer require flightphp/core)
- [ ] Créer public/index.php
- [ ] Créer config.php et services.php (connexion PDO + PRAGMA foreign_keys = ON)
- [ ] Créer routes.php
- [ ] Créer le layout commun (header.php, footer.php)

## Phase 4 : Fonctionnalités
- [ ] Créer le module Tournée : TourneeModel, TourneeController, formulaire + liste
- [ ] Créer le module Stats : StatModel, StatController, vues bénéfice par moto, par jour, tournées rentables
- [ ] Créer le module Pannes : PanneModel, PanneController, formulaire, motos disponibles (champ date), taux par mois
- [ ] Créer le module Salaires : SalaireModel, SalaireController, vue salaire journalier
- [ ] Créer le module Config : ConfigModel, ConfigController, formulaire de modification des pourcentages (INSERT, jamais UPDATE)

## Phase 5 : Tests
- [ ] Modifier les pourcentages puis vérifier que les anciens salaires restent identiques
- [ ] Tester les contraintes (doublon d'affectation, date_fin < date_debut)
- [ ] Tester une panne sur deux mois, une journée sans tournée, une panne en cours (date_fin NULL)

## Phase 6 : Finalisation
- [ ] Commenter les requêtes et le code
- [ ] Préparer une courte démo
- [ ] Livrer le projet avec schema.sql, schema.sql, requetes.sql

## Répartition

| Personne A | Personne B |
|---|---|
| schema.sql + requêtes SQL | Squelette Flight + routes |
| Modèles (SQL dans PDO) | Contrôleurs + vues |
| Tests des calculs (salaire, pannes) | Formulaires + affichage |

fizarana:
    etu005026:
        -modeles
            -StatModel:
                fonction:
                    -liste_moto()
                    -total_benefice_moto()
                    -total_benefice_jouralier()
                    -tournes_rentable()
        -base
    etu004966:
        -controlleur
            -StatController
                fonctions:
                    -moto_livreur_jour()
                    -total_benefice_moto()
                    -total_benefice_jouralier()
                    -tournes_rentables_jour()
        -page
            -moto_livreur_jour.pho
            -total_benefice_moto.php
            -benefice_jour.php
            -tournes_rentables_jour.php
