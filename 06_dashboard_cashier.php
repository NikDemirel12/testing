<?php
session_start();
include("03_db.connect.php");

// 1. Pastikan user sudah login
if (isset($_SESSION['user_id'])) {
    $cashier_id = $_SESSION['user_id'];
} else {
    header("Location: 01_login.php");
    exit();
}

// 2. Kira Completed Orders (jualan cashier ini sahaja)
$order_sql = "SELECT COUNT(sale_id) AS total_orders 
              FROM sale 
              WHERE cashier_user_id = '$cashier_id'";
$order_result = mysqli_query($conn, $order_sql);
$order_rows = mysqli_fetch_all($order_result, MYSQLI_ASSOC);
$completed_orders = $order_rows[0]['total_orders'];

// 3. Kira Total Revenue (hasil item selepas diskaun + caj tetap gift box RM 4)
$rev_sql = "SELECT COALESCE(SUM(si.unit_price * si.quantity * (1 - (s.quantity_discount_rate / 100))), 0) AS item_revenue
            FROM sale s
            INNER JOIN sale_item si ON s.sale_id = si.sale_id
            WHERE s.cashier_user_id = '$cashier_id'";
$rev_result = mysqli_query($conn, $rev_sql);
$rev_rows = mysqli_fetch_all($rev_result, MYSQLI_ASSOC);
$item_revenue = $rev_rows[0]['item_revenue'];

$gb_sql = "SELECT COALESCE(SUM(gift_box * 4), 0) AS gift_box_revenue 
           FROM sale 
           WHERE cashier_user_id = '$cashier_id'";
$gb_result = mysqli_query($conn, $gb_sql);
$gb_rows = mysqli_fetch_all($gb_result, MYSQLI_ASSOC);
$gift_box_revenue = $gb_rows[0]['gift_box_revenue'];

$total_revenue = $item_revenue + $gift_box_revenue;

// 4. Kira Registered Members (yang didaftarkan oleh cashier ini)
$mem_sql = "SELECT COUNT(member_id) AS total_members 
            FROM member 
            WHERE registered_by_user_id = '$cashier_id'";
$mem_result = mysqli_query($conn, $mem_sql);
$mem_rows = mysqli_fetch_all($mem_result, MYSQLI_ASSOC);
$registered_members = $mem_rows[0]['total_members'];

// 5. Tarik Sales By Product (unit terjual oleh cashier ini bagi setiap produk)
$prod_sql = "SELECT p.product_id, p.product_name, 
                    COALESCE(SUM(CASE WHEN s.cashier_user_id = '$cashier_id' THEN si.quantity ELSE 0 END), 0) AS total_units
             FROM product p
             LEFT JOIN sale_item si ON p.product_id = si.product_id
             LEFT JOIN sale s ON si.sale_id = s.sale_id
             GROUP BY p.product_id, p.product_name
             ORDER BY p.product_id ASC";
$prod_result = mysqli_query($conn, $prod_sql);
$products = mysqli_fetch_all($prod_result, MYSQLI_ASSOC);

// Cari nilai unit tertinggi untuk kira peratus lebar bar HTML
$max_units = 0;
for ($i = 0; $i < count($products); $i++) {
    if ($products[$i]['total_units'] > $max_units) {
        $max_units = $products[$i]['total_units'];
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Cashier Dashboard - Sweet Box Bakery</title>
</head>
<body>

    <?php include("nav_cashier.php"); ?>

    <h2>Cashier Dashboard</h2>

    <!-- 1. Ringkasan Jualan (3 Kotak Utama) -->
    <table border="1" cellpadding="15" cellspacing="0" width="650">
        <tr align="center">
            <th width="33%">TOTAL REVENUE (RM)</th>
            <th width="33%">COMPLETED ORDERS</th>
            <th width="34%">Registered</th>
        </tr>
        <tr align="center">
            <td><b>RM <?php echo number_format($total_revenue, 2); ?></b></td>
            <td><b><?php echo $completed_orders; ?> Receipts</b></td>
            <td><b><?php echo $registered_members; ?> members</b></td>
        </tr>
    </table>

    <br>
    <hr>

    <!-- 2. Sales By Product (Graf Bar HTML) -->
    <h3>SALES BY PRODUCT</h3>
    <table cellpadding="6" cellspacing="0">
        <?php
        if (count($products) > 0) {
            for ($i = 0; $i < count($products); $i++) {
                $units = $products[$i]['total_units'];
                $bar_percent = 0;
                if ($max_units > 0) {
                    $bar_percent = round(($units / $max_units) * 100);
                }
                $empty_percent = 100 - $bar_percent;
        ?>
        <tr>
            <td><b><?php echo $products[$i]['product_name']; ?> :</b></td>
            <td>
                <table border="1" cellpadding="8" cellspacing="0" width="250">
                    <tr>
                        <?php
                        if ($bar_percent == 0) {
                        ?>
                            <td width="100%"></td>
                        <?php
                        } else {
                            if ($bar_percent == 100) {
                        ?>
                            <td bgcolor="grey" width="100%"></td>
                        <?php
                            } else {
                        ?>
                            <td bgcolor="grey" width="<?php echo $bar_percent; ?>%"></td>
                            <td width="<?php echo $empty_percent; ?>%"></td>
                        <?php
                            }
                        }
                        ?>
                    </tr>
                </table>
            </td>
            <td><?php echo $units; ?> units</td>
        </tr>
        <?php
            }
        } else {
        ?>
        <tr>
            <td colspan="3">No products found.</td>
        </tr>
        <?php
        }
        ?>
    </table>

</body>
</html>