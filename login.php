<?php
session_start();
require 'components/config.php';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $jmeno = trim($_POST['username'] ?? '');
    $heslo = trim($_POST['password'] ?? '');

    if ($jmeno === '' || $heslo === '') $errors[] = "Vyplň uživatelské jméno a heslo.";

    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT * FROM uzivatele WHERE jmeno = ?");
        $stmt->execute([$jmeno]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($heslo, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['jmeno'];
            header("Location: dashboard.php");
            exit;
        } else {
            $errors[] = "Neplatné uživatelské jméno nebo heslo.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="cs">
<head>
<meta charset="UTF-8">
<title>Přihlášení</title>
<link rel="stylesheet" href="style/style.css">
</head>
<body>
<main>
<section>
<h2>Přihlášení</h2>
<?php if($errors) foreach($errors as $err) echo "<p>$err</p>"; ?>
<form method="POST">
<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit">Login</button>
</form>
<a href="index.php">Registrovat nový účet</a>
</section>
</main>
</body>
</html>
