<?php
session_start();
include "../connection.php";

if (!isset($_SESSION['pending_reservation'])) { header("Location: reservation.php"); exit(); }

$data = $_SESSION['pending_reservation'];
$user_id = $_SESSION['user_id'];

// Final Save to Database
$sql = "INSERT INTO reservation_tbl (customer_id, branch, reservation_date, reservation_time, number_of_guests, status) 
        VALUES ('$user_id', '{$data['branch']}', '{$data['res_date']}', '{$data['res_time']}', '{$data['guests']}', 'Pending')";

if (mysqli_query($conn, $sql)) {
    unset($_SESSION['pending_reservation']); // Clear temporary flow data
    echo "<script>alert('Success! Your reservation is confirmed.'); window.location.href='reservation.php';</script>";
}
?>