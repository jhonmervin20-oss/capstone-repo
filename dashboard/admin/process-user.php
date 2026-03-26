<?php
include "../../connection.php";

if (isset($_POST['save_user'])) {
    $user_type = $_POST['user_type'];
    $fname = mysqli_real_escape_string($conn, $_POST['firstname']);
    $lname = mysqli_real_escape_string($conn, $_POST['lastname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $pass  = password_hash($_POST['password'], PASSWORD_DEFAULT);

    if ($user_type === 'Staff') {
        $role = $_POST['role'];
        $sql = "INSERT INTO employee_tbl (firstname, lastname, email, phone, role, password) 
                VALUES ('$fname', '$lname', '$email', '$phone', '$role', '$pass')";
    } else {
        $sql = "INSERT INTO customer_tbl (firstname, lastname, email, phone, password) 
                VALUES ('$fname', '$lname', '$email', '$phone', '$pass')";
    }

    if (mysqli_query($conn, $sql)) {
        header("Location: users.php?success=UserAdded");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>