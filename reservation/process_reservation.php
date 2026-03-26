<?php
session_start();
include "../connection.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $res_date = mysqli_real_escape_string($conn, $_POST['res_date']);
    
    // FLOWCHART CHECK: Schedule available?
    $check = mysqli_query($conn, "SELECT * FROM schedule_tbl WHERE work_date = '$res_date' LIMIT 1");
    if (mysqli_num_rows($check) == 0) {
        echo "<script>alert('Sorry, closed on this date.'); window.location.href='reservation.php';</script>";
        exit();
    }

    $_SESSION['pending_reservation'] = [
        'branch' => $_POST['branch'],
        'res_date' => $res_date,
        'res_time' => $_POST['res_time'],
        'guests' => $_POST['guests']
    ];

    // BRANCHING: Yes -> Select Item | No -> Payment Method
    if ($_POST['advance_order'] == 'yes') {
        header("Location: menu_selection.php");
    } else {
        header("Location: payment_method.php");
    }
}
?>