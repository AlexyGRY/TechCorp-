<?php

namespace App\class;

use App\class\Employe;


class Commercial extends Employe{

    

    public function __construct(private float $ventesRealisees, private int $tauxCommission)
    {
        parent::__construct();

    
    }

        function calculerSalaire()
    {
        return $this->salaireBase + ($this->ventesRealisees * $this->tauxCommission/100);
    }

    
}