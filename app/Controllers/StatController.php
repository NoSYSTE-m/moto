<?php
namespace App\Controllers;

use App\Models\EtudiantModel;
use Flight;

class StatController{
    public function moto_livreur_jour(){
            $model = null;
            Flight::render('liste_moto_livreur', ['liste_all' => $model->findAll()]);
        }
        
        public function total_benefice_moto(){
            $model = null;
            Flight::render('liste_moto_livreur', ['benefice_moto' => $model->motot_total()]);
        }
    
        public function benefice_jour(){
            $model = null;
            Flight::render('liste_moto_livreur', ['benefice_jour' => $model->benefice_jour()]);
        }
    
        public function tourne_rentable_jour(){
            $model = null;
            Flight::render('liste_moto_livreur', ['rentable' => $model->rentable()]);
        }

}
