<?php
namespace App\Controllers;

use App\Models\MaisonModel;
use CodeIgniter\Controller;

class CaracteristiqueController extends Controller {
    public function caracteristique() {
        $maisonModel = new MaisonModel();
        $allMaisons = $maisonModel->findAll(); // récupère toutes les maisons

        return view('maisonCaracteristique', [
            'allMaisons' => $allMaisons 
        ]);
    }
    public function uniqueCaracteristique($id)
    {
        $maisonModel = new MaisonModel();
        $maison = $maisonModel->find($id); // récupère 1 seule maison

        if (!$maison) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Maison introuvable");
        }

        return view('maisonCaracteristique', [
            'maison' => $maison
        ]);
    }
    public function retour()
    {
        return view('carte_view');
    }

}