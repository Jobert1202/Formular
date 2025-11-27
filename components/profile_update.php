<?php
session_start();
require 'config.php';
if(!isset($_SESSION['user_id'])) header("Location: ../login.php");

$user_id = $_SESSION['user_id'];
$jmeno = trim($_POST['jmeno'] ?? '');
$email = trim($_POST['email'] ?? '');
$heslo = trim($_POST['password'] ?? '');
$avatar = $_FILES['avatar'] ?? null;

$errors = [];

if($jmeno==='') $errors[] = "Nick nesmí být prázdný.";

if(empty($errors)){
    $params = [];
    $sql = "UPDATE uzivatele SET jmeno = ?, email = ?";
    $params[] = $jmeno;
    $params[] = $email;

    if($heslo!=='') {
        $hash = password_hash($heslo, PASSWORD_DEFAULT);
        $sql .= ", password = ?";
        $params[] = $hash;
    }

    // avatar upload
    if($avatar && $avatar['error']==0){
        $ext = pathinfo($avatar['name'], PATHINFO_EXTENSION);
        $filename = 'img/avatars/'.uniqid().'.'.$ext;
        move_uploaded_file($avatar['tmp_name'], '../'.$filename);
        $sql .= ", avatar = ?";
        $params[] = $filename;
    }

    $sql .= " WHERE id = ?";
    $params[] = $user_id;

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    $_SESSION['username'] = $jmeno;
    header("Location: ../dashboard.php");
    exit;
} else {
    $_SESSION['errors'] = $errors;
    header("Location: ../profile.php");
    exit;
}
