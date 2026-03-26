<?php
include "../../connection.php";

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
        }
    }
}

if (isset($_POST['delete_sched'])) {
    $id = $_POST['schedule_id'];
    mysqli_query($conn, "DELETE FROM schedule_tbl WHERE schedule_id = '$id'");
    header("Location: schedule_management.php?deleted=1");
}
?>