<?php
session_start();
require 'components/config.php';
if(!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }

$errors = $_SESSION['errors'] ?? [];
$success = $_SESSION['success'] ?? '';
unset($_SESSION['errors'], $_SESSION['success']);

$stmt = $pdo->prepare("SELECT * FROM uzivatele WHERE id=?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="cs">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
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
        <form action="components/profile_update.php" method="POST">
            <div class="form-main">
                <div class="form-main-inputs">
                    <div class="form-main-inputs-label">
                        <label for="username">Username</label>
                    </div>
                    <input type="text" name="username" value="<?=htmlspecialchars($user['jmeno'])?>" required>
                </div>

                <div class="form-main-inputs">
                    <div class="form-main-inputs-label">
                        <label for="password">New Password</label>
                    </div>
                    <input type="password" name="password" placeholder="Leave empty to keep current">
                </div>

                <div class="form-main-inputs">
                    <div class="form-main-inputs-label">
                        <label for="avatar">Avatar URL</label>
                    </div>
                    <input type="text" name="avatar" placeholder="Avatar URL" value="<?=htmlspecialchars($user['avatar'] ?? '')?>">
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
