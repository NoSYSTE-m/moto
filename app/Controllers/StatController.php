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
        $model = new StatModel(Flight::db());
        Flight::render('benefice_journalier', ['benefice_journalier' => $model->total_benefice_journalier()]);
    }

    public function tournees_rentables_jour(){
        $model = new StatModel(Flight::db());
        Flight::render('tournes_rentables_jour', ['rentables' => $model->tournees_rentables_jour()]);
    }

    public function moto_dispo(){
        $model = new StatModel(Flight::db());
        $date = Flight::request()->data->date;
        $date = empty($date) ? "2026-12-01" : $date;
        Flight::render('moto_dispo', ['motos' => $model->moto_dispo($date)]);
    }

    public function salaire_journalier_livreur(){
        $model = new StatModel(Flight::db());
        $date = Flight::request()->data->date;
        Flight::render('salaire_journalier_livreur', ['salaire' => $model->salaire_journalier_livreur()]);
    }

    // function normaliserDate(?string $date, string $defaut = ''): string {
    //     $fallback = $defaut !== '' ? $defaut : date('Y-m-d');
    
    //     if ($date === null || trim($date) === '') {
    //         return $fallback;
    //     }
    
    //     $dt = DateTimeImmutable::createFromFormat('Y-m-d', trim($date));
    //     if ($dt === false || $dt->format('Y-m-d') !== trim($date)) {
    //         return $fallback;
    //     }
    
    //     return $dt->format('Y-m-d');
    // }
}
