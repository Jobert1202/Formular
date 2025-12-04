<?php
session_start();
if(!isset($_SESSION['user_id'])) { 
    header('Location: login.php'); 
    exit; 
}

require 'components/config.php';
$stmt = $pdo->prepare("SELECT avatar, jmeno, id, email, created_at FROM uzivatele WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

$avatar = !empty($user['avatar']) ? $user['avatar'] : null;
?>
<!DOCTYPE html>
<html lang="cs">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Dashboard</title>
<link rel="stylesheet" href="style/extra.css">
</head>
<body class="dashboard">

<header>
    <h1>Welcome, <?= htmlspecialchars($user['jmeno'] ?? $_SESSION['username']) ?></h1>

    <div style="display:flex;align-items:center;gap:15px;">
        <?php if ($avatar): ?>
            <img src="<?= htmlspecialchars($avatar) ?>" alt="Avatar" style="width:45px;height:45px;border-radius:50%;object-fit:cover;border:2px solid #ff4655;">
        <?php else: ?>
            <div class="avatar-svg" style="width:45px;height:45px;border-radius:50%;border:2px solid #ff4655;">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                </svg>
            </div>
        <?php endif; ?>

        <nav>
            <a href="profile.php">Profile</a>
            <a href="logout.php">Logout</a>
        </nav>
    </div>
</header>

<div class="main-content">
    <div class="card">
        <h2>Dashboard</h2>
        <p>Welcome to your Apex-style dashboard!</p>
    </div>
</div>

</body>
</html>
