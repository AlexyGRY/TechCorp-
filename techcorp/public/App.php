<?php

require_once "../src/class/Manager.php";


use App\class\Employe;
use App\class\Manager;


$manager= new Manager("alice", 1000,100);
echo $manager-> calculerSalaire();