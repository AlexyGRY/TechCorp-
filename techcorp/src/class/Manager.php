<?php

namespace App\class;

use App\class\Employe;


class Manager extends Employe {

    

  
     function __construct(private int $bonus)
    {
        parent::__construct();
        
    }
        
   public function calculerSalaire(){
        return $this->salaireBase + $this->bonus;
   
}
}