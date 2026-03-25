<?php
include "../connection.php";

if (isset($_POST['register'])){

    // Mapping form data to variables
    $firstname   = mysqli_real_escape_string($conn, $_POST['firstname']);
    $middlename  = mysqli_real_escape_string($conn, $_POST['middlename']);
    $lastname    = mysqli_real_escape_string($conn, $_POST['lastname']);
    $email       = mysqli_real_escape_string($conn, $_POST['email']);
    $phone       = mysqli_real_escape_string($conn, $_POST['phone']);
    $password    = $_POST['password'];
    $confirm_pass = $_POST['confirm_password'];

    // 1. Check if passwords match
    if($password !== $confirm_pass){
        echo "<script>alert('Passwords do not match!'); window.history.back();</script>";
        exit();
    }

    // 2. Check if Email or Phone already exists in customer_tbl
    $check_user = "SELECT * FROM customer_tbl WHERE email = '$email' OR phone = '$phone'";
    $result = mysqli_query($conn, $check_user);

    if(mysqli_num_rows($result) > 0){
        echo "<script>alert('Email or Phone number already registered!'); window.history.back();</script>";
    } else {
        // 3. Hash the password for security
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // 4. Insert into customer_tbl (matching your database schema)
        $sql = "INSERT INTO customer_tbl (firstname, middlename, lastname, email, phone, password) 
                VALUES ('$firstname', '$middlename', '$lastname', '$email', '$phone', '$hashed_password')";

        if(mysqli_query($conn, $sql)){
            echo "<script>alert('Registration Successful!'); window.location.href='login_register.php';</script>";
            exit();
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}
?>