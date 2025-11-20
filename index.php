<!DOCTYPE html>
<html lang="cs">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registrace</title>
<link rel="stylesheet" href="style/style.css">
</head>
<body>
<section>
    <div class="form">
        <div class="form-header">
            <img src="/img/apexlogo.png" alt="Logo Apex">
            <h2>Create an account</h2>
        </div>

        <?php if(!empty($errors)): ?>
            <div class="form-errors">
                <?php foreach($errors as $err): ?>
                    <p><?= htmlspecialchars($err) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if($success): ?>
            <div class="form-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-main">
                <div class="form-main-inputs">
                    <div class="form-main-inputs-label">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>
                        <label for="username">Username</label>
                    </div>
                    <input type="text" id="username" name="username" placeholder="Jméno (alphanumeric only)" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
                </div>

                <div class="form-main-inputs">
                    <div class="form-main-inputs-label">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                        </svg>
                        <label for="password">Password</label>
                    </div>
                    <input type="password" id="password" name="password" placeholder="Enter your password (min 6 characters)">
                </div>

                <div class="form-main-inputs">
                    <div class="form-main-inputs-label">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                        </svg>
                        <label for="confirm_password">Confirm Password</label>
                    </div>
                    <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm your password">
                </div>
            </div>

            <div class="form-control">
                <input type="checkbox" id="terms" name="terms" value="1" <?= isset($_POST['terms']) ? 'checked' : '' ?>>
                <label for="terms">
                    I agree with <a href="#">terms of service and privacy policy</a>
                </label>
            </div>

            <div class="form-buttons">
                <button type="submit">Create Account</button>
            </div>       
        </form>
    </div>
</section>
</body>
</html>
