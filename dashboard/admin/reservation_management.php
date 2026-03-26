<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {
    header("Location: /capstone/login/login_register.php"); 
    exit();
}
include "../../connection.php"; 

$firstname = $_SESSION['firstname'] ?? "Admin";
$role = $_SESSION['role'] ?? "Administrator"; 

// JOIN query to get Customer Details + Reservation Data
$res_sql = "SELECT r.*, c.firstname, c.lastname, c.email, c.phone 
            FROM reservation_tbl r 
            JOIN customer_tbl c ON r.customer_id = c.customer_id 
            ORDER BY 
                CASE WHEN r.status = 'Pending' THEN 1 
                     WHEN r.status = 'Confirmed' THEN 2 
                     ELSE 3 END, 
                r.reservation_date ASC, r.reservation_time ASC";
$res_q = mysqli_query($conn, $res_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservations | OPO</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="sidebar">
    <div class="sidebar-header">
        <img src="../../assets/logo.png" alt="OPO Logo" class="form-logo">
    </div>

    <div class="nav-container">
        <a href="dashboard.php" class="nav-item">
            <i class="fa-solid fa-chart-line"></i> <span>Dashboard</span>
        </a>
        <div class="nav-section">Management</div>
        <a href="user_management.php" class="nav-item">
            <i class="fa-solid fa-user-shield"></i> <span>User</span>
        </a>
        <a href="manage_employee.php" class="nav-item">
            <i class="fa-solid fa-users-gear"></i> <span>Employee</span>
        </a>
        <a href="reservation_management.php" class="nav-item active">
            <i class="fa-solid fa-calendar-check"></i> <span>Reservation</span>
        </a>
        <a href="menu_management.php" class="nav-item">
            <i class="fa-solid fa-utensils"></i> <span>Menu</span>
        </a>
        
        <div class="nav-section">Operations</div>
        <a href="schedule_management.php" class="nav-item">
            <i class="fa-solid fa-calendar-week"></i> <span>Schedule</span>
        </a>
        <a href="#" class="nav-item"><i class="fa-solid fa-clock"></i> <span>Attendance</span></a>
        <a href="#" class="nav-item"><i class="fa-solid fa-money-check-dollar"></i> <span>Payroll</span></a>
    </div>

    <div class="sidebar-footer">
        <a href="../../logout.php" class="signout-btn" onclick="return confirm('Sign out?');">
            <i class="fa-solid fa-arrow-right-from-bracket"></i> <span>Sign Out</span>
        </a>
    </div>
</nav>

<div class="main-content">
    <header class="top-bar">
        <div class="nav-title">Reservation Management</div>
        <div class="profile-section">
            <!-- Notification Icon Restored Here -->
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
                <h1 style="color: white; margin-bottom: 5px;">Guest List</h1>
                <p style="color: rgba(255,255,255,0.8);">Manage incoming requests and guest history.</p>
            </div>
            <div class="header-actions">
                <div class="search-box">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" id="resSearch" onkeyup="filterRes()" placeholder="Search guest name...">
                </div>
            </div>
        </div>

        <div class="table-container">
            <table id="resTable">
                <thead>
                    <tr>
                        <th>Guest Info</th>
                        <th>Reservation Schedule</th>
                        <th>Pax</th>
                        <th>Status</th>
                        <th style="text-align: right;">Action Control</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($res_q)): ?>
                    <tr class="res-row">
                        <td>
                            <div class="guest-info-cell">
                                <strong><?php echo htmlspecialchars($row['firstname'] . " " . $row['lastname']); ?></strong>
                                <span class="sub-text"><i class="fa-solid fa-phone fa-xs"></i> <?php echo htmlspecialchars($row['phone']); ?></span>
                                <span class="sub-text"><i class="fa-solid fa-envelope fa-xs"></i> <?php echo htmlspecialchars($row['email']); ?></span>
                            </div>
                        </td>
                        <td>
                            <div class="schedule-block">
                                <div class="date-tag"><?php echo date('M d, Y', strtotime($row['reservation_date'])); ?></div>
                                <div class="time-tag"><?php echo date('h:i A', strtotime($row['reservation_time'])); ?></div>
                            </div>
                        </td>
                        <td><span class="guest-pax"><b><?php echo $row['number_of_guests']; ?></b> Guests</span></td>
                        <td>
                            <div class="status-cell">
                                <span class="status-dot <?php echo strtolower($row['status']); ?>"></span>
                                <span class="status-text"><?php echo $row['status']; ?></span>
                            </div>
                        </td>
                        <td style="text-align: right;">
                            <div class="action-group">
                                <form action="update_status.php" method="POST" style="display: inline-flex; gap: 8px;">
                                    <input type="hidden" name="res_id" value="<?php echo $row['reservation_id']; ?>">
                                    
                                    <?php if($row['status'] == 'Pending'): ?>
                                        <button type="submit" name="status" value="Confirmed" class="btn-circle approve" title="Approve"><i class="fa-solid fa-check"></i></button>
                                        <button type="submit" name="status" value="Cancelled" class="btn-circle decline" title="Decline"><i class="fa-solid fa-xmark"></i></button>
                                    <?php elseif($row['status'] == 'Confirmed'): ?>
                                        <button type="submit" name="status" value="Completed" class="btn-circle complete" title="Mark Done"><i class="fa-solid fa-utensils"></i></button>
                                    <?php endif; ?>

                                    <button type="submit" name="delete_res" value="1" class="btn-circle delete" onclick="return confirm('Permanently delete this record?')" title="Delete Log">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

<script>
function filterRes() {
    let input = document.getElementById('resSearch').value.toLowerCase();
    let rows = document.querySelectorAll('.res-row');
    rows.forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(input) ? "" : "none";
    });
}
</script>
</body>
</html>