<?php
session_start();

if ($_SESSION['role'] !== 'Admin') {
    header("Location: /capstone/login/login_register.php"); 
    exit();
}
include "../connection.php"; 

// Check if user is logged in, otherwise default to Admin
$firstname = $_SESSION['firstname'] ?? "Admin";
$role = $_SESSION['role'] ?? "Administrator"; 

// Fetch actual count from database
$emp_q = mysqli_query($conn, "SELECT COUNT(*) as total FROM employee_tbl");
$total_employees = mysqli_fetch_assoc($emp_q)['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
   <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="sidebar">
    <div class="sidebar-header">
        <img src="../assets/logo.png" alt="OPO" class="form-logo">
    </div>
    <div class="nav-container">
        <a href="dashboard.php" class="nav-item"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
        
        <div class="nav-section">Management</div>
        <a href="users.php" class="nav-item"><i class="fa-solid fa-user-shield"></i> User</a>
        <a href="manage_employee.php" class="nav-item"><i class="fa-solid fa-users-gear"></i> Employee</a>
        <a href="#" class="nav-item"><i class="fa-solid fa-users"></i> Customer</a>
        <a href="#" class="nav-item"><i class="fa-solid fa-calendar-check"></i> Reservation</a>
        <a href="#" class="nav-item"><i class="fa-solid fa-cart-shopping"></i> POS</a>
        <a href="#" class="nav-item"><i class="fa-solid fa-boxes-stacked"></i> Inventory</a>
        <a href="#" class="nav-item"><i class="fa-solid fa-menu"></i> Menu</a>
        
        <div class="nav-section">Operations</div>
        <a href="#" class="nav-item"><i class="fa-solid fa-clock"></i> Attendance</a>
        <a href="#" class="nav-item"><i class="fa-solid fa-calendar-week"></i> Schedule</a>
        <a href="#" class="nav-item"><i class="fa-solid fa-money-check-dollar"></i> Payroll</a>
    </div>
</nav>

    <div class="main-content">
        <header class="top-bar">
            <div class="nav-title">Main Dashboard</div>
            <div class="profile-section">
                <div class="notification-wrapper" style="position: relative; margin-right: 20px; cursor: pointer;">
                <a href="#" ><i class="fa-solid fa-bell fa-xl" style="color: var(--primary-orange);"></i></a>
                </div>
                <div class="user-info">
                    <p><?php echo htmlspecialchars($firstname); ?></p>
                    <span><?php echo htmlspecialchars($role); ?></span>
                </div>
                <i class="fa-solid fa-circle-user fa-2xl" style="color: var(--primary-orange);"></i>
                <a href="/capstone/logout.php" class="logout-btn" onclick="return confirm('Are you sure you want to logout?');">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </a>
            </div>
        </header>

        <main class="content-area">
            <div class="page-header">
                <div class="welcome-text">
                    <h1 style="color: white; margin-bottom: 5px;">Welcome Back, <?php echo htmlspecialchars($firstname); ?>!</h1>
                    <p style="color: rgba(255,255,255,0.8);">Here is what's happening with your system today.</p>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
                
                <div class="table-container" style="padding: 30px; display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <p style="font-size: 0.75rem; color: #8c7e7a; font-weight: 700; text-transform: uppercase;">Total Staff</p>
                        <h2 style="font-size: 2.2rem; color: var(--dark-brown); margin-top: 5px;"><?php echo $total_employees; ?></h2>
                    </div>
                    <i class="fa-solid fa-users-gear fa-3x" style="color: var(--primary-orange); opacity: 0.4;"></i>
                </div>

                <div class="table-container" style="padding: 30px; display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <p style="font-size: 0.75rem; color: #8c7e7a; font-weight: 700; text-transform: uppercase;">Today's Sales</p>
                        <h2 style="font-size: 2.2rem; color: var(--dark-brown); margin-top: 5px;">₱0.00</h2>
                    </div>
                    <i class="fa-solid fa-cash-register fa-3x" style="color: var(--primary-orange); opacity: 0.4;"></i>
                </div>

                <div class="table-container" style="padding: 30px; display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <p style="font-size: 0.75rem; color: #8c7e7a; font-weight: 700; text-transform: uppercase;">Reservations</p>
                        <h2 style="font-size: 2.2rem; color: var(--dark-brown); margin-top: 5px;">0</h2>
                    </div>
                    <i class="fa-solid fa-calendar-check fa-3x" style="color: var(--primary-orange); opacity: 0.4;"></i>
                </div>

            </div>
        </main>
    </div>
</body>
</html>