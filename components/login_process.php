<?php
session_start();
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM uzivatele WHERE jmeno=?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    $errors = [];
    if (!$user || !password_verify($password, $user['password'])) {
        $errors[] = 'Špatné přihlašovací údaje';
        $_SESSION['errors'] = $errors;
        header('Location: ../login.php');
        exit;
    }

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['jmeno'];
    $_SESSION['avatar'] = $user['avatar'] ?? '';
    header('Location: ../dashboard.php');
    exit;
}
?>
