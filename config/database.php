<?php
$database = "dbVolumeH";
$host = "localhost";
$username = "root";
$password = "";


$conn = new mysqli($host, $username, $password);

if ($conn->connect_error) {
    die("Connection failure" . $conn->error);
}


$sql =  " CREATE DATABASE IF NOT EXISTS $database";



if ($conn->query($sql) === true) {
    //  echo "Database"  . $database . " Created  ";
    $conn->select_db($database);
} else {
    die("Erreur SQL" . $conn->error);
}


$sqlCreateTable = "CREATE TABLE IF NOT EXISTS enseignant (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(255) NOT NULL,
    prenom VARCHAR(255) NOT NULL,
    age INT(2) NOT NULL,
    matiere1 VARCHAR(255),
    matiere2 VARCHAR(255),
    volumeHorMat1 INT(2),
    volumeHorMat2 INT(2),
    tarifHoraire INT(11) NOT NULL

)";

if ($conn->query($sqlCreateTable) === true) {
    // echo "Table produits created successfully";
} else {
    die("Error creating table: " . $conn->error);
}
