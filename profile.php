<?php
session_start();
require 'components/config.php';

if(!isset($_SESSION['user_id'])) { 
    header('Location: login.php'); 
    exit; 
}

$errors = $_SESSION['errors'] ?? [];
$success = $_SESSION['success'] ?? '';
unset($_SESSION['errors'], $_SESSION['success']);

$stmt = $pdo->prepare("SELECT * FROM uzivatele WHERE id=?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

// pokud avatar je URL/data string a není prázdný -> použijeme <img>
// pokud je prázdný -> vykreslíme inline SVG (ten, který jsi poslal)
$hasAvatar = !empty($user['avatar']);
?>
<!DOCTYPE html>
<html lang="cs">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Profile</title>
<link rel="stylesheet" href="style/extra.css">
<link rel="stylesheet" href="style/style.css">
</head>
<body class="profile">

<header>
    <h1>Profile Settings</h1>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<div class="main-content">

    <?php if($errors): ?>
        <div class="error-box">
            <?php foreach($errors as $e): ?><p><?=htmlspecialchars($e)?></p><?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if($success): ?>
        <div class="success-box"><?=htmlspecialchars($success)?></div>
    <?php endif; ?>

    <div class="form">

        <div style="text-align:center;margin-bottom:10px;">
            <?php if ($hasAvatar): ?>
                <img src="<?= htmlspecialchars($user['avatar']) ?>" 
                     alt="Avatar"
                     style="width:120px;height:120px;border-radius:50%;object-fit:cover;margin-bottom:20px;border:3px solid #ff4655;">
            <?php else: ?>
                <div class="avatar-svg" aria-hidden="true" title="Default avatar">
                    <!-- inline default SVG (podle toho co jsi poslal) -->
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    </svg>
                </div>
            <?php endif; ?>
        </div>

        <form action="components/profile_update.php" method="POST">
            <div class="form-main">

                <div class="form-main-inputs">
                    <div class="form-main-inputs-label"><label>Username</label></div>
                    <input type="text" name="username" value="<?= htmlspecialchars($user['jmeno']) ?>" required>
                </div>

                <div class="form-main-inputs">
                    <div class="form-main-inputs-label"><label>New Password</label></div>
                    <input type="password" name="password" placeholder="Leave empty to keep current">
                </div>

                <div class="form-main-inputs">
                    <div class="form-main-inputs-label"><label>Avatar URL</label></div>
                    <input type="text" name="avatar" value="<?= htmlspecialchars($user['avatar'] ?? '') ?>" placeholder="Enter image URL or data URI">
                </div>

            </div>

            <div class="form-buttons">
                <button type="submit">Update Profile</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>
