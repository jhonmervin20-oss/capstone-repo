<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {
    header("Location: /capstone/login/login_register.php"); 
    exit();
}
include "../../connection.php"; 

$firstname = $_SESSION['firstname'] ?? "Admin";
$role = $_SESSION['role'] ?? "Administrator"; 

// Analytics Queries
$emp_q = mysqli_query($conn, "SELECT COUNT(*) as total FROM employee_tbl");
$total_employees = mysqli_fetch_assoc($emp_q)['total'] ?? 0;

$today = date('Y-m-d');
$res_q = mysqli_query($conn, "SELECT COUNT(*) as total FROM reservation_tbl WHERE DATE(reservation_date) = '$today'");
$total_reservations = mysqli_fetch_assoc($res_q)['total'] ?? 0;

$cat_q = mysqli_query($conn, "SELECT category, COUNT(*) as count FROM menu_tbl GROUP BY category ORDER BY count DESC LIMIT 1");
$popular_cat = mysqli_fetch_assoc($cat_q)['category'] ?? "N/A";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | OPO</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="sidebar">
    <div class="sidebar-header"><img src="../../assets/logo.png" class="form-logo"></div>
    <div class="nav-container">
        <a href="dashboard.php" class="nav-item active"><i class="fa-solid fa-chart-line"></i> <span>Dashboard</span></a>
        <div class="nav-section">Management</div>
        <a href="user_management.php" class="nav-item"><i class="fa-solid fa-user-shield"></i> <span>User</span></a>
        <a href="manage_employee.php" class="nav-item"><i class="fa-solid fa-users-gear"></i> <span>Employee</span></a>
        <a href="reservation_management.php" class="nav-item"><i class="fa-solid fa-calendar-check"></i> <span>Reservation</span></a>
        <a href="menu_management.php" class="nav-item"><i class="fa-solid fa-utensils"></i> <span>Menu</span></a>
        <div class="nav-section">Operations</div>
        <a href="schedule_management.php" class="nav-item"><i class="fa-solid fa-calendar-week"></i> <span>Schedule</span></a>
        <a href="#" class="nav-item"><i class="fa-solid fa-clock"></i> <span>Attendance</span></a>
        <a href="#" class="nav-item"><i class="fa-solid fa-money-check-dollar"></i> <span>Payroll</span></a>
    </div>
    <div class="sidebar-footer">
        <a href="../../logout.php" class="signout-btn" onclick="return confirm('Sign out?');"><i class="fa-solid fa-arrow-right-from-bracket"></i> <span>Sign Out</span></a>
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
        </div>
    </header>

    <main class="content-area">
        <div class="page-header">
            <div class="welcome-text">
                <h1 style="color: white; margin-bottom: 5px;">Welcome Back, <?php echo htmlspecialchars($firstname); ?>!</h1>
                <p style="color: rgba(255,255,255,0.8);">Overview for <?php echo date('F d, Y'); ?></p>
            </div>
        </div>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px;">
            <div class="table-container" style="padding:25px; border-left: 5px solid var(--primary-orange); display:flex; justify-content:space-between; align-items:center;">
                <div>
                    <p style="font-size:0.7rem; font-weight:700; text-transform:uppercase; color:#8c7e7a;">Total Staff</p>
                    <h2 style="font-size:2.2rem; margin:5px 0; color:var(--dark-brown);"><?php echo $total_employees; ?></h2>
                </div>
                <i class="fa-solid fa-users fa-3x" style="color: var(--primary-orange); opacity: 0.2;"></i>
            </div>
            <div class="table-container" style="padding:25px; border-left: 5px solid #3498db; display:flex; justify-content:space-between; align-items:center;">
                <div>
                    <p style="font-size:0.7rem; font-weight:700; text-transform:uppercase; color:#8c7e7a;">Reservations</p>
                    <h2 style="font-size:2.2rem; margin:5px 0; color:var(--dark-brown);"><?php echo $total_reservations; ?></h2>
                </div>
                <i class="fa-solid fa-calendar-day fa-3x" style="color: #3498db; opacity: 0.2;"></i>
            </div>
            <div class="table-container" style="padding:25px; border-left: 5px solid #9b59b6; display:flex; justify-content:space-between; align-items:center;">
                <div>
                    <p style="font-size:0.7rem; font-weight:700; text-transform:uppercase; color:#8c7e7a;">Top Category</p>
                    <h2 style="font-size:1.8rem; margin:5px 0; color:var(--dark-brown);"><?php echo htmlspecialchars($popular_cat); ?></h2>
                </div>
                <i class="fa-solid fa-utensils fa-3x" style="color: #9b59b6; opacity: 0.2;"></i>
            </div>
        </div>
    </main>
</div>
</body>
</html>