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
    <title>Registrace</title>
    <link rel="stylesheet" href="style/style.css">
    <script src="script/script.js" defer></script>
</head>
<body>
<main>
    <section>

        <!-- HLÁŠKY -->
        <?php if (!empty($errors)): ?>
            <div class="error-box">
                <?php foreach ($errors as $err): ?>
                    <p><?= htmlspecialchars($err) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="success-box">
                <p><?= htmlspecialchars($success) ?></p>
            </div>
        <?php endif; ?>

        <!-- FORMULÁŘ -->
        <div class="form">
            <div class="form-header">
                <img src="img/apexlogo.png" alt="LogoApex">
                <h2>Create an account</h2>
            </div>

            <form action="components/register.php" method="POST">
                <div class="form-main">

                    <!-- USERNAME -->
                    <div class="form-main-inputs">
                        <div class="form-main-inputs-label">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                            </svg>
                            <label for="username">Username</label>
                        </div>
                        <input type="text" id="username" name="username" placeholder="Username (alphanumeric only)" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
                    </div>

                    <!-- PASSWORD -->
                    <div class="form-main-inputs">
                        <div class="form-main-inputs-label">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                            </svg>
                            <label for="password">Password</label>
                        </div>
                        <input type="password" id="password" name="password" placeholder="Enter your password (min 6 characters)">
                    </div>

                    <!-- CONFIRM PASSWORD -->
                    <div class="form-main-inputs">
                        <div class="form-main-inputs-label">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                            </svg>
                            <label for="confirm_password">Confirm Password</label>
                        </div>
                        <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm your password">
                    </div>

                </div>

                <!-- TERMS -->
                <div class="form-control">
                    <input type="checkbox" id="terms" name="terms" value="1" <?= isset($_POST['terms']) ? 'checked' : '' ?>>
                    <label for="terms">
                        I agree with <a href="#">terms of service and privacy policy</a>
                    </label>
                </div>

                <!-- SUBMIT -->
                <div class="form-buttons">
                    <button type="submit">Create Account</button>
                </div>
            </form>
        </div>
    </section>
</main>
</body>
</html>
