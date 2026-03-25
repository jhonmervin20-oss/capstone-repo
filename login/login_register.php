<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OPO! | Login & Register</title>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="style.css?v=1.1">
</head>
<body>

   <a href="/capstone/index.php" class="back-btn">
    <i data-lucide="chevron-left"></i>
    <span>Back</span> </a>

    <div class="auth-container">
        <div class="brand-header">
            <img src="/capstone/assets/logo.png" alt="OPO Logo" class="form-logo">
            <span class="brand-subtitle">Pilipino Comfort Foods</span>
        </div>

        <div id="login-form" class="form-box active">
            <h2>Sign In</h2>
            <form action="login.php" method="POST">
                <div class="input-group">
                    <label>Email Address</label>
                    <input type="email" name="email" placeholder="name@email.com" required>
                </div>
                <div class="input-group">
                    <label>Password</label>
                    <input type="password" name="password" id="login-pass" placeholder="••••••••" required>
                    <i data-lucide="eye" class="toggle-password" onclick="toggleVisibility('login-pass', this)"></i>
                </div>
                <div class="forgot-link">
                    <a href="forgot_password.php">Forgot password?</a>
                </div>
                <button type="submit" name="login" class="btn-auth">Sign In</button>
            </form>
            <div class="toggle-text">
                New to OPO? <a href="#" onclick="showForm('register-form')">Create account</a>
            </div>
        </div>

        <div id="register-form" class="form-box">
            <h2>Join Us</h2>
            <form action="register.php" method="POST">
                <div class="input-row">
                    <div style="flex:1;">
                        <label>First Name</label>
                        <input type="text" name="firstname" placeholder="Juan" required>
                    </div>
                    <div style="flex:1;">
                        <label>Middle</label>
                        <input type="text" name="middlename" placeholder="S.">
                    </div>
                    <div style="flex:1;">
                        <label>Last Name</label>
                        <input type="text" name="lastname" placeholder="Dela Cruz" required>
                    </div>
                </div>
                
                <div class="input-group">
                    <label>Username</label>
                    <input type="text" name="username" placeholder="juan_dc" required>
                </div>

                <div class="input-group">
                    <label>Email & Phone</label>
                    <div style="display: flex; gap: 10px;">
                        <input type="email" name="email" placeholder="email@example.com" required>
                        <input type="tel" name="phone" placeholder="0912..." style="width: 40%;" required>
                    </div>
                </div>

                <div class="input-group">
                    <label>Create Password</label>
                    <input type="password" name="password" id="reg-pass" placeholder="••••••••" required>
                    <i data-lucide="eye" class="toggle-password" onclick="toggleVisibility('reg-pass', this)"></i>
                </div>

                <div class="input-group">
                    <label>Confirm Password</label>
                    <input type="password" name="confirm_password" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn-auth" name="register">Register Now</button>
            </form>
            <div class="toggle-text">
                Already member? <a href="#" onclick="showForm('login-form')">Login here</a>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();

        function showForm(formId) {
            document.querySelectorAll('.form-box').forEach(f => {
                f.classList.remove('active');
            });
            document.getElementById(formId).classList.add('active');
            document.querySelector('.auth-container').scrollTop = 0;
        }

        function toggleVisibility(inputId, iconElement) {
            const input = document.getElementById(inputId);
            const isPassword = input.type === "password";
            input.type = isPassword ? "text" : "password";
            iconElement.setAttribute('data-lucide', isPassword ? 'eye-off' : 'eye');
            lucide.createIcons();
        }
    </script>
</body>
</html>