<?php

namespace App\class;
use App\class\Payable;

abstract class Employe implements Payable{
    
    protected string $identifiant;
    protected static int $nombreEmployes=0;
    
    public function __construct(protected string $nom,protected float $salaireBase)
    {
            self::$nombreEmployes ++;
            $num = str_pad(self::$nombreEmployes, 3, "0", STR_PAD_LEFT);
            echo self::$identifiant . $num;

            
            
        
    }


}