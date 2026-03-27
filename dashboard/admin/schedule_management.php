<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {
    header("Location: /capstone/login/login_register.php"); 
    exit();
}
include "../../connection.php"; 

// --- FORM PROCESSING (Moved to top for proper header redirects) ---
if (isset($_POST['add_schedule'])) {
    $emp_id = $_POST['employee_id'];
    $date   = $_POST['work_date'];
    $start  = $_POST['shift_start'];
    $end    = $_POST['shift_end'];
    $notes  = mysqli_real_escape_string($conn, $_POST['notes']);

    $check = mysqli_query($conn, "SELECT * FROM schedule_tbl WHERE employee_id = '$emp_id' AND work_date = '$date'");
    
    if (mysqli_num_rows($check) > 0) {
        echo "<script>alert('Staff member already has a shift on this date!'); window.location.href='schedule_management.php';</script>";
    } else {
        $sql = "INSERT INTO schedule_tbl (employee_id, work_date, shift_start, shift_end, notes) 
                VALUES ('$emp_id', '$date', '$start', '$end', '$notes')";
        if (mysqli_query($conn, $sql)) {
            header("Location: schedule_management.php?success=1");
            exit();
        }
    }
}

if (isset($_POST['delete_sched'])) {
    $id = $_POST['schedule_id'];
    mysqli_query($conn, "DELETE FROM schedule_tbl WHERE schedule_id = '$id'");
    header("Location: schedule_management.php?deleted=1");
    exit();
}
// ------------------------------------------------------------------

$firstname = $_SESSION['firstname'] ?? "Admin";
$role = $_SESSION['role'] ?? "Administrator"; 

// Weekly Calendar Logic
$week_param = $_GET['week'] ?? date('Y-m-d', strtotime('monday this week'));
$week_start = date('Y-m-d', strtotime($week_param));
$week_end   = date('Y-m-d', strtotime($week_start . ' + 6 days'));
$prev_week  = date('Y-m-d', strtotime($week_start . ' - 1 week'));
$next_week  = date('Y-m-d', strtotime($week_start . ' + 1 week'));
$today_week = date('Y-m-d', strtotime('monday this week'));

// Fetch Employees
$employees_q = mysqli_query($conn, "SELECT employee_id, firstname, lastname FROM employee_tbl ORDER BY firstname ASC");
$employees = [];
while($emp = mysqli_fetch_assoc($employees_q)) {
    $employees[] = $emp;
}

// Fetch Schedules for the current week range
$sched_sql = "SELECT * FROM schedule_tbl 
              WHERE work_date BETWEEN '$week_start' AND '$week_end'";
$sched_q = mysqli_query($conn, $sched_sql);

