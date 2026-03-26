<?php
session_start();

// Security Check
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {
    header("Location: /capstone/login/login_register.php"); 
    exit();
}

include "../../connection.php"; 

// Get User Info for Top Bar
$firstname = $_SESSION['firstname'] ?? "Admin";
$role = $_SESSION['role'] ?? "Administrator"; 

// 1. Fetch Customers
$customer_q = mysqli_query($conn, "SELECT * FROM customer_tbl ORDER BY created_at DESC");

// 2. Fetch Employees (Staff)
$employee_q = mysqli_query($conn, "SELECT * FROM employee_tbl ORDER BY role ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Directory | OPO</title>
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
        <a href="users.php" class="nav-item active">
            <i class="fa-solid fa-user-shield"></i> <span>User</span>
        </a>
        <a href="manage_employee.php" class="nav-item">
            <i class="fa-solid fa-users-gear"></i> <span>Employee</span>
        </a>
        <a href="reservation_management.php" class="nav-item">
            <i class="fa-solid fa-calendar-check"></i> <span>Reservation</span>
        </a>
        <a href="menu_management.php" class="nav-item">
            <i class="fa-solid fa-utensils"></i> <span>Menu</span>
        </a>
        
        <div class="nav-section">Operations</div>
        <a href="#" class="nav-item">
            <i class="fa-solid fa-clock"></i> <span>Attendance</span>
        </a>
        <a href="schedule_management.php" class="nav-item">
            <i class="fa-solid fa-calendar-week"></i> <span>Schedule</span>
        </a>
        <a href="#" class="nav-item">
            <i class="fa-solid fa-money-check-dollar"></i> <span>Payroll</span>
        </a>
    </div>

    <div class="sidebar-footer">
        <a href="../../logout.php" class="signout-btn" onclick="return confirm('Are you sure you want to sign out?');">
            <i class="fa-solid fa-arrow-right-from-bracket"></i> <span>Sign Out</span>
        </a>
    </div>
</nav>

<div class="main-content">
    <header class="top-bar">
        <div class="nav-title">User Management</div>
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
                <h1 style="color: white; margin-bottom: 5px;">User Directory</h1>
                <p style="color: rgba(255,255,255,0.7);">Manage all customer accounts and internal staff access.</p>
            </div>
            <div class="header-actions">
                <div class="search-box">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" id="userSearch" placeholder="Search name or email..." onkeyup="filterUsers()">
                </div>
            </div>
        </div>

        <div class="section-label">
            <i class="fa-solid fa-person-walking-luggage"></i> 
            <span>Customer Database</span>
            <span class="count-badge"><?php echo mysqli_num_rows($customer_q); ?> Total</span>
        </div>
        
        <div class="table-container" style="margin-bottom: 40px;">
            <table id="customerTable">
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Contact</th>
                        <th>Joined</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($customer_q)): ?>
                    <tr class="user-row">
                        <td>
                            <div class="user-meta">
                                <div class="avatar-sm"><?php echo strtoupper($row['firstname'][0]); ?></div>
                                <div>
                                    <strong><?php echo htmlspecialchars($row['firstname'] . " " . $row['lastname']); ?></strong>
                                    <span class="sub-text">ID: #C-<?php echo $row['customer_id']; ?></span>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="contact-cell">
                                <span style="display:block; font-size: 0.85rem;"><i class="fa-solid fa-envelope" style="width: 15px;"></i> <?php echo $row['email']; ?></span>
                                <span style="display:block; font-size: 0.85rem;"><i class="fa-solid fa-phone" style="width: 15px;"></i> <?php echo $row['phone']; ?></span>
                            </div>
                        </td>
                        <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                        <td style="text-align: right;">
                            <button class="action-icon edit"><i class="fa-solid fa-pen-to-square"></i></button>
                            <button class="action-icon delete"><i class="fa-solid fa-trash-can"></i></button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <div class="section-label">
            <i class="fa-solid fa-user-tie"></i> 
            <span>Staff Directory</span>
            <span class="count-badge"><?php echo mysqli_num_rows($employee_q); ?> Members</span>
        </div>

        <div class="table-container">
            <table id="employeeTable">
                <thead>
                    <tr>
                        <th>Staff Member</th>
                        <th>Role & Status</th>
                        <th>Email</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($employee_q)): ?>
                    <tr class="user-row">
                        <td>
                            <div class="user-meta">
                                <i class="fa-solid fa-circle-user fa-2xl" style="color: var(--primary-orange); opacity: 0.5;"></i>
                                <div>
                                    <strong><?php echo htmlspecialchars($row['firstname'] . " " . $row['lastname']); ?></strong>
                                    <span class="sub-text">Staff ID: #EMP-<?php echo $row['employee_id']; ?></span>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <span class="badge role"><?php echo $row['role']; ?></span>
                                <span class="status-dot <?php echo strtolower($row['status']); ?>"></span>
                                <span style="font-size: 0.8rem; font-weight: 600;"><?php echo $row['status']; ?></span>
                            </div>
                        </td>
                        <td><?php echo $row['email']; ?></td>
                        <td style="text-align: right;">
                            <button class="action-icon edit"><i class="fa-solid fa-sliders"></i></button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

<script>
function filterUsers() {
    let input = document.getElementById('userSearch').value.toLowerCase();
    let rows = document.querySelectorAll('.user-row');
    
    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(input) ? "" : "none";
    });
}
</script>
<div id="userModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2 id="modalTitle" style="color: var(--dark-brown);">Add New User</h2>
            <button class="close-modal" onclick="closeModal()">&times;</button>
        </div>
        <hr style="border: 0; border-top: 1px solid #eee; margin: 15px 0;">
        
        <form id="userForm" method="POST" action="process_user.php">
            <div class="form-group">
                <label>User Type</label>
                <select name="user_type" id="user_type" onchange="toggleRoleField()" required>
                    <option value="Customer">Customer</option>
                    <option value="Staff">Staff / Employee</option>
                </select>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div class="form-group">
                    <label>First Name</label>
                    <input type="text" name="firstname" required placeholder="Enter first name">
                </div>
                <div class="form-group">
                    <label>Last Name</label>
                    <input type="text" name="lastname" required placeholder="Enter last name">
                </div>
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" required placeholder="email@example.com">
            </div>

            <div class="form-group">
                <label>Phone Number</label>
                <input type="text" name="phone" required placeholder="09123456789">
            </div>

            <div id="roleField" class="form-group" style="display: none;">
                <label>Staff Role</label>
                <select name="role">
                    <option value="Waiter">Waiter</option>
                    <option value="Chef">Chef</option>
                    <option value="Cashier">Cashier</option>
                    <option value="Manager">Manager</option>
                    <option value="Admin">Admin</option>
                </select>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required placeholder="Minimum 8 characters">
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal()">Cancel</button>
                <button type="submit" name="save_user" class="btn-save">Save User</button>
            </div>
        </form>
    </div>
</div>

<script>
// Modal Logic
function openAddModal() {
    document.getElementById('userModal').style.display = 'flex';
    document.getElementById('modalTitle').innerText = "Add New User";
}

function closeModal() {
    document.getElementById('userModal').style.display = 'none';
    document.getElementById('userForm').reset();
}

// Show/Hide Role selection based on User Type
function toggleRoleField() {
    const type = document.getElementById('user_type').value;
    const roleField = document.getElementById('roleField');
    roleField.style.display = (type === 'Staff') ? 'block' : 'none';
}

// Close modal if user clicks outside of it
window.onclick = function(event) {
    if (event.target == document.getElementById('userModal')) {
        closeModal();
    }
}
</script>
</body>
</html>