<?php

namespace App\Controllers;
use App\Models\Gympass;

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);


// require_once "vendor/autoload.php";
// require_once __DIR__ . '/vendor/autoload.php';
// require_once __DIR__ . '/../../vendor/autoload.php';
// require_once __DIR__ . '/../vendor/autoload.php';


class GymPassController{

    public function index() : array{
        return Gympass::getAll();
    }

    public function search() : array{

        $nev = $_GET["keres_nev"] ?? '';

        if (empty($nev)) {
            return ["hiba" => "nem adtál meg nevet"];
        }

        $valasz = Gympass::findByName($nev);
        if ($valasz == null) {
            return ["hiba" => "Nincs találat"];
        }

        return $valasz;

    }

    public function store() : array{
        $nev = $_GET["keres_nev"] ?? '';
        $tipus = $_GET["tipus"] ?? '';
        $lejarat_datum = $_GET["lejarat_datum"] ?? '';

        if (empty($nev) || empty($tipus) || empty($lejarat_datum)) {
            return ["statusz" => "mindegyik adatot meg kell adnod"];
        }

        if (strlen($nev) < 3) {
            return ["statusz" => "minimum 3 karakteres legyen a név"];
        }

        if (Gympass::findByName($nev) != null) {
            return ["statusz" => "ez a név már meglett adva"];
        }

        $sikeres_mentes = Gympass::save($nev, $tipus, $lejarat_datum);
        if ($sikeres_mentes == false) {
            return ["hiba" => "A mentésnél hiba történt"];
        }
        return ["statusz" => "sikeres mentés"];
    }
}

// $peldany1 = new GymPassController();
// print_r($peldany1->search());
// print_r($peldany1->store());
?>