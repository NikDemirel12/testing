<?php
session_start();
include("03_db.connect.php");

if (isset($_POST['proceed_confirm'])) {

    if (isset($_POST['gift_box'])) {
        $_SESSION['order_gift_box'] = $_POST['gift_box'];
    }

    if (isset($_POST['payment_method'])) {
        $_SESSION['order_payment_method'] = $_POST['payment_method'];
    }

    if (isset($_POST['qty'])) {
        $_SESSION['order_qty'] = $_POST['qty'];
    }
}

$error = "";


$disc_sql = "SELECT * FROM discount WHERE discount_id = 1";
$disc_result = mysqli_query($conn, $disc_sql);
$disc_rows = mysqli_fetch_all($disc_result, MYSQLI_ASSOC);

$member_discount_rate = 0;
$quantity_discount_rate = 0;
$minimum_quantity = 0;
$gift_box_fee = 0;
$card_surcharge_rate = 0;

if (count($disc_rows) > 0) {
    $member_discount_rate = $disc_rows[0]['member_discount_rate'];
    $quantity_discount_rate = $disc_rows[0]['quantity_discount_rate'];
    $minimum_quantity = $disc_rows[0]['minimum_quantity'];
    $gift_box_fee = $disc_rows[0]['gift_box_fee'];
    $card_surcharge_rate = $disc_rows[0]['card_surcharge_rate'];
}


$qty_input = array();
if (isset($_POST['qty'])) {
    $qty_input = $_POST['qty'];
}

$gift_box = "No";
if (isset($_POST['gift_box'])) {
    $gift_box = $_POST['gift_box'];
}

$payment_method = "cash";
if (isset($_POST['payment_method'])) {
    $payment_method = $_POST['payment_method'];
}


$payment_label = "Cash";
if ($payment_method == "online transfer") {
    $payment_label = "Online Transfer";
}
if ($payment_method == "credit card") {
    $payment_label = "Credit Card";
}


$prod_sql = "SELECT * FROM product WHERE status = 'active'";
$prod_result = mysqli_query($conn, $prod_sql);
$products = mysqli_fetch_all($prod_result, MYSQLI_ASSOC);

$order_items = array();
$total_qty = 0;
$subtotal = 0;

for ($i = 0; $i < count($products); $i++) {
    $pid = $products[$i]['product_id'];
    $qty = 0;

    if (isset($qty_input[$pid])) {
        $qty = (int) $qty_input[$pid];
    }

    if ($qty > 0) {
        if (isset($_SESSION['member_id'])) {
            $unit_price = $products[$i]['normal_price'] - ($products[$i]['normal_price'] * ($member_discount_rate / 100));
        } else {
            $unit_price = $products[$i]['normal_price'];
        }

        $line_total = $unit_price * $qty;
        $subtotal = $subtotal + $line_total;
        $total_qty = $total_qty + $qty;

        $order_items[] = array(
            'product_id' => $pid,
            'product_name' => $products[$i]['product_name'],
            'unit_price' => $unit_price,
            'quantity' => $qty,
            'line_total' => $line_total
        );
    }
}

// 4. Kira Quantity Discount
$applied_qty_discount_rate = 0;
$qty_discount_amount = 0;

if ($total_qty >= $minimum_quantity) {
    if ($minimum_quantity > 0) {
        $applied_qty_discount_rate = $quantity_discount_rate;
        $qty_discount_amount = $subtotal * ($applied_qty_discount_rate / 100);
    }
}

// 5. Kira Caj Gift Box
$applied_gift_box_fee = 0;
if ($gift_box == "Yes") {
    $applied_gift_box_fee = $gift_box_fee;
}

// 6. Kira Caj Kad 
$amount_after_discount = $subtotal - $qty_discount_amount + $applied_gift_box_fee;
$applied_card_surcharge = 0;

if ($payment_method == "credit card") {
    $applied_card_surcharge = $amount_after_discount * ($card_surcharge_rate / 100);
}


$grand_total = $amount_after_discount + $applied_card_surcharge;


