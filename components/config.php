<?php
$host = "localhost";
$dbname = "formular"; // tvoje databáze
$user = "root";       // uprav podle tvého DB uživatele
$pass = "";           // heslo k DB

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
