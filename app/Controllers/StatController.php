<?php
namespace App\Controllers;

use App\Models\StatModel;
use Flight;

class StatController{
    public function moto_livreur_jour(){
            $model = new StatModel(Flight::db());
            Flight::render('moto_livreur_jour', ['liste_all' => $model->liste_moto()]);
        }
        
    public function total_benefice_moto(){
        $model = null;
        Flight::render('total_benefice_moto', ['benefice_moto' => $model->total_benefice_moto()]);
    }

    public function benefice_jour(){
        $model = null;
        Flight::render('benefice_jour', ['benefice_jour' => $model->total_benefice_jouralier()]);
    }

    public function tourne_rentable_jour(){
        $model = null;
        Flight::render('tourne_rentable_jour', ['rentable' => $model->tournes_rentable()]);
    }

}