if (isset($_POST['confirm_order'])) {
    $cashier_user_id = "";
    if (isset($_SESSION['user_id'])) {
        $cashier_user_id = $_SESSION['user_id'];
    }

    if ($cashier_user_id == "") {
        $error = "Session expired. Please login again as cashier.";
    } else {
        if (count($order_items) > 0) {
            if (isset($_SESSION['member_id'])) {
                $member_id_sql = "'" . $_SESSION['member_id'] . "'";
            } else {
                $member_id_sql = "NULL";
            }

            // Tukar nilai Yes/No  
            if ($gift_box == "Yes") {
                $gift_box_db = 1;
            }

            
            $sql = "INSERT INTO sale (sale_datetime, cashier_user_id, member_id, gift_box, payment_method, quantity_discount_rate) 
                    VALUES (NOW(), '$cashier_user_id', $member_id_sql, '$gift_box_db', '$payment_method', '$applied_qty_discount_rate')";

            if (mysqli_query($conn, $sql)) {
                $new_sale_id = mysqli_insert_id($conn);

                // Masukkan setiap item yang dibeli ke jadual sale_item
                for ($i = 0; $i < count($order_items); $i++) {
                    $item_pid = $order_items[$i]['product_id'];
                    $item_name = $order_items[$i]['product_name'];
                    $item_price = $order_items[$i]['unit_price'];
                    $item_qty = $order_items[$i]['quantity'];

                    $item_sql = "INSERT INTO sale_item (sale_id, product_id, product_name, unit_price, quantity) 
                                 VALUES ('$new_sale_id', '$item_pid', '$item_name', '$item_price', '$item_qty')";
                    mysqli_query($conn, $item_sql);
                }

                
                $_SESSION['receipt_sale_id'] = $new_sale_id;

                
                unset($_SESSION['member_id']);
                unset($_SESSION['member_name']);
                unset($_SESSION['member_phone']);

                header("Location: 19_order_receipt.php");
                exit();
            } else {
                $error = "Failed to save order: " . mysqli_error($conn);
            }
        } else {
            $error = "No items selected.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Order Confirmation - Sweet Box Bakery</title>
</head>
<body>

    <?php include("nav_cashier.php"); ?>

    <h2>New Order - Order Confirmation</h2>

    <?php
    if ($error != "") {
        echo "<p style='color:red;'><b>$error</b></p>";
    }
    ?>

    <?php if (count($order_items) == 0) { ?>
        <p style="color:red;"><b>No items selected. Please enter quantity for at least one product.</b></p>
        <form method="post" action="17_order_take.php">
            <input type="submit" value="Back to Select Items">
        </form>
    <?php } else { ?>

        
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
            <?php if (isset($_SESSION['member_id'])) { ?>
            <tr>
                <th align="left">Member ID :</th>
                <td><?php echo "MEM" . str_pad($_SESSION['member_id'], 4, "0", STR_PAD_LEFT); ?></td>
            </tr>
            <tr>
                <th align="left">Customer Name :</th>
                <td><b><?php echo $_SESSION['member_name']; ?></b></td>
            </tr>
            <?php } ?>
            <tr>
                <th align="left">Gift Box :</th>
                <td><?php echo $gift_box; ?></td>
            </tr>
            <tr>
                <th align="left">Payment Method :</th>
                <td><?php echo $payment_label; ?></td>
            </tr>
        </table>

        <br>
        <hr>

        
        <h3>Order Summary</h3>
        <table border="1" cellpadding="8" cellspacing="0" width="650">
            <tr>
                <th>No.</th>
                <th>Product Name</th>
                <th>Unit Price (RM)</th>
                <th>Quantity</th>
                <th>Total (RM)</th>
            </tr>
            <?php for ($i = 0; $i < count($order_items); $i++) { ?>
            <tr>
                <td align="center"><?php echo $i + 1; ?></td>
                <td><?php echo $order_items[$i]['product_name']; ?></td>
                <td align="right"><?php echo number_format($order_items[$i]['unit_price'], 2); ?></td>
                <td align="center"><?php echo $order_items[$i]['quantity']; ?></td>
                <td align="right"><?php echo number_format($order_items[$i]['line_total'], 2); ?></td>
            </tr>
            <?php } ?>
            <tr>
                <td colspan="4" align="right"><b>Subtotal (Total Qty: <?php echo $total_qty; ?>) :</b></td>
                <td align="right"><b>RM <?php echo number_format($subtotal, 2); ?></b></td>
            </tr>
            <tr>
                <td colspan="4" align="right">Quantity Discount (<?php echo number_format($applied_qty_discount_rate, 0); ?>%) :</td>
                <td align="right">- RM <?php echo number_format($qty_discount_amount, 2); ?></td>
            </tr>
            <tr>
                <td colspan="4" align="right">Gift Box Fee :</td>
                <td align="right">+ RM <?php echo number_format($applied_gift_box_fee, 2); ?></td>
            </tr>
            <tr>
                <td colspan="4" align="right">Card Surcharge (<?php if ($payment_method == "credit card") { echo number_format($card_surcharge_rate, 0); } else { echo "0"; } ?>%) :</td>
                <td align="right">+ RM <?php echo number_format($applied_card_surcharge, 2); ?></td>
            </tr>
            <tr>
                <td colspan="4" align="right"><b>Grand Total :</b></td>
                <td align="right"><b>RM <?php echo number_format($grand_total, 2); ?></b></td>
            </tr>
        </table>

        <br>

        
        <table cellpadding="6" cellspacing="0">
            <tr>
                <td>
                    <form method="post" action="17_order_take.php">
                        <input type="submit" value="Cancel / Edit Order">
                    </form>
                </td>
                <td>
                    <form method="post" action="18_order_confirm.php">
                        <?php for ($i = 0; $i < count($order_items); $i++) { ?>
                            <input type="hidden" name="qty[<?php echo $order_items[$i]['product_id']; ?>]" value="<?php echo $order_items[$i]['quantity']; ?>">
                        <?php } ?>
                        <input type="hidden" name="gift_box" value="<?php echo $gift_box; ?>">
                        <input type="hidden" name="payment_method" value="<?php echo $payment_method; ?>">
                        <input type="submit" name="confirm_order" value="Confirm Order">
                    </form>
                </td>
            </tr>
        </table>

    <?php } ?>

</body>
</html>