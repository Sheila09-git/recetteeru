<?php

$erreurs = [];



$recette = strtolower($_POST['ingredients'] ?? '');
if (count(explode("\n", $recette)) < 3) {
    $erreurs[] = "Pas assez d'ingrédients";
}
$mots_cles = [
    "eru",
    "waterleaf",
    "huile de palme",
    "poisson fumé",
    "écrevisses",
    "sel",
    "viande"
];

$manquants = [];

foreach ($mots_cles as $mot) {
    if (strpos($recette, $mot) === false) {
        $manquants[] = $mot;
    }
}

if (empty($manquants)) {
} else {
    $erreurs[] = " Ingrédients manquants";

    foreach ($manquants as $ingredient) {
        $erreurs[] = "Ingrédient manquant: $ingredient";
    }
}
if (empty($_POST['temps_cuisson'])) {
    $erreurs[] = "Temps de cuisson manquant";
}
if (!empty($_POST['temps_cuisson']) && $_POST['temps_cuisson'] < 30) {
    $erreurs[] = "temps de cuisson trop petit";
}
if (!empty($_POST['temps_preparation']) && $_POST['temps_preparation'] < 30) {
    $erreurs[] = "temps de préparation trop petit";
}
if (empty($_POST['temps_preparation'])) {
    $erreurs[] = "Temps de préparation manquant";
}

if (!empty($_POST['portions']) && $_POST['portions'] < 1) {
    $erreurs[] = "Nombre de portions trop petit";
}
if (empty($_POST['portions'])) {
    $erreurs[] = "Nombre de portions manquant";
}
if (empty($_POST['preparation'])) {
    $erreurs[] = "Étapes de préparation manquantes";
}


if (empty($erreurs)) {
    echo "Recette complète";
} else {
    echo implode("<br>", $erreurs);
}
