<?php
include '../models/Personne.php';
include '../config/database.php';


$nom = $_POST['nom'];
$prenom = $_POST['prenom'];
$age = $_POST['age'];
$matiere1 = $_POST['matiere1'];
$volumeHorMat1 = $_POST['volumeHorMat1'];
$matiere2 = $_POST['matiere2'];
$volumeHorMat2 = $_POST['volumeHorMat2'];
$tarifHoraire = $_POST['tarifHoraire'];




$$categorie = $_POST['categorie'];


$produit = new Enseignant(
    $nom,
    $prenom,
    $age,
    $matiere1,
    $volumeHorMat1,
    $matiere2,
    $volumeHorMat2,
    $tarifHoraire,
    $conn
);

$produit->ajouterEnseignant();
