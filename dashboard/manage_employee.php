<?php
session_start();
include "../connection.php"; 

// Check if user is logged in, otherwise default to Admin
$firstname = $_SESSION['firstname'] ?? "Admin";
$role = $_SESSION['role'] ?? "Administrator"; 

// --- LOGIC: Add Employee ---
if (isset($_POST['add_employee'])) {
    $fname = mysqli_real_escape_string($conn, $_POST['firstname']);
    $mname = mysqli_real_escape_string($conn, $_POST['middlename']);
    $lname = mysqli_real_escape_string($conn, $_POST['lastname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $salary = mysqli_real_escape_string($conn, $_POST['salary']);
    $role_post = mysqli_real_escape_string($conn, $_POST['role']);
    $status = "Active";
    $pass  = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO employee_tbl (firstname, middlename, lastname, email, phone, salary, role, status, password, hire_date) 
            VALUES ('$fname', '$mname', '$lname', '$email', '$phone', '$salary', '$role_post', '$status', '$pass', NOW())";
    
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Employee added successfully!'); window.location='manage_employee.php';</script>";
    }
}

// --- LOGIC: Update Employee ---
if (isset($_POST['update_employee'])) {
    $id = $_POST['employee_id'];
    $fname = mysqli_real_escape_string($conn, $_POST['firstname']);
    $mname = mysqli_real_escape_string($conn, $_POST['middlename']);
    $lname = mysqli_real_escape_string($conn, $_POST['lastname']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $salary = mysqli_real_escape_string($conn, $_POST['salary']);
    $role_update = mysqli_real_escape_string($conn, $_POST['role']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    $sql = "UPDATE employee_tbl SET firstname='$fname', middlename='$mname', lastname='$lname', phone='$phone', salary='$salary', role='$role_update', status='$status' WHERE employee_id='$id'";
    
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Update successful!'); window.location='manage_employee.php';</script>";
    }
}

// --- LOGIC: Delete Employee ---
if (isset($_GET['delete'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete']);
    mysqli_query($conn, "DELETE FROM employee_tbl WHERE employee_id='$id'");
    header("Location: manage_employee.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM employee_tbl ORDER BY employee_id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Employee | CORE-SYS</title>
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
            <a href="manage_employee.php" class="nav-item active"><i class="fa-solid fa-users-gear"></i> Employee</a>
            <a href="#" class="nav-item"><i class="fa-solid fa-users"></i> Customer</a>
            <a href="#" class="nav-item"><i class="fa-solid fa-calendar-check"></i> Reservation</a>
            <a href="#" class="nav-item"><i class="fa-solid fa-cart-shopping"></i> POS</a>
            <a href="#" class="nav-item"><i class="fa-solid fa-boxes-stacked"></i> Inventory</a>
            
            <div class="nav-section">Operations</div>
            <a href="#" class="nav-item"><i class="fa-solid fa-clock"></i> Attendance</a>
            <a href="#" class="nav-item"><i class="fa-solid fa-calendar-week"></i> Schedule</a>
            <a href="#" class="nav-item"><i class="fa-solid fa-money-check-dollar"></i> Payroll</a>
        </div>
    </nav>

    <div class="main-content">
        <header class="top-bar">
            <div class="nav-title">Staff Management</div>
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
                    <h1 style="color: white; margin-bottom: 5px;">Staff Directory</h1>
                    <p style="color: rgba(255,255,255,0.8);">Manage and monitor your team members here.</p>
                </div>
                <button class="btn-add" onclick="openModal('addModal')">
                    <i class="fa-solid fa-plus"></i> Add New Staff
                </button>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Full Name</th>
                            <th>Role</th>
                            <th>Phone</th>
                            <th>Salary</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><strong><?php echo $row['firstname'] . " " . $row['lastname']; ?></strong></td>
                            <td><?php echo $row['role']; ?></td>
                            <td><?php echo $row['phone']; ?></td>
                            <td>₱<?php echo number_format($row['salary'], 2); ?></td>
                            <td style="font-weight: 700; color: <?php echo ($row['status'] == 'Active' ? '#22c55e' : '#ef4444'); ?>">
                                <?php echo $row['status']; ?>
                            </td>
                            <td>
                                <button onclick='openEditModal(<?php echo json_encode($row); ?>)' style="background:none; border:none; color:var(--primary-orange); cursor:pointer;">
                                    <i class="fa-solid fa-pen-to-square fa-lg"></i>
                                </button>
                                <a href="?delete=<?php echo $row['employee_id']; ?>" style="color:#ef4444; margin-left:15px;" onclick="return confirm('Delete this record?')">
                                    <i class="fa-solid fa-trash fa-lg"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <div id="addModal" class="modal">
        <div class="modal-content">
            <h2 style="color: var(--dark-brown); margin-bottom: 20px;">Register New Employee</h2>
            <form method="POST">
                <div class="form-row">
                    <div class="form-group"><label>First Name</label><input type="text" name="firstname" required></div>
                    <div class="form-group"><label>Middle Name</label><input type="text" name="middlename"></div>
                </div>
                <div class="form-group"><label>Last Name</label><input type="text" name="lastname" required></div>
                <div class="form-row">
                    <div class="form-group"><label>Email</label><input type="email" name="email" required></div>
                    <div class="form-group"><label>Phone</label><input type="text" name="phone" required></div>
                </div>
                <div class="form-row">
                    <div class="form-group"><label>Salary</label><input type="number" step="0.01" name="salary"></div>
                    <div class="form-group">
                        <label>Role</label>
                        <select name="role">
                            <option>Manager</option><option>Chef</option><option>Waiter</option><option>Cashier</option><option>Admin</option>
                        </select>
                    </div>
                </div>
                <div class="form-group"><label>Password</label><input type="text" name="password" value="OPO-2026-STAFF" required></div>
                <button type="submit" name="add_employee" class="save-btn">Save Employee</button>
                <p onclick="closeModal('addModal')" style="text-align:center; margin-top:15px; cursor:pointer; color:#999;">Cancel</p>
            </form>
        </div>
    </div>

    <div id="editModal" class="modal">
        <div class="modal-content">
            <h2 style="color: var(--dark-brown); margin-bottom: 20px;">Update Staff Info</h2>
            <form method="POST">
                <input type="hidden" name="employee_id" id="edit_id">
                <div class="form-row">
                    <div class="form-group"><label>First Name</label><input type="text" name="firstname" id="edit_fname" required></div>
                    <div class="form-group"><label>Middle Name</label><input type="text" name="middlename" id="edit_mname"></div>
                </div>
                <div class="form-group"><label>Last Name</label><input type="text" name="lastname" id="edit_lname" required></div>
                <div class="form-row">
                    <div class="form-group"><label>Phone</label><input type="text" name="phone" id="edit_phone" required></div>
                    <div class="form-group"><label>Salary</label><input type="number" step="0.01" name="salary" id="edit_salary"></div>
                </div>
                <div class="form-row">
                    <div class="form-group"><label>Role</label>
                        <select name="role" id="edit_role">
                            <option>Manager</option><option>Chef</option><option>Waiter</option><option>Cashier</option><option>Admin</option>
                        </select>
                    </div>
                    <div class="form-group"><label>Status</label>
                        <select name="status" id="edit_status">
                            <option value="Active">Active</option><option value="Inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <button type="submit" name="update_employee" class="save-btn">Update Profile</button>
                <p onclick="closeModal('editModal')" style="text-align:center; margin-top:15px; cursor:pointer; color:#999;">Cancel</p>
            </form>
        </div>
    </div>

    <script>
        function openModal(id) { document.getElementById(id).style.display = 'flex'; }
        function closeModal(id) { document.getElementById(id).style.display = 'none'; }
        function openEditModal(data) {
            document.getElementById('edit_id').value = data.employee_id;
            document.getElementById('edit_fname').value = data.firstname;
            document.getElementById('edit_mname').value = data.middlename;
            document.getElementById('edit_lname').value = data.lastname;
            document.getElementById('edit_phone').value = data.phone;
            document.getElementById('edit_salary').value = data.salary;
            document.getElementById('edit_role').value = data.role;
            document.getElementById('edit_status').value = data.status;
            openModal('editModal');
        }
    </script>
</body>
</html>