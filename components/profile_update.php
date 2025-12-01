<?php
session_start();
require 'config.php';
if (!isset($_SESSION['user_id'])) { header('Location: ../login.php'); exit; }

$uid = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'] ?? '';
    $avatar = $_POST['avatar'] ?? '';

    $errors = [];
    if ($username && !preg_match('/^[a-zA-Z0-9]+$/', $username)) $errors[] = 'Username musí být alfanumerický';

    if ($errors) {
        $_SESSION['errors'] = $errors;
        header('Location: ../profile.php');
        exit;
    }

    if ($password) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE uzivatele SET jmeno=?, password=?, avatar=? WHERE id=?");
        $stmt->execute([$username, $hash, $avatar, $uid]);
    } else {
        $stmt = $pdo->prepare("UPDATE uzivatele SET jmeno=?, avatar=? WHERE id=?");
        $stmt->execute([$username, $avatar, $uid]);
    }

    $_SESSION['username'] = $username;
    $_SESSION['avatar'] = $avatar;
    $_SESSION['success'] = 'Profil aktualizován';
    header('Location: ../profile.php');
    exit;
}
?>
