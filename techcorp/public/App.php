<?php

require_once "../vendor/autoload.php";



use App\class\Manager;


$manager= new Manager("alice", 1000,100);
echo $manager-> calculerSalaire();