<?php
session_start();
if ($_SESSION['role'] !== 'customer' && $_SESSION['role'] !== 'Customer') {
    header("Location: /capstone/login/login_register.php"); // or wherever your admin home is
    exit();
}
// Check if the session variable exists to avoid "Undefined Index" errors
if (isset($_SESSION['firstname'])) {
    echo "Welcome " . $_SESSION['firstname'] . ", Ready to make your reservation?";
} else {
    echo "Welcome Guest, Ready to make your reservation?";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OPO! | Reservation</title>
    <a href="/capstone/logout.php" class="logout-btn" onclick="return confirmLogout();">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </a>
</head>
<body>
    
</body>
 <script>
        function confirmLogout() {
            return confirm("Are you sure you want to logout?");
        }
    </script>
</html>