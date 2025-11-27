<?php
session_start();
require 'components/config.php';
if(!isset($_SESSION['user_id'])) header("Location: login.php");

$stmt = $pdo->prepare("SELECT * FROM uzivatele WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="cs">
<head>
<meta charset="UTF-8">
<title>Profil</title>
<link rel="stylesheet" href="style/style.css">
</head>
<body>
<main>
<h2>Upravit profil</h2>

<form action="components/profile_update.php" method="POST" enctype="multipart/form-data">
<label>Nick</label>
<input type="text" name="jmeno" value="<?= htmlspecialchars($user['jmeno']) ?>" required>

<label>Email</label>
<input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>">

<label>Nové heslo (ponech prázdné, pokud nechceš měnit)</label>
<input type="password" name="password">

<label>Avatar</label>
<input type="file" name="avatar">

<button type="submit">Uložit změny</button>
</form>
<a href="../dashboard.php">Zpět na dashboard</a>
</main>
</body>
</html>
