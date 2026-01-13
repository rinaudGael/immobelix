<?php
namespace App\Models;

use CodeIgniter\Model;
class MaisonModel extends Model {
    protected $table = 'maisons';      // nom de ta table
    protected $primaryKey = 'id';      // clé primaire
    protected $allowedFields = ['titre','description','type','chambre','surface','adresse', 'latitude', 'longitude', 'statut','prix','photo',];

    public function get_all()
    {
        return $this->findAll(); // récupère toutes les lignes
    }
    public function getByType($type)
    {
        return $this->where('type', $type)->findAll();
    }

    public function getMaisonsAvendre()
    {
        return $this->where('type','Avendre')
                    ->findAll();
                    
    }

    /**
     * Recherche mot par mot
     */
    public function searchByKeywords(string $search)
    {
        $builder = $this->builder();
        $keywords = preg_split('/\s+/', trim($search));

        foreach ($keywords as $word) {
            $builder->groupStart()
                ->like('titre', $word)
                ->orLike('description', $word)
                ->orLike('chambre', $word)
                ->orLike('adresse', $word)
                ->orLike('statut', $word)
                ->orLike('prix', $word)
            ->groupEnd();
        }

        return $builder->get()->getResult();
    }
}
