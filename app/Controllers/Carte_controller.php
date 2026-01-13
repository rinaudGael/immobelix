<?php
namespace App\Controllers;

use App\Models\MaisonModel;
use CodeIgniter\Controller;

class Carte_controller extends Controller {
    public function index() {
        $maisonModel = new MaisonModel();
        $allMaisons = $maisonModel->get_all(); // récupère toutes les maisons

        $perPage = 4;
        $page = $this->request->getVar('page') ;
        $offset = ($page - 1) * $perPage;

        $maisonsPage = array_slice($allMaisons, $offset, $perPage);
        $totalPages = ceil(count($allMaisons) / $perPage);

        return view('carte_view', [
            'maisons' => $maisonsPage,   // maisons à afficher sur la page actuelle
            'allMaisons' => $allMaisons, // pour la carte Leaflet
            'page' => $page,
            'totalPages' => $totalPages
        ]);
    }
}