// Map schedules into a 2D array: [employee_id][date] = schedule_data
$schedules = [];
while($row = mysqli_fetch_assoc($sched_q)) {
    $schedules[$row['employee_id']][$row['work_date']] = $row;
}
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
    <div class="sidebar-header"><img src="../../assets/logo.png" class="form-logo" alt="Logo"></div>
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
                <h1 style="color: white; margin-bottom: 5px;">Weekly Roster</h1>
                <p style="color: rgba(255,255,255,0.8);">Click any empty cell to assign a shift.</p>
            </div>
            
            <div class="calendar-controls">
                <div class="date-navigator">
                    <a href="?week=<?= $prev_week ?>" class="btn-nav"><i class="fa-solid fa-arrow-left"></i></a>
                    <span class="current-date-range">
                        <?= date('M d', strtotime($week_start)) ?> - <?= date('M d, Y', strtotime($week_end)) ?>
                    </span>
                    <a href="?week=<?= $next_week ?>" class="btn-nav"><i class="fa-solid fa-arrow-right"></i></a>
                    <a href="?week=<?= $today_week ?>" class="btn-today">Today</a>
                </div>
                <button class="btn-add" onclick="openSchedModal('', '')">
                    <i class="fa-solid fa-plus"></i> Add Schedule
                </button>
            </div>
        </div>

        <div class="table-container calendar-wrapper">
            <table class="calendar-table">
                <thead>
                    <tr>
                        <th class="member-col-header">Members</th>
                        <?php 
                        // Render 7 days of the week headers
                        for($i=0; $i<7; $i++): 
                            $current_date = date('Y-m-d', strtotime($week_start . " +$i days"));
                            $is_today = ($current_date == date('Y-m-d')) ? 'today-highlight' : '';
                        ?>
                            <th class="<?= $is_today ?>">
                                <div class="day-number"><?= date('d', strtotime($current_date)) ?></div>
                                <div class="day-name"><?= date('D', strtotime($current_date)) ?></div>
                            </th>
                        <?php endfor; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($employees as $emp): ?>
                        <tr>
                            <td class="member-col">
                                <div class="member-info">
                                    <i class="fa-solid fa-circle-user fa-lg" style="color:#aaa;"></i>
                                    <strong><?= htmlspecialchars($emp['firstname'] . ' ' . $emp['lastname']) ?></strong>
                                </div>
                            </td>
                            <?php 
                            // Render 7 cells per employee
                            for($i=0; $i<7; $i++): 
                                $current_date = date('Y-m-d', strtotime($week_start . " +$i days"));
                                $has_shift = isset($schedules[$emp['employee_id']][$current_date]);
                            ?>
                                <td class="calendar-cell" onclick="openSchedModal('<?= $emp['employee_id'] ?>', '<?= $current_date ?>')">
                                    <?php if($has_shift): 
                                        $shift = $schedules[$emp['employee_id']][$current_date];
                                    ?>
                                        <div class="shift-block" title="Notes: <?= htmlspecialchars($shift['notes']) ?>">
                                            <div class="shift-details">
                                                <span class="shift-label">Shift</span>
                                                <span class="shift-time">
                                                    <?= date('g:ia', strtotime($shift['shift_start'])) ?> - <?= date('g:ia', strtotime($shift['shift_end'])) ?>
                                                </span>
                                            </div>
                                            <form action="schedule_management.php" method="POST" class="delete-form">
                                                <input type="hidden" name="schedule_id" value="<?= $shift['schedule_id']; ?>">
                                                <button type="submit" name="delete_sched" class="btn-delete-shift" onclick="event.stopPropagation(); return confirm('Remove this shift?');">
                                                    <i class="fa-solid fa-times"></i>
                                                </button>
                                            </form>
                                        </div>
                                    <?php else: ?>
                                        <div class="add-shift-hint">+ Add</div>
                                    <?php endif; ?>
                                </td>
                            <?php endfor; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

<!-- Schedule Modal -->
<div id="schedModal" class="modal">
    <div class="modal-content" style="width: 450px;">
        <div class="modal-header">
            <h2>Assign Shift</h2>
            <button class="close-modal" onclick="document.getElementById('schedModal').style.display='none'">&times;</button>
        </div>
        <form action="schedule_management.php" method="POST" style="margin-top:20px;">
            <div class="form-group">
                <label>Select Staff</label>
                <select name="employee_id" id="modal_employee_id" required style="width:100%; padding:10px; border-radius:8px; border:1px solid #ddd;">
                    <option value="" disabled selected>-- Choose --</option>
                    <?php foreach($employees as $emp): ?>
                        <option value="<?= $emp['employee_id'] ?>"><?= htmlspecialchars($emp['firstname'] . ' ' . $emp['lastname']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Date</label>
                <input type="date" name="work_date" id="modal_work_date" required style="width:100%; padding:10px; border-radius:8px; border:1px solid #ddd;">
            </div>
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

<script>
// Script to auto-fill modal when clicking on a specific cell
function openSchedModal(empId, dateStr) {
    document.getElementById('schedModal').style.display = 'flex';
    
    let empSelect = document.getElementById('modal_employee_id');
    let dateInput = document.getElementById('modal_work_date');
    
    if(empId) {
        empSelect.value = empId;
    } else {
        empSelect.value = ""; // Reset if clicking the main 'Add Schedule' button
    }
    
    if(dateStr) {
        dateInput.value = dateStr;
    } else {
        dateInput.value = ""; 
    }
}
</script>
</body>
</html>