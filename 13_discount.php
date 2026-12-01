<?php
session_start();
include("03_db.connect.php");

// 1. Pastikan pengguna sudah log masuk
if (isset($_SESSION['user_id'])) {
    $current_user_id = $_SESSION['user_id'];
} else {
    header("Location: 01_login.php");
    exit();
}

$success = "";
$error = "";


if (isset($_POST['save_settings'])) {
    $member_discount = trim($_POST['member_discount_rate']);
    $quantity_discount = trim($_POST['quantity_discount_rate']);
    $minimum_quantity = trim($_POST['minimum_quantity']);

    if ($member_discount == "" || $quantity_discount == "" || $minimum_quantity == "") {
        $error = "Please fill in all required fields.";
    } else {
        if ($member_discount <= 0 || $member_discount >= 100 || $quantity_discount <= 0 || $quantity_discount >= 100 || $minimum_quantity < 1) {
            $error = "Please enter valid discount rates (0.01 - 99.99) and minimum quantity (at least 1).";
        } else {
            // check rekod dalam discount
            $check_sql = "SELECT * FROM discount WHERE discount_id = 1";
            $check_result = mysqli_query($conn, $check_sql);
            $check_rows = mysqli_fetch_all($check_result, MYSQLI_ASSOC);

            if (count($check_rows) > 0) {
                $save_sql = "UPDATE discount 
                             SET member_discount_rate = '$member_discount', 
                                 quantity_discount_rate = '$quantity_discount', 
                                 minimum_quantity = '$minimum_quantity' 
                             WHERE discount_id = 1";
            } else {
                $save_sql = "INSERT INTO discount (discount_id, member_discount_rate, quantity_discount_rate, minimum_quantity, gift_box_fee, card_surcharge_rate) 
                             VALUES (1, '$member_discount', '$quantity_discount', '$minimum_quantity', 4.00, 2.00)";
            }

            if (mysqli_query($conn, $save_sql)) {
                $success = "Discount settings updated successfully.";
            } else {
                $error = "Failed to update discount settings.";
            }
        }
    }
}


$current_member_rate = 5;
$current_quantity_rate = 10;
$current_min_qty = 10;
$gift_box_fee = 4;
$card_surcharge_rate = 2;

$sql = "SELECT * FROM discount WHERE discount_id = 1";
$result = mysqli_query($conn, $sql);
$rows = mysqli_fetch_all($result, MYSQLI_ASSOC);

if (count($rows) > 0) {
    $current_member_rate = $rows[0]['member_discount_rate'];
    $current_quantity_rate = $rows[0]['quantity_discount_rate'];
    $current_min_qty = $rows[0]['minimum_quantity'];
    $gift_box_fee = $rows[0]['gift_box_fee'];
    $card_surcharge_rate = $rows[0]['card_surcharge_rate'];
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Discount Settings - Sweet Box Bakery</title>
</head>
<body>

    <?php include("nav_manager.php"); ?>

    <h1>Sweet Box Bakery</h1>
    <hr>
    <h2>Discount Settings</h2>

    <?php
    if ($success <> "") {
        echo "<p style='color:green;'><b>$success</b></p>";
    }
    if ($error <> "") {
        echo "<p style='color:red;'><b>$error</b></p>";
    }
    ?>

    <form method="post" action="13_discount.php">
        <table border="1" cellpadding="6" cellspacing="0">
            <tr>
                <td>Membership Discount Rate (%)</td>
                <td><input type="number" name="member_discount_rate" min="0.01" max="99.99" step="0.01" value="<?php echo $current_member_rate; ?>" required></td>
            </tr>
            <tr>
                <td>Quantity Discount Rate (%)</td>
                <td><input type="number" name="quantity_discount_rate" min="0.01" max="99.99" step="0.01" value="<?php echo $current_quantity_rate; ?>" required></td>
            </tr>
            <tr>
                <td>Quantity Threshold (items)</td>
                <td><input type="number" name="minimum_quantity" min="1" step="1" value="<?php echo $current_min_qty; ?>" required></td>
            </tr>
        </table>
        <br>
        <input type="submit" name="save_settings" value="Save Settings">
    </form>

    <hr>
    <p>Membership discount: <?php echo $current_member_rate; ?>% for registered members.</p>
    <p>Quantity discount: <?php echo $current_quantity_rate; ?>% when total quantity is at least <?php echo $current_min_qty; ?> items.</p>
    <p>Gift box packaging: RM<?php echo number_format($gift_box_fee, 2); ?> per order if selected.</p>
    <p>Credit card surcharge: <?php echo number_format($card_surcharge_rate, 0); ?>% after discounts and packaging fee.</p>
    <hr>

    <form method="post" action="05_dashboard_manager.php">
        <input type="submit" value="Back to Manager Dashboard">
    </form>

</body>
</html>