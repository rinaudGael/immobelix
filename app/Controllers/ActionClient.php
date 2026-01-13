<?php
namespace App\Controllers;

use App\Models\MaisonModel;
use CodeIgniter\Controller;

class ActionClient extends Controller {
    public function index() {
    $maisonModel = new MaisonModel();
    
    $biens = $maisonModel->getMaisonsAvendre(); // tableau d'objets ou d'array
     dd($biens); // Affiche le contenu et stoppe l’exécution
    
    return view('actionClient', ['biens' => $biens]);
}

    public function actionClients($type = null)
    {
        return view('actionClient',['type' => $type]);
    }
}
