<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {
    header("Location: /capstone/login/login_register.php"); 
    exit();
}
include "../../connection.php"; 

$firstname = $_SESSION['firstname'] ?? "Admin";
$role = $_SESSION['role'] ?? "Administrator"; 

// 1. Capture the Branch Filter from the URL (default to All)
$filter_branch = $_GET['branch_filter'] ?? 'All';

// 2. Base JOIN query to get Customer Details + Reservation Data
$res_sql = "SELECT r.*, c.firstname, c.lastname, c.email, c.phone 
            FROM reservation_tbl r 
            JOIN customer_tbl c ON r.customer_id = c.customer_id";

// 3. Apply Branch Filtering logic if not "All"
if ($filter_branch !== 'All') {
    $res_sql .= " WHERE r.branch = '" . mysqli_real_escape_string($conn, $filter_branch) . "'";
}

// 4. Order by Status (Pending first) then Date/Time
$res_sql .= " ORDER BY 
                CASE WHEN r.status = 'Pending' THEN 1 
                     WHEN r.status = 'Confirmed' THEN 2 
                     ELSE 3 END, 
                r.reservation_date ASC, r.reservation_time ASC";

$res_q = mysqli_query($conn, $res_sql);

// 5. Calculate Summary Totals for the current view
$total_guests_in_view = 0;
$total_res_count = mysqli_num_rows($res_q);

while($temp_row = mysqli_fetch_assoc($res_q)) {
    $total_guests_in_view += (int)$temp_row['number_of_guests'];
}
mysqli_data_seek($res_q, 0); // Reset result pointer so the table loop works below
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservations | OPO</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        /* PRINT SPECIFIC STYLES */
        @media print {
            .sidebar, .top-bar, .header-actions, .action-group, .sidebar-footer, .btn-circle {
                display: none !important;
            }
            .main-content { margin-left: 0 !important; background: white !important; }
            .content-area { margin-top: 0 !important; padding: 0 !important; }
            .page-header h1 { color: black !important; }
            .table-container { box-shadow: none !important; border: 1px solid #eee; }
            .badge, .date-tag, .time-tag { border: 1px solid #ccc !important; background: none !important; color: black !important; }
            .summary-report-footer { display: flex !important; border-top: 2px solid black !important; margin-top: 30px; }
        }
    </style>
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
                <p style="color: rgba(255,255,255,0.8);">Viewing: <strong><?php echo $filter_branch; ?> Branch</strong></p>
            </div>
            <div class="header-actions">
                <button onclick="window.print();" class="btn-add" style="background: var(--dark-brown); border: 1px solid var(--sidebar-hover);">
                    <i class="fa-solid fa-print"></i> <span>Print</span>
                </button>

                <form method="GET" id="branchForm">
                    <div class="search-box">
                        <i class="fa-solid fa-shop" style="color: var(--primary-orange);"></i>
                        <select name="branch_filter" onchange="this.form.submit()" 
                                style="background: none; border: none; color: white; outline: none; cursor: pointer; width: 140px; font-weight: 600;">
                            <option value="All" style="color: black;" <?php echo $filter_branch == 'All' ? 'selected' : ''; ?>>All Branches</option>
                            <option value="Main" style="color: black;" <?php echo $filter_branch == 'Main' ? 'selected' : ''; ?>>Main Branch</option>
                            <option value="Express" style="color: black;" <?php echo $filter_branch == 'Express' ? 'selected' : ''; ?>>Express Branch</option>
                        </select>
                    </div>
                </form>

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
                        <th>Branch</th>
                        <th>Schedule</th>
                        <th>Pax</th>
                        <th>Status</th>
                        <th style="text-align: right;">Action Control</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($res_q) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($res_q)): ?>
                        <tr class="res-row">
                            <td>
                                <div class="guest-info-cell">
                                    <strong><?php echo htmlspecialchars($row['firstname'] . " " . $row['lastname']); ?></strong>
                                    <span class="sub-text"><i class="fa-solid fa-phone fa-xs"></i> <?php echo htmlspecialchars($row['phone']); ?></span>
                                    <span class="sub-text"><i class="fa-solid fa-envelope fa-xs"></i> <?php echo htmlspecialchars($row['email']); ?></span>
                                </div>
                            </td>
                            <td><span class="badge role"><?php echo htmlspecialchars($row['branch'] ?? 'Main'); ?></span></td>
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

                                        <button type="submit" name="delete_res" value="1" class="btn-circle delete" onclick="return confirm('Permanently delete?')" title="Delete Log">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6" style="text-align:center; padding: 50px; color: #888;">No reservations found for this criteria.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="summary-report-footer" style="margin-top: 20px; padding: 25px; background: white; border-radius: 12px; display: flex; justify-content: flex-end; gap: 50px; border-top: 3px solid var(--primary-orange);">
            <div style="text-align: right;">
                <p style="font-size:0.7rem; font-weight:700; text-transform:uppercase; color:#8c7e7a;">Total Reservations</p>
                <h2 style="color:var(--dark-brown);"><?php echo $total_res_count; ?></h2>
            </div>
            <div style="text-align: right;">
                <p style="font-size:0.7rem; font-weight:700; text-transform:uppercase; color:#8c7e7a;">Total Pax (Guests)</p>
                <h2 style="color:var(--primary-orange);"><?php echo $total_guests_in_view; ?></h2>
            </div>
        </div>
    </main>
</div>

<script>
// Original function maintained for live searching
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