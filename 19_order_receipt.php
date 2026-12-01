<?php
session_start();
include("03_db.connect.php");


$sale_id = "";
if (isset($_POST['sale_id'])) {
    $sale_id = $_POST['sale_id'];
} else {
    if (isset($_SESSION['receipt_sale_id'])) {
        $sale_id = $_SESSION['receipt_sale_id'];
    }
}


$disc_sql = "SELECT * FROM discount WHERE discount_id = 1";
$disc_result = mysqli_query($conn, $disc_sql);
$disc_rows = mysqli_fetch_all($disc_result, MYSQLI_ASSOC);

$gift_box_fee = 0;
$card_surcharge_rate = 0;

if (count($disc_rows) > 0) {
    $gift_box_fee = $disc_rows[0]['gift_box_fee'];
    $card_surcharge_rate = $disc_rows[0]['card_surcharge_rate'];
}


$sale_rows = array();
$item_rows = array();

if ($sale_id != "") {
    $sql = "SELECT sale.*,
            user.full_name AS cashier_name,
            member.full_name AS member_name,
            DATE_FORMAT(sale.sale_datetime, '%d %b %Y') AS date_formatted,
            DATE_FORMAT(sale.sale_datetime, '%h:%i %p') AS time_formatted
            FROM sale
            LEFT JOIN user ON sale.cashier_user_id = user.user_id
            LEFT JOIN member ON sale.member_id = member.member_id
            WHERE sale.sale_id = '$sale_id'";
    $result = mysqli_query($conn, $sql);
    $sale_rows = mysqli_fetch_all($result, MYSQLI_ASSOC);


    $item_sql = "SELECT * FROM sale_item WHERE sale_id = '$sale_id'";
    $item_result = mysqli_query($conn, $item_sql);
    $item_rows = mysqli_fetch_all($item_result, MYSQLI_ASSOC);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Order Receipt - Sweet Box Bakery</title>
</head>
<body>

    <?php
    if (isset($_SESSION['role'])) {
        if ($_SESSION['role'] == 'manager') {
            include("nav_manager.php");
        } else {
            include("nav_cashier.php");
        }
    }
    ?>

    <h1>Sweet Box Bakery</h1>
    <p>Official Sales Receipt</p>
    <hr>

    <?php if (count($sale_rows) == 0) { ?>
        <p style="color:red;"><b>Receipt record not found.</b></p>
    <?php } else {
        $sale = $sale_rows[0];
        $receipt_no = "INV" . str_pad($sale['sale_id'], 6, "0", STR_PAD_LEFT);

        $payment_label = "Cash";
        if ($sale['payment_method'] == "online transfer") {
            $payment_label = "Online Transfer";
        }
        if ($sale['payment_method'] == "credit card") {
            $payment_label = "Credit Card";
        }
    ?>

        
        <table border="1" cellpadding="6" cellspacing="0" width="500">
            <tr>
                <th align="left" width="35%">Receipt No. :</th>
                <td><b><?php echo $receipt_no; ?></b></td>
            </tr>
            <tr>
                <th align="left">Date :</th>
                <td><?php echo $sale['date_formatted']; ?></td>
            </tr>
            <tr>
                <th align="left">Time :</th>
                <td><?php echo $sale['time_formatted']; ?></td>
            </tr>
            <tr>
                <th align="left">Cashier :</th>
                <td><?php echo $sale['cashier_name']; ?></td>
            </tr>
            <tr>
                <th align="left">Customer :</th>
                <td>
                    <?php
                    if ($sale['member_id'] == NULL) {
                        echo "Walk-in Customer (Non-Member)";
                    } else {
                        echo "MEM" . str_pad($sale['member_id'], 4, "0", STR_PAD_LEFT) . " - " . $sale['member_name'];
                    }
                    ?>
                </td>
            </tr>
            <tr>
                <th align="left">Gift Box :</th>
                <td>
                    <?php
                    if ($sale['gift_box'] == 1) {
                        echo "Yes";
                    } else {
                        echo "No";
                    }
                    ?>
                </td>
            </tr>
            <tr>
                <th align="left">Payment Method :</th>
                <td><?php echo $payment_label; ?></td>
            </tr>
        </table>

        <br>
        <hr>

        
        <h3>Purchased Items</h3>
        <table border="1" cellpadding="6" cellspacing="0" width="650">
            <tr>
                <th>No.</th>
                <th>Product Name</th>
                <th>Unit Price (RM)</th>
                <th>Quantity</th>
                <th>Total (RM)</th>
            </tr>
            <?php
            $subtotal = 0;
            $total_qty = 0;

            for ($i = 0; $i < count($item_rows); $i++) {
                $line_total = $item_rows[$i]['unit_price'] * $item_rows[$i]['quantity'];
                $subtotal = $subtotal + $line_total;
                $total_qty = $total_qty + $item_rows[$i]['quantity'];
            ?>
            <tr>
                <td align="center"><?php echo $i + 1; ?></td>
                <td><?php echo $item_rows[$i]['product_name']; ?></td>
                <td align="right"><?php echo number_format($item_rows[$i]['unit_price'], 2); ?></td>
                <td align="center"><?php echo $item_rows[$i]['quantity']; ?></td>
                <td align="right"><?php echo number_format($line_total, 2); ?></td>
            </tr>
            <?php } ?>

            <?php
            // Kira Quantity Discount
            $applied_qty_discount_rate = $sale['quantity_discount_rate'];
            $qty_discount_amount = $subtotal * ($applied_qty_discount_rate / 100);

            // Kira charge Gift Box (1 = Yes, 0 = No)
            $applied_gift_box_fee = 0;
            if ($sale['gift_box'] == 1) {
                $applied_gift_box_fee = $gift_box_fee;
            }

            
            $amount_after_discount = $subtotal - $qty_discount_amount + $applied_gift_box_fee;
            $applied_card_surcharge = 0;
            if ($sale['payment_method'] == "credit card") {
                $applied_card_surcharge = $amount_after_discount * ($card_surcharge_rate / 100);
            }

            $grand_total = $amount_after_discount + $applied_card_surcharge;
            ?>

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
                <td colspan="4" align="right">Card Surcharge (<?php if ($sale['payment_method'] == "credit card") { echo number_format($card_surcharge_rate, 0); } else { echo "0"; } ?>%) :</td>
                <td align="right">+ RM <?php echo number_format($applied_card_surcharge, 2); ?></td>
            </tr>
            <tr>
                <td colspan="4" align="right"><b>Grand Total :</b></td>
                <td align="right"><b>RM <?php echo number_format($grand_total, 2); ?></b></td>
            </tr>
        </table>

        <p><i>Thank you for shopping at Sweet Box Bakery!</i></p>

    <?php } ?>

    <hr>


    <table cellpadding="6" cellspacing="0">
        <tr>
            <?php
            if (isset($_SESSION['role'])) {
                if ($_SESSION['role'] == 'manager') {
            ?>
                <td>
                    <form method="post" action="21_sales_report_manager.php">
                        <input type="submit" value="Back to Sales Report">
                    </form>
                </td>
                <td>
                    <form method="post" action="05_dashboard_manager.php">
                        <input type="submit" value="Back to Dashboard">
                    </form>
                </td>
            <?php
                } else {
            ?>
                <td>
                    <form method="post" action="16_order_identify.php">
                        <input type="submit" value="New Order">
                    </form>
                </td>
                <td>
                    <form method="post" action="20_sales_report_cashier.php">
                        <input type="submit" value="View Sales Report">
                    </form>
                </td>
                <td>
                    <form method="post" action="06_dashboard_cashier.php">
                        <input type="submit" value="Back to Dashboard">
                    </form>
                </td>
            <?php
                }
            }
            ?>
        </tr>
    </table>

</body>
</html>