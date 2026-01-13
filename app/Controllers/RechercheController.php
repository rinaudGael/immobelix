<?php

namespace App\Controllers;

use App\Models\MaisonModel;
use CodeIgniter\Controller;

class RechercheController extends Controller
{
    public function search()
    {
        $search = $this->request->getGet('q'); // récupère ?q=paris+11+centre
        $maisonModel = new MaisonModel();

        $resultats = [];
        if (!empty($search)) {
            $resultats = $maisonModel->searchByKeywords($search);
        }

        return view('recherche_resultats', [
            'resultats' => $resultats,
            'search'    => $search
        ]);
    }
}
