<?php
session_start();
include("03_db.connect.php");


$disc_sql = "SELECT * FROM discount WHERE discount_id = 1";
$disc_result = mysqli_query($conn, $disc_sql);
$disc_rows = mysqli_fetch_all($disc_result, MYSQLI_ASSOC);

$member_discount_rate = 0;
if (count($disc_rows) > 0) {
    $member_discount_rate = $disc_rows[0]['member_discount_rate'];
}


$sql = "SELECT * FROM product WHERE status = 'active'";
$result = mysqli_query($conn, $sql);
$products = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>New Order - Take Order - Sweet Box Bakery</title>
</head>
<body>

    <?php include("nav_cashier.php"); ?>

    <h2>New Order - Select Items</h2>


    <table border="1" cellpadding="8" cellspacing="0" width="500">
        <tr>
            <th align="left" width="35%">Customer Type :</th>
            <td>
                <?php
                if (isset($_SESSION['member_id'])) {
                    echo "<b>Registered Member</b>";
                } else {
                    echo "<b>Walk-in Customer (Non-Member)</b>";
                }
                ?>
            </td>
        </tr>
        <?php
        if (isset($_SESSION['member_id'])) {
        ?>
        <tr>
            <th align="left">Member ID :</th>
            <td><?php echo "MEM" . str_pad($_SESSION['member_id'], 4, "0", STR_PAD_LEFT); ?></td>
        </tr>
        <tr>
            <th align="left">Customer Name :</th>
            <td><b><?php echo $_SESSION['member_name']; ?></b></td>
        </tr>
        <tr>
            <th align="left">Phone Number :</th>
            <td><?php echo $_SESSION['member_phone']; ?></td>
        </tr>
        <?php
        }
        ?>
        <tr>
            <td colspan="2" align="right">
                <form method="post" action="16_order_identify.php">
                    <input type="submit" value="Change Customer">
                </form>
            </td>
        </tr>
    </table>

    <br>
    <hr>

    
    <form method="post" action="18_order_confirm.php">
        <h3>Select Products</h3>
        <table border="1" cellpadding="8" cellspacing="0" width="650">
            <tr>
                <th>No.</th>
                <th>Product Name</th>
                <th>Unit Price (RM)</th>
                <th>Quantity</th>
            </tr>
            <?php
            if (count($products) > 0) {
                for ($i = 0; $i < count($products); $i++) {
                    if (isset($_SESSION['member_id'])) {
                        $unit_price = $products[$i]['normal_price'] - ($products[$i]['normal_price'] * ($member_discount_rate / 100));
                    } else {
                        $unit_price = $products[$i]['normal_price'];
                    }
            ?>
            <tr>
                <td align="center"><?php echo $i + 1; ?></td>
                <td><?php echo $products[$i]['product_name']; ?></td>
                <td align="right"><?php echo number_format($unit_price, 2); ?></td>
                <td align="center">
                   <?php
                    $saved_qty = 0;
                    if (isset($_SESSION['order_qty'][$products[$i]['product_id']])) {
                        $saved_qty = $_SESSION['order_qty'][$products[$i]['product_id']];
                    }
                    ?>
                    <input type="number" name="qty[<?php echo $products[$i]['product_id']; ?>]" value="<?php echo $saved_qty; ?>" min="0">
                </td>
            </tr>
            <?php
                }
            } else {
            ?>
            <tr>
                <td colspan="4" align="center">No active products found in database.</td>
            </tr>
            <?php
            }
            ?>
        </table>

        <br>
        <hr>

    
        <h3>Order Options</h3>
        <table cellpadding="6" cellspacing="0">
            <tr>
                <td><b>Gift Box :</b></td>
                <td>
                    <?php
                    $saved_gift = "No";
                    if (isset($_SESSION['order_gift_box'])) {
                        $saved_gift = $_SESSION['order_gift_box'];
                    }
                    ?>
                    <input type="radio" name="gift_box" value="No" <?php if ($saved_gift == "No") { echo "checked"; } ?>> No
                    <input type="radio" name="gift_box" value="Yes" <?php if ($saved_gift == "Yes") { echo "checked"; } ?>> Yes

                </td>
            </tr>
            <tr>
                <td><b>Payment Method :</b></td>
                <td>
                   <?php
                    $saved_payment = "cash";
                    if (isset($_SESSION['order_payment_method'])) {
                        $saved_payment = $_SESSION['order_payment_method'];
                    }
                    ?>
                    <input type="radio" name="payment_method" value="cash" <?php if ($saved_payment == "cash") { echo "checked"; } ?>> Cash
                    <input type="radio" name="payment_method" value="online transfer" <?php if ($saved_payment == "online transfer") { echo "checked"; } ?>> Online Transfer
                    <input type="radio" name="payment_method" value="credit card" <?php if ($saved_payment == "credit card") { echo "checked"; } ?>> Credit Card
                </td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <br>
                    <input type="submit" name="proceed_confirm" value="Proceed to Order Summary">
                </td>
            </tr>
        </table>
    </form>

</body>
</html>