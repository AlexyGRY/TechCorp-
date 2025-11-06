<?php

namespace App\class;




class Manager extends Employe {

    

  
     function __construct(private int $bonus)
    {
        parent::__construct();
        
    }
        
   public function calculerSalaire(){
        return $this->salaireBase + $this->bonus;
   
}
}