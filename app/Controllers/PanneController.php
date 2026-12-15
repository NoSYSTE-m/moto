<?php
namespace App\Controllers;

use App\Models\MotoModel;
use App\Models\StatModel;
use App\Models\PanneModel;

use Flight;

class PanneController{
    public function ajout_panne(){
        $model = new PanneModel(Flight::db());
        $id_moto = Flight::request()->data->moto;
        $date_debut = Flight::request()->data->date_debut;
        $date_fin = Flight::request()->data->date_fin;
        $model->save($id_moto, $date_debut, $date_fin);
        $this->get_allMoto();
    }
    public function get_allMoto(){
        $model_moto = new MotoModel(Flight::db());
        $moto = $model_moto->findAll();
        Flight::render('panne', ['motos' => $moto]);
    }
}