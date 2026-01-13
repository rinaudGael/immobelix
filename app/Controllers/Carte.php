<?php

namespace App\Controllers;
use CodeIgniter\Controller;
use App\Models\BienModel;

class Carte extends Controller
{
    public function index()
    {
        $model = new BienModel();
        $data['biens'] = $model->findAll(); // récupère tous les biens
        return view('carte', $data);
    }
}
