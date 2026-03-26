<?php
session_start();
// Security check: Only Admins should be able to trigger this script
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {
    header("Location: /capstone/login/login_register.php"); 
    exit();
}

include "../../connection.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // 1. Handle Permanent Deletion
    if (isset($_POST['delete_res'])) {
        $res_id = mysqli_real_escape_string($conn, $_POST['res_id']);
        
        $delete_sql = "DELETE FROM reservation_tbl WHERE reservation_id = '$res_id'";
        
        if (mysqli_query($conn, $delete_sql)) {
            header("Location: reservation_management.php?msg=deleted");
        } else {
            header("Location: reservation_management.php?msg=error");
        }
        exit();
    }

    // 2. Handle Status Updates (Confirm, Cancel, Complete)
    if (isset($_POST['status']) && isset($_POST['res_id'])) {
        $res_id = mysqli_real_escape_string($conn, $_POST['res_id']);
        $new_status = mysqli_real_escape_string($conn, $_POST['status']);
        
        // Validate that the status is one of our allowed types
        $allowed_statuses = ['Pending', 'Confirmed', 'Cancelled', 'Completed'];
        
        if (in_array($new_status, $allowed_statuses)) {
            $update_sql = "UPDATE reservation_tbl SET status = '$new_status' WHERE reservation_id = '$res_id'";
            
            if (mysqli_query($conn, $update_sql)) {
                // Success! Redirect back to the management page
                header("Location: reservation_management.php?msg=updated");
            } else {
                header("Location: reservation_management.php?msg=error");
            }
        }
        exit();
    }
}

// If someone tries to access this file directly without POSTing data, send them back
header("Location: reservation_management.php");
exit();
?>