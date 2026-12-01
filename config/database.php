<?php

$servername = "127.0.0.1";
$dbUsername = "root";
$dbPassword = "";
$charset = "utf8mb4";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {

    $conn = new PDO ("mysql:host=$servername;dbname=trace_ton_annecy;charset=$charset", $dbUsername, $dbPassword, $options);

} catch(PDOException $e) {

    exit ("Connection échouée: " . $e -> getMessage());

}
