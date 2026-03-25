<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OPO! | Forgot Password</title>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
  <link rel="stylesheet" href="style.css?v=1.1">
</head>
<body>

    <a href="login_register.php" class="back-btn">
    <i data-lucide="chevron-left"></i>
    <span>Back</span> </a>

    <div class="auth-container">
    <div class="brand-header">
        <img src="/capstone/assets/logo.png" alt="OPO Logo" class="form-logo">
        <span class="brand-subtitle">OPO! Pilipino Comfort Foods</span>
    </div>

    <div class="form-box active">
        <h2>FORGOT PASSWORD</h2>
        <p class="description">Please enter your email address to receive a password reset link.</p>

        <form action="send_reset.php" method="POST">
            <div class="input-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="email@example.com" required>
            </div>
            
            <button type="submit" name="reset_submit" class="btn-auth">Send Reset Link</button>
        </form>

        <div class="toggle-text">
            Remember your password? <a href="login_register.php">Sign In</a>
        </div>
    </div>
</div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>