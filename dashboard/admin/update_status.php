<?php
include "../../connection.php";

// Handle Status Updates
if (isset($_POST['res_id']) && isset($_POST['status'])) {
    $id = $_POST['res_id'];
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    
    $sql = "UPDATE reservation_tbl SET status = '$status' WHERE reservation_id = '$id'";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: reservation_management.php?msg=StatusUpdated");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// Handle Record Deletion
if (isset($_POST['delete_res'])) {
    $id = $_POST['res_id'];
    $sql = "DELETE FROM reservation_tbl WHERE reservation_id = '$id'";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: reservation_management.php?msg=Deleted");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>