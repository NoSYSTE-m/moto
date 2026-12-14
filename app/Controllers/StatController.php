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
        $model = new StatModel(Flight::db());
        Flight::render('total_benefice_moto', ['liste_all' => $model->total_benefice_moto()]);
    }

    public function total_benefice_journalier(){
        $model = new StatModel(Flight::db());;
        Flight::render('benefice_journalier', ['benefice_journalier' => $model->total_benefice_journalier()]);
    }

    public function tournees_rentables_jour(){
        $model = new StatModel(Flight::db());
        Flight::render('tournes_rentables_jour', ['rentables' => $model->tournees_rentables_jour()]);
    }

}
