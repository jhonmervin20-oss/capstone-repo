<?php
session_start();

if ($_SESSION['role'] !== 'Admin') {
    header("Location: /capstone/login/login_register.php"); 
    exit();
}
include "../../connection.php";; 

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
        <!-- Path updated to point to assets from dashboard/admin -->
        <img src="../../assets/logo.png" alt="OPO Logo" class="form-logo">
    </div>

    <div class="nav-container">
        <a href="dashboard.php" class="nav-item active">
            <i class="fa-solid fa-chart-line"></i> <span>Dashboard</span>
        </a>
        
        <div class="nav-section">Management</div>
        <a href="user_management.php" class="nav-item">
            <i class="fa-solid fa-user-shield"></i> <span>User</span>
        </a>
        <a href="manage_employee.php" class="nav-item">
            <i class="fa-solid fa-users-gear"></i> <span>Employee</span>
        </a>
        <a href="reservation_management.php" class="nav-item">
            <i class="fa-solid fa-calendar-check"></i> <span>Reservation</span>
        </a>
        <a href="#" class="nav-item">
            <i class="fa-solid fa-utensils"></i> <span>Menu</span>
        </a>
        
        <div class="nav-section">Operations</div>
        <a href="#" class="nav-item">
            <i class="fa-solid fa-clock"></i> <span>Attendance</span>
        </a>
        <a href="#" class="nav-item">
            <i class="fa-solid fa-calendar-week"></i> <span>Schedule</span>
        </a>
        <a href="#" class="nav-item">
            <i class="fa-solid fa-money-check-dollar"></i> <span>Payroll</span>
        </a>
    </div>

    <!-- Pinned to bottom via Sidebar Footer -->
   <div class="sidebar-footer">
    <a href="../../logout.php" class="signout-btn" onclick="return confirm('Are you sure you want to sign out?');">
        <i class="fa-solid fa-arrow-right-from-bracket"></i> 
        <span>Sign Out</span>
    </a>
</div>
</nav>

<div class="main-content">
    <header class="top-bar">
        <div class="nav-title">Main Dashboard</div>
        <div class="profile-section">
            <div class="notification-wrapper">
                <a href="#"><i class="fa-solid fa-bell fa-lg" style="color: var(--primary-orange);"></i></a>
            </div>
            <div class="user-info">
                <p><?php echo htmlspecialchars($firstname); ?></p>
                <span><?php echo htmlspecialchars($role); ?></span>
            </div>
            <i class="fa-solid fa-circle-user fa-2xl" style="color: var(--primary-orange);"></i>
            <!-- Logout removed from here as it is now in the sidebar -->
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