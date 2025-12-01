<?php
session_start();
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];

    $errors = [];

    if (!preg_match('/^[a-zA-Z0-9]+$/', $username)) $errors[] = 'Username musí být alfanumerický';
    if (strlen($password) < 6) $errors[] = 'Heslo musí mít alespoň 6 znaků';
    if ($password !== $confirm) $errors[] = 'Hesla se neshodují';

    $stmt = $pdo->prepare("SELECT id FROM uzivatele WHERE jmeno=?");
    $stmt->execute([$username]);
    if ($stmt->fetch()) $errors[] = 'Uživatel již existuje';

    if ($errors) {
        $_SESSION['errors'] = $errors;
        header('Location: ../index.php');
        exit;
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO uzivatele (jmeno, password) VALUES (?, ?)");
    $stmt->execute([$username, $hash]);

    $_SESSION['success'] = 'Registrace úspěšná, můžete se přihlásit';
    header('Location: ../login.php');
    exit;
}
?>
