<?php
namespace App\Models;

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);


// require_once "vendor/autoload.php";
// require_once __DIR__ . '/vendor/autoload.php';
// require_once __DIR__ . '/../../vendor/autoload.php';
// require_once __DIR__ . '/../vendor/autoload.php';

//ő kommunikál az adatbázissal


class Gympass{

    private static function getDB() : Database {
        return new Database();
    }

    public static function getAll() : array {
        return self::getDB()->query("SELECT nev, tipus, lejarat_datum FROM gym_passes"); //tömb

    }

    public static function findByName(string $nev) : ?array{
        $sql = "SELECT * FROM gym_passes WHERE nev LIKE ? LIMIT 1";
        $valasz = self::getDB()->query($sql, [$nev]);

        return $valasz[0] ?? null; //tömb vagy null
    }

    public static function save(string $nev, string $tipus, string $lejarat_datum) : bool{
        $sql = "INSERT INTO gym_passes (nev, tipus, lejarat_datum) VALUES (?, ?, ?)";
        return self::getDB()->query($sql, [$nev, $tipus, $lejarat_datum]); //true/false
    }

}
// var_dump(Gympass::save("teszt1", "teszttipus1", "2026.01.01"));
// var_dump(Gympass::findByName("teszt1"));
// var_dump(Gympass::findByName("teszt2"));
// var_dump(Gympass::save("teszt1", "teszttipus1", "2026.01.01"));
// var_dump(Gympass::save("teszt2", "teszttipus2", "2026.01.02"));
// var_dump(Gympass::findByName("teszt2"));
// var_dump(Gympass::getAll());


?>