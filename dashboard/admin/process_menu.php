<?php
include "../../connection.php";

if (isset($_POST['add_menu_item'])) {
    $name     = mysqli_real_escape_string($conn, $_POST['item_name']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $price    = $_POST['price'];
    $desc     = mysqli_real_escape_string($conn, $_POST['description']);
    
    // --- IMAGE UPLOAD LOGIC ---
    $image_name = $_FILES['menu_image']['name'];
    $tmp_name   = $_FILES['menu_image']['tmp_name'];
    $upload_dir = "../../assets/menu/";
    
    // Rename image to prevent duplicates (e.g., 167890123_pizza.jpg)
    $new_image_name = time() . "_" . $image_name;
    $upload_path    = $upload_dir . $new_image_name;

    if (move_uploaded_file($tmp_name, $upload_path)) {
        $sql = "INSERT INTO menu_tbl (item_name, category, price, description, image, status) 
                VALUES ('$name', '$category', '$price', '$desc', '$new_image_name', 'Available')";
        
        if (mysqli_query($conn, $sql)) {
            header("Location: menu.php?success=uploaded");
        } else {
            echo "DB Error: " . mysqli_error($conn);
        }
    } else {
        echo "Error: Failed to upload image. Make sure the 'assets/menu/' folder exists and is writable.";
    }
}
?>