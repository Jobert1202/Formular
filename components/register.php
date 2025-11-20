<?php
session_start();
require 'config.php'; // připojení k DB

$errors = [];
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $jmeno = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirm = trim($_POST['confirm_password'] ?? '');
    $terms = $_POST['terms'] ?? '';

    // Validace
    if (empty($jmeno) || !preg_match('/^[a-zA-Z0-9]{3,20}$/', $jmeno)) {
        $errors[] = "Jméno musí být alfanumerické a 3-20 znaků.";
    }

    if (empty($password) || strlen($password) < 6) {
        $errors[] = "Heslo musí mít alespoň 6 znaků.";
    }

    if ($password !== $confirm) {
        $errors[] = "Hesla se neshodují.";
    }

    if (!$terms) {
        $errors[] = "Musíte souhlasit s podmínkami.";
    }

    // Kontrola duplicity
    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT id FROM uzivatele WHERE jmeno = ?");
        $stmt->execute([$jmeno]);
        if ($stmt->rowCount() > 0) {
            $errors[] = "Toto jméno je již použito.";
        }
    }

    // Vložení do DB
    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT); // hash hesla
        $stmt = $pdo->prepare("INSERT INTO uzivatele (jmeno, password) VALUES (?, ?)");
        if ($stmt->execute([$jmeno, $hash])) {
            $success = "Registrace úspěšná! Můžete se přihlásit.";
            $_POST = [];
        } else {
            $errors[] = "Něco se pokazilo. Zkuste to prosím znovu.";
        }
    }
}
?>
