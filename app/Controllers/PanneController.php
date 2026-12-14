<?php
namespace App\Controllers;

use App\Models\StatModel;
use Flight;

class PanneController{
    public function ajout_panne(){
        $model = new StatModel(Flight::db());
        Flight::render('moto_livreur_jour', ['liste_all' => $model->liste_moto()]);
    }
    public function get_allMoto(){
        $model = new PanneModel(Flight::db());
        Flight::render('moto_livreur_jour', ['liste_all' => $model->liste_moto()]);
    }
}