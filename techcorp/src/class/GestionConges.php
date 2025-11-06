<?php


namespace App\class;
use Exception;
class ErreurJourCongesException extends Exception{};

interface Payable{
    function calculerSalaire();
}

trait GestionConges{
    private int $JourCongesRestant = 25;

    public function conges($nombreJours){
        if ($nombreJours>$this->JourCongesRestant){
            throw new ErreurJourCongesException("Le nombre de jours restant ne peut pas etre superieur au ombre de jours de conges restant");
        }
        return $this->JourCongesRestant-$nombreJours;
    }
}


