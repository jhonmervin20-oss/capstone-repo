<?php
session_start();
// Ensure connection.php points to the correct database 
// (e.g., restaurant_management_db)
include "../connection.php";

if (isset($_POST['login'])) {

    // 1. Sanitize input to prevent SQL injection and accidental spaces
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password_input = $_POST['password'];

    // --- STEP 1: Check employee_tbl (Admin/Staff) ---
   $emp_query = "SELECT * FROM employee_tbl WHERE email='$email' LIMIT 1";
$emp_result = mysqli_query($conn, $emp_query); // Corrected

    if ($emp_result && mysqli_num_rows($emp_result) > 0) {
        $user = mysqli_fetch_assoc($emp_result);
        
        // Hybrid Logic: Check Hash OR Plain Text
        $is_valid_hash  = password_verify($password_input, $user['password']);
        $is_valid_plain = ($password_input === $user['password']);

        if ($is_valid_hash || $is_valid_plain) {
            
            // Check if employee account is Active
            if (isset($user['status']) && $user['status'] !== 'Active') {
                echo "<script>alert('Account Inactive. Please contact the Admin.'); window.location='login_register.php';</script>";
                exit();
            }

            // Set Employee Sessions
            $_SESSION['user_id']      = $user['employee_id'];
            $_SESSION['firstname']    = $user['firstname'];
            $_SESSION['role']         = $user['role']; 
            $_SESSION['is_logged_in'] = true;

            header("Location: /capstone/dashboard/admin/dashboard.php");
            exit();
        }
    }

    // --- STEP 2: Check customer_tbl (Regular Users) ---
    $cust_query = "SELECT * FROM customer_tbl WHERE email='$email' LIMIT 1";
    $cust_result = mysqli_query($conn, $cust_query);

    if ($cust_result && mysqli_num_rows($cust_result) > 0) {
        $user = mysqli_fetch_assoc($cust_result);

        // Hybrid Logic: Check Hash OR Plain Text
        $is_valid_hash  = password_verify($password_input, $user['password']);
        $is_valid_plain = ($password_input === $user['password']);

        if ($is_valid_hash || $is_valid_plain) {
            
            // Set Customer Sessions
            $_SESSION['user_id']      = $user['customer_id'];
            $_SESSION['firstname']    = $user['firstname'];
            $_SESSION['role']         = 'customer';
            $_SESSION['is_logged_in'] = true;

            header("Location: /capstone/reservation/reservation.php");
            exit();
        }
    }

    // --- STEP 3: Fallback (If nothing matches) ---
    echo "<script>
            alert('Invalid Email or Password. Please try again.'); 
            window.location='login_register.php';
          </script>";
    exit();
}
?>