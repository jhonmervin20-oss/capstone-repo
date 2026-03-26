<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {
    header("Location: /capstone/login/login_register.php"); 
    exit();
}
include "../../connection.php"; 

$firstname = $_SESSION['firstname'] ?? "Admin";
$role = $_SESSION['role'] ?? "Administrator"; 

$sched_sql = "SELECT s.*, e.firstname, e.lastname, e.role 
              FROM schedule_tbl s 
              JOIN employee_tbl e ON s.employee_id = e.employee_id 
              ORDER BY s.work_date DESC, s.shift_start ASC";
$sched_q = mysqli_query($conn, $sched_sql);

$employees_q = mysqli_query($conn, "SELECT employee_id, firstname, lastname FROM employee_tbl ORDER BY firstname ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Schedule Management | OPO</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="sidebar">
    <div class="sidebar-header"><img src="../../assets/logo.png" class="form-logo"></div>
    <div class="nav-container">
        <a href="dashboard.php" class="nav-item"><i class="fa-solid fa-chart-line"></i> <span>Dashboard</span></a>
        <div class="nav-section">Management</div>
        <a href="user_management.php" class="nav-item"><i class="fa-solid fa-user-shield"></i> <span>User</span></a>
        <a href="manage_employee.php" class="nav-item"><i class="fa-solid fa-users-gear"></i> <span>Employee</span></a>
        <a href="reservation_management.php" class="nav-item"><i class="fa-solid fa-calendar-check"></i> <span>Reservation</span></a>
        <a href="menu_management.php" class="nav-item"><i class="fa-solid fa-utensils"></i> <span>Menu</span></a>
        <div class="nav-section">Operations</div>
        <a href="schedule_management.php" class="nav-item active"><i class="fa-solid fa-calendar-week"></i> <span>Schedule</span></a>
        <a href="#" class="nav-item"><i class="fa-solid fa-clock"></i> <span>Attendance</span></a>
        <a href="#" class="nav-item"><i class="fa-solid fa-money-check-dollar"></i> <span>Payroll</span></a>
    </div>
    <div class="sidebar-footer">
        <a href="../../logout.php" class="signout-btn" onclick="return confirm('Sign out?');"><i class="fa-solid fa-arrow-right-from-bracket"></i> <span>Sign Out</span></a>
    </div>
</nav>

<div class="main-content">
    <header class="top-bar">
        <div class="nav-title">Work Schedule</div>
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
                <h1 style="color: white; margin-bottom: 5px;">Employee Roster</h1>
                <p style="color: rgba(255,255,255,0.8);">Manage shifts and daily assignments.</p>
            </div>
            <button class="btn-add" onclick="document.getElementById('schedModal').style.display='flex'">
                <i class="fa-solid fa-plus"></i> Create Schedule
            </button>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr><th>Staff Member</th><th>Date</th><th>Shift Hours</th><th>Notes</th><th style="text-align:right;">Action</th></tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($sched_q)): ?>
                    <tr class="res-row">
                        <td><strong><?php echo htmlspecialchars($row['firstname']." ".$row['lastname']); ?></strong></td>
                        <td><div class="date-tag"><?php echo date('M d, Y', strtotime($row['work_date'])); ?></div></td>
                        <td><?php echo date('h:i A', strtotime($row['shift_start']))." - ".date('h:i A', strtotime($row['shift_end'])); ?></td>
                        <td><i><?php echo htmlspecialchars($row['notes'] ?: '---'); ?></i></td>
                        <td style="text-align:right;">
                            <form action="process_schedule.php" method="POST">
                                <input type="hidden" name="schedule_id" value="<?php echo $row['schedule_id']; ?>">
                                <button type="submit" name="delete_sched" style="color:#ea5455; background:none; border:none; cursor:pointer;"><i class="fa-solid fa-trash-can"></i></button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

<div id="schedModal" class="modal">
    <div class="modal-content" style="width: 450px;">
        <div class="modal-header">
            <h2>Assign New Shift</h2>
            <button class="close-modal" onclick="document.getElementById('schedModal').style.display='none'">&times;</button>
        </div>
        <form action="process_schedule.php" method="POST" style="margin-top:20px;">
            <div class="form-group">
                <label>Select Staff</label>
                <select name="employee_id" required style="width:100%; padding:10px; border-radius:8px; border:1px solid #ddd;">
                    <option value="" disabled selected>-- Choose --</option>
                    <?php mysqli_data_seek($employees_q, 0); while($emp = mysqli_fetch_assoc($employees_q)) {
                        echo "<option value='{$emp['employee_id']}'>{$emp['firstname']} {$emp['lastname']}</option>";
                    } ?>
                </select>
            </div>
            <div class="form-group"><label>Date</label><input type="date" name="work_date" required style="width:100%; padding:10px; border-radius:8px; border:1px solid #ddd;"></div>
            <div style="display:flex; gap:10px;">
                <div class="form-group" style="flex:1;"><label>Start</label><input type="time" name="shift_start" required style="width:100%; padding:10px; border-radius:8px; border:1px solid #ddd;"></div>
                <div class="form-group" style="flex:1;"><label>End</label><input type="time" name="shift_end" required style="width:100%; padding:10px; border-radius:8px; border:1px solid #ddd;"></div>
            </div>
            <div class="form-group"><label>Notes</label><input type="text" name="notes" placeholder="e.g. Counter" style="width:100%; padding:10px; border-radius:8px; border:1px solid #ddd;"></div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="document.getElementById('schedModal').style.display='none'">Cancel</button>
                <button type="submit" name="add_schedule" class="btn-save">Confirm</button>
            </div>
        </form>
    </div>
</div>
</body>
</html>