<?php
namespace App\Controllers;

use App\Models\EtudiantModel;
use Flight;

class EtudiantController
{
    public function index(): void
    {
        $model = new EtudiantModel(Flight::db());
        Flight::render('liste', ['etudiants' => $model->findAll()]);
    }

    // Flight transmet les paramètres d'URL sous forme de chaîne
    public function show(string $id): void
    {
        $model = new EtudiantModel(Flight::db());
        $etudiant = $model->find((int) $id);
        if ($etudiant === null) {
            Flight::notFound();
            return;
        }
        Flight::render('fiche', ['e' => $etudiant]);
    }
    public function insertion(){
        $data = Flight::request()->data;
        $nom = (string) $data->nom;
        $prenom = (string) $data->prenom;
        $mail = (string) $data->email;
        $promo = (string) $data->promo;

        $model = new EtudiantModel(Flight::db());
        $retour = $model->inserer($nom,$prenom, $mail, $promo);
        if (!$retour) {
            
            Flight::notFound();
            return;
        }
    }
}
