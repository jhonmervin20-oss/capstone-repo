<?php
session_start();
include "../connection.php";

// Make sure they didn't skip the first step
if (!isset($_SESSION['pending_reservation'])) {
    header("Location: reservation.php");
    exit();
}

// If the user submits their advance orders
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Save selected items and their quantities to the session
    if (!empty($_POST['quantities'])) {
        $orders = [];
        foreach ($_POST['quantities'] as $item_id => $qty) {
            if ($qty > 0) {
                $orders[$item_id] = $qty;
            }
        }
        // Attach orders to the pending reservation data
        $_SESSION['pending_reservation']['orders'] = $orders;
    }
    
    // FLOWCHART: Move to "Select Payment Method"
    header("Location: payment_method.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Select Advance Orders</title>
    <link rel="stylesheet" href="style.css">
</head>
<body style="background-color: var(--bg-light); display:flex; justify-content:center; padding: 40px 20px; font-family: 'Segoe UI', sans-serif;">
    <div style="background: white; width: 600px; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
        
        <!-- Header -->
        <div style="background:var(--dark-brown); color:white; padding:20px; text-align:center;">
            <h2 style="margin:0;">Select Advance Orders</h2>
            <p style="margin:5px 0 0 0; font-size: 0.9em; opacity: 0.8;">Flowchart Step: Select Item</p>
        </div>
        
        <form action="menu_selection.php" method="POST" style="padding:30px;">
            <p style="margin-top:0; color:#666; font-size:0.95em;">Choose the items and quantities you'd like to order in advance.</p>
            
            <!-- Menu List Container -->
            <div style="max-height: 350px; overflow-y: auto; margin-bottom: 25px; border: 1px solid #eee; border-radius: 10px; padding: 10px;">
                <?php
                // Attempt to fetch from menu_tbl (using @ to suppress error if table doesn't exist yet)
                $menu_sql = "SELECT * FROM menu_tbl";
                $menu_res = @mysqli_query($conn, $menu_sql); 
                
                if ($menu_res && mysqli_num_rows($menu_res) > 0) {
                    // Display real database items
                    while ($item = mysqli_fetch_assoc($menu_res)):
                ?>
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 12px; border-bottom: 1px solid #f5f5f5;">
                        <div>
                            <strong style="color: var(--dark-brown); font-size: 1.1em;"><?php echo htmlspecialchars($item['item_name']); ?></strong><br>
                            <small style="color: var(--primary-orange); font-weight: bold;">₱<?php echo number_format($item['price'], 2); ?></small>
                        </div>
                        <input type="number" name="quantities[<?php echo $item['item_id']; ?>]" value="0" min="0" max="20" style="width: 60px; padding: 10px; border: 1px solid #ccc; border-radius: 8px; text-align: center; font-weight: bold;">
                    </div>
                <?php 
                    endwhile;
                } else {
                    // FALLBACK DUMMY DATA (Just in case your database menu table isn't ready)
                    echo "<div style='text-align:center; color:#999; padding:10px 0; font-size:0.85em;'><em>Showing sample items. Add items to 'menu_tbl' to see real data.</em></div>";
                    $dummy_items = ['Signature OPO Coffee' => 140, 'Caramel Macchiato' => 160, 'Blueberry Cheesecake' => 180, 'Clubhouse Sandwich' => 210];
                    $dummy_id = 1;
                    
                    foreach ($dummy_items as $name => $price):
                ?>
                     <div style="display: flex; justify-content: space-between; align-items: center; padding: 12px; border-bottom: 1px solid #f5f5f5;">
                        <div>
                            <strong style="color: var(--dark-brown); font-size: 1.1em;"><?php echo $name; ?></strong><br>
                            <small style="color: var(--primary-orange); font-weight: bold;">₱<?php echo number_format($price, 2); ?></small>
                        </div>
                        <input type="number" name="quantities[dummy_<?php echo $dummy_id++; ?>]" value="0" min="0" max="20" style="width: 60px; padding: 10px; border: 1px solid #ccc; border-radius: 8px; text-align: center; font-weight: bold;">
                    </div>
                <?php
                    endforeach;
                }
                ?>
            </div>

            <!-- Action Buttons -->
            <div style="display: flex; gap: 15px;">
                <a href="reservation.php" style="flex: 1; text-align: center; background: #e9ecef; color: #495057; padding: 15px; text-decoration: none; border-radius: 10px; font-weight: bold; transition: 0.2s;">CANCEL</a>
                
                <button type="submit" style="flex: 2; background:var(--primary-orange); color:white; padding:15px; border:none; border-radius:10px; cursor:pointer; font-weight:bold; transition: 0.2s;">NEXT: PAYMENT METHOD</button>
            </div>
        </form>
    </div>
</body>
</html>