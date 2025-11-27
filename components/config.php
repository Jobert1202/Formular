<?php
$host = "localhost";
$dbname = "formular";
$user = "formular_user";  // MySQL uživatel
$pass = "heslo123";       // MySQL heslo

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Chyba připojení k databázi: " . $e->getMessage());
}
