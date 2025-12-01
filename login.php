<?php
session_start();
$errors = $_SESSION['errors'] ?? [];
$success = $_SESSION['success'] ?? '';
unset($_SESSION['errors'], $_SESSION['success']);
?>
<!DOCTYPE html>
<html lang="cs">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>
<link rel="stylesheet" href="style/style.css">
</head>
<body>
<main>
<section>
<div class="form">
    <div class="form-header">
        <img src="img/apexlogo.png" alt="LogoApex">
        <h2>Login</h2>
    </div>

    <?php if($errors): ?>
        <div class="error-box">
            <?php foreach($errors as $e): ?><p><?=htmlspecialchars($e)?></p><?php endforeach; ?>
        </div>
    <?php endif; ?>
    <?php if($success): ?>
        <div class="success-box"><?=htmlspecialchars($success)?></div>
    <?php endif; ?>

    <form action="components/login_process.php" method="POST">
        <div class="form-main">

            <div class="form-main-inputs">
                <div class="form-main-inputs-label">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0Z"/>
                    </svg>
                    <label for="username">Username</label>
                </div>
                <input type="text" name="username" placeholder="Username (alphanumeric only)" required>
            </div>

            <div class="form-main-inputs">
                <div class="form-main-inputs-label">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0V10.5"/>
                    </svg>
                    <label for="password">Password</label>
                </div>
                <input type="password" name="password" placeholder="Enter your password" required>
            </div>

        </div>

        <div class="form-buttons">
            <button type="submit">Login</button>
        </div>

        <div class="form-footer">
            Don't have an account? <a href="index.php">Register</a>
        </div>
    </form>
</div>
</section>
</main>
</body>
</html>
