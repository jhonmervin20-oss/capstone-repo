<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {
    header("Location: /capstone/login/login_register.php"); 
    exit();
}
include "../../connection.php"; 

$firstname = $_SESSION['firstname'] ?? "Admin";
$role = $_SESSION['role'] ?? "Administrator"; 

// Fetch menu items grouped by category for better organization
$menu_q = mysqli_query($conn, "SELECT * FROM menu_tbl ORDER BY category ASC, item_name ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Management | OPO</title>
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
        <a href="reservation_management.php" class="nav-item">
            <i class="fa-solid fa-calendar-check"></i> <span>Reservation</span>
        </a>
        <a href="menu_management.php" class="nav-item active">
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
            <i class="fa-solid fa-arrow-right-from-bracket"></i> 
            <span>Sign Out</span>
        </a>
    </div>
</nav>

<div class="main-content">
    <header class="top-bar">
        <div class="nav-title">Menu Management</div>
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
                <h1 style="color: white; margin-bottom: 5px;">Restaurant Menu</h1>
                <p style="color: rgba(255,255,255,0.8);">Add dishes, manage categories, and update prices.</p>
            </div>
            <div class="header-actions" style="display: flex; gap: 15px;">
                <div class="search-box">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" id="menuSearch" onkeyup="filterMenu()" placeholder="Search dishes...">
                </div>
                <button class="btn-add" onclick="document.getElementById('menuModal').style.display='flex'">
                    <i class="fa-solid fa-plus"></i> Add Item
                </button>
            </div>
        </div>

        <div class="table-container">
            <table id="menuTable">
                <thead>
                    <tr>
                        <th>Preview</th>
                        <th>Item Details</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($menu_q)): ?>
                    <tr class="menu-row">
                        <td>
                            <img src="../../assets/menu/<?php echo $row['image'] ?: 'default.png'; ?>" 
                                 alt="food" class="table-img">
                        </td>
                        <td>
                            <div class="item-info">
                                <strong><?php echo htmlspecialchars($row['item_name']); ?></strong>
                                <p class="sub-text"><?php echo htmlspecialchars($row['description']); ?></p>
                            </div>
                        </td>
                        <td><span class="badge category"><?php echo htmlspecialchars($row['category']); ?></span></td>
                        <td><strong class="price-tag">₱<?php echo number_format($row['price'], 2); ?></strong></td>
                        <td>
                            <div class="status-cell">
                                <span class="status-dot <?php echo (strtolower($row['status']) == 'available') ? 'active' : 'inactive'; ?>"></span>
                                <span><?php echo $row['status']; ?></span>
                            </div>
                        </td>
                        <td style="text-align: right;">
                            <button class="action-icon edit"><i class="fa-solid fa-pen-to-square"></i></button>
                            <button class="action-icon delete" onclick="return confirm('Delete this item?')"><i class="fa-solid fa-trash-can"></i></button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

<div id="menuModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Add New Menu Item</h2>
            <button class="close-modal" onclick="document.getElementById('menuModal').style.display='none'">&times;</button>
        </div>
        <form action="process_menu.php" method="POST" enctype="multipart/form-data" class="modern-form">
            <div class="form-group">
                <label>Upload Food Image</label>
                <div class="file-input-wrapper">
                    <input type="file" name="menu_image" accept="image/*" required>
                </div>
            </div>

            <div class="form-group">
                <label>Item Name</label>
                <input type="text" name="item_name" required placeholder="e.g., Spicy Buffalo Wings">
            </div>

            <div class="form-group">
                <label>Category (Type new or select)</label>
                <input type="text" name="category" list="category-list" required placeholder="Select category">
                <datalist id="category-list">
                    <?php 
                    $cat_list = mysqli_query($conn, "SELECT DISTINCT category FROM menu_tbl");
                    while($cat = mysqli_fetch_assoc($cat_list)) echo "<option value='".htmlspecialchars($cat['category'])."'>";
                    ?>
                </datalist>
            </div>

            <div class="form-group">
                <label>Price (PHP)</label>
                <input type="number" step="0.01" name="price" required placeholder="0.00">
            </div>

            <div class="form-group">
                <label>Short Description</label>
                <textarea name="description" rows="3" placeholder="Describe the ingredients or taste..."></textarea>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="document.getElementById('menuModal').style.display='none'">Cancel</button>
                <button type="submit" name="add_menu_item" class="btn-save">Save Dish</button>
            </div>
        </form>
    </div>
</div>

<script>
function filterMenu() {
    let input = document.getElementById('menuSearch').value.toLowerCase();
    let rows = document.querySelectorAll('.menu-row');
    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(input) ? "" : "none";
    });
}
</script>

</body>
</html>