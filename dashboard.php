<?php
session_start();
if(!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
?>
<!DOCTYPE html>
<html lang="cs">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard</title>
<link rel="stylesheet" href="style/extra.css">
</head>
<body class="dashboard">
<header>
    <h1>Welcome, <?=htmlspecialchars($_SESSION['username'])?></h1>
    <nav>
        <a href="profile.php">Profile</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>
<div class="main-content">
    <div class="card">
        <h2>Dashboard</h2>
        <p>Welcome to your Apex-style dashboard!</p>
    </div>
</div>
</body>
</html>
