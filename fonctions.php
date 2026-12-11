<?php
require_once 'config.php';
include_once 'donnees.php';

function placesRestantes(array $cours):int {
    return $cours["Capacité"] - $cours["Inscrits"];
};


function status(array $cours) {
    $places = placesRestantes($cours);
    if($places === 0) {
        return "complète";
    } else if($places > 0 && $places < 3) {
        return "dernières places";
    } else {
        return "Disponible";
    };
};


function correspondRecherche(array $cours, string $recherche): bool
{
    if ($recherche === '') {
        return true;
    }
    return mb_stripos($cours['titre'], $recherche) !== false;
}