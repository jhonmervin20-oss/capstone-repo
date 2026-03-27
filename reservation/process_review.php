<?php
session_start();
include "../connection.php";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $reservation_id = mysqli_real_escape_string($conn, $_POST['reservation_id']);
    $rating = mysqli_real_escape_string($conn, $_POST['rating']);
    $comment = mysqli_real_escape_string($conn, $_POST['comment']);

    // Insert into the review table
    $sql = "INSERT INTO review_tbl (reservation_id, customer_id, rating, comment) 
            VALUES ('$reservation_id', '$user_id', '$rating', '$comment')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Thank you for your review!'); window.location.href='reservation.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    header("Location: reservation.php");
}
?>