<?php
session_start();
require __DIR__ . "/config.php";

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $jmeno = trim($_POST['username'] ?? '');
    $heslo = trim($_POST['password'] ?? '');
    $potvrzeni = trim($_POST['confirm_password'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $terms = isset($_POST['terms']);

    // validace
    if ($jmeno === '' || !preg_match('/^[a-zA-Z0-9]{3,20}$/', $jmeno)) $errors[] = "Jméno musí být 3–20 znaků a alfanumerické.";
    if (strlen($heslo) < 6) $errors[] = "Heslo musí mít min. 6 znaků.";
    if ($heslo !== $potvrzeni) $errors[] = "Hesla se neshodují.";
    if (!$terms) $errors[] = "Musíte souhlasit s podmínkami.";

    // kontrola duplicity
    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT id FROM uzivatele WHERE jmeno = ?");
        $stmt->execute([$jmeno]);
        if ($stmt->rowCount() > 0) $errors[] = "Jméno je již obsazeno.";
    }

    if (empty($errors)) {
        $hash = password_hash($heslo, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO uzivatele (jmeno, password, email) VALUES (?, ?, ?)");
        $stmt->execute([$jmeno, $hash, $email]);

        $_SESSION['user_id'] = $pdo->lastInsertId();
        $_SESSION['username'] = $jmeno;
        header("Location: ../dashboard.php");
        exit;
    }

    $_SESSION['errors'] = $errors;
    header("Location: ../index.php");
    exit;
}
