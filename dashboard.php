<?php
session_start();
if(!isset($_SESSION['user_id'])) header("Location: login.php");
?>
<!DOCTYPE html>
<html lang="cs">
<head>
<meta charset="UTF-8">
<title>Dashboard</title>
<link rel="stylesheet" href="style/style.css">
</head>
<body>
<main>
<h2>Vítej, <?= htmlspecialchars($_SESSION['username']) ?>!</h2>
<ul>
<li><a href="profile.php">Upravit profil</a></li>
<li><a href="logout.php">Odhlásit se</a></li>
</ul>
</main>
</body>
</html>
