<?php

use Exception;
class ErreurJourCongesException extends Exception{};


trait GestionConges{
    private int $JourCongesRestant = 25;

    public function conges($nombreJours){
        if ($nombreJours>$this->JourCongesRestant){
            throw new ErreurJourCongesException("Le nombre de jours restant ne peut pas etre superieur au ombre de jours de conges restant");
        }
        return $this->JourCongesRestant-$nombreJours;
    }
}