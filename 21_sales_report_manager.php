<?php
session_start();
include("03_db.connect.php");

// nak block cashier
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 'manager') {
        $user_id = $_SESSION['user_id'];
    } else {
        header("Location: 01_login.php");
        exit();
    }
} else {
    header("Location: 01_login.php");
    exit();
}

// 2. caj gift box and card surcharge dari table discount
$disc_sql = "SELECT * FROM discount WHERE discount_id = 1";
$disc_result = mysqli_query($conn, $disc_sql);
$disc_rows = mysqli_fetch_all($disc_result, MYSQLI_ASSOC);

$gift_box_fee = 0;
$card_surcharge_rate = 0;

if (count($disc_rows) > 0) {
    $gift_box_fee = $disc_rows[0]['gift_box_fee'];
    $card_surcharge_rate = $disc_rows[0]['card_surcharge_rate'];
}

// 3. semua cashier untuk dropdown filter
$cashier_sql = "SELECT user_id, full_name 
                FROM user 
                WHERE role = 'cashier' 
                ORDER BY full_name";
$cashier_result = mysqli_query($conn, $cashier_sql);
$cashier_list = mysqli_fetch_all($cashier_result, MYSQLI_ASSOC);


$year_sql = "SELECT DISTINCT YEAR(sale_datetime) AS year
             FROM sale
             ORDER BY year DESC";
$year_result = mysqli_query($conn, $year_sql);
$year = mysqli_fetch_all($year_result, MYSQLI_ASSOC);

// 5. sebelum filter
$selected_cashier = "all";
$selected_month = "all";
$selected_year = "all";


$sql = "SELECT sale.*,
        member.full_name,
        user.full_name AS cashier_name,
        DATE_FORMAT(sale.sale_datetime, '%d %b %Y') AS date_formatted,
        DATE_FORMAT(sale.sale_datetime, '%h:%i %p') AS time_formatted,
        SUM(sale_item.unit_price * sale_item.quantity) AS subtotal
        FROM sale
        LEFT JOIN member
        ON sale.member_id = member.member_id
        LEFT JOIN user
        ON sale.cashier_user_id = user.user_id
        LEFT JOIN sale_item
        ON sale.sale_id = sale_item.sale_id";


$where = "";

if (isset($_POST['filter'])) {
    $selected_cashier = $_POST['cashier'];
    $selected_month = $_POST['month'];
    $selected_year = $_POST['year'];

    if ($selected_cashier == "all") {
    } else {
        if ($where == "") {
            $where = " WHERE sale.cashier_user_id = '$selected_cashier'";
        } else {
            $where = $where . " AND sale.cashier_user_id = '$selected_cashier'";
        }
    }

    if ($selected_month == "all") {
    } else {
        if ($where == "") {
            $where = " WHERE MONTH(sale.sale_datetime) = '$selected_month'";
        } else {
            $where = $where . " AND MONTH(sale.sale_datetime) = '$selected_month'";
        }
    }

    if ($selected_year == "all") {
    } else {
        if ($where == "") {
            $where = " WHERE YEAR(sale.sale_datetime) = '$selected_year'";
        } else {
            $where = $where . " AND YEAR(sale.sale_datetime) = '$selected_year'";
        }
    }
}

$sql = $sql . $where . " GROUP BY sale.sale_id, member.full_name, user.full_name
                          ORDER BY sale.sale_datetime DESC";

$result = mysqli_query($conn, $sql);
$sales_list = mysqli_fetch_all($result, MYSQLI_ASSOC);

// 8. kira transac and jumlah jualan
$total_transactions = count($sales_list);
$grand_total = 0;

for ($i = 0; $i < count($sales_list); $i++) {
    $subtotal = $sales_list[$i]['subtotal'];
    if ($subtotal == NULL) {
        $subtotal = 0;
    }

    $discount_rate = $sales_list[$i]['quantity_discount_rate'];
    if ($discount_rate == NULL) {
        $discount_rate = 0;
    }

    $discount_amount = $subtotal * ($discount_rate / 100);
    $after_discount = $subtotal - $discount_amount;

    $applied_gift_box = 0;
    if ($sales_list[$i]['gift_box'] == 1) {
        $applied_gift_box = $gift_box_fee;
    }

    $before_surcharge = $after_discount + $applied_gift_box;

    $surcharge = 0;
    if ($sales_list[$i]['payment_method'] == "credit card") {
        $surcharge = $before_surcharge * ($card_surcharge_rate / 100);
    }

    $row_total = $before_surcharge + $surcharge;
    $grand_total = $grand_total + $row_total;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Sales Report by Staff - Sweet Box Bakery</title>
</head>
<body>

    <?php include("nav_manager.php"); ?>

    <h1>Sweet Box Bakery</h1>
    <hr>
    <h2>Sales Report by Staff</h2>

    <form method="POST" action="21_sales_report_manager.php">
        <table border="1" cellpadding="6" cellspacing="0">
            <tr>
                <td>Cashier</td>
                <td>
                    <select name="cashier">
                        <option value="all">All</option>
                        <?php for ($i = 0; $i < count($cashier_list); $i++) { ?>
                            <option value="<?php echo $cashier_list[$i]['user_id']; ?>" <?php if ($selected_cashier == $cashier_list[$i]['user_id']) { echo "selected"; } ?>>
                                <?php echo $cashier_list[$i]['full_name']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Month</td>
                <td>
                    <select name="month">
                        <option value="all">All</option>
                        <?php for ($i = 1; $i <= 12; $i++) { ?>
                            <option value="<?php echo $i; ?>" <?php if ($selected_month == $i) { echo "selected"; } ?>>
                                <?php echo $i; ?>
                            </option>
                        <?php } ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Year</td>
                <td>
                    <select name="year">
                        <option value="all">All</option>
                        <?php for ($i = 0; $i < count($year); $i++) { ?>
                            <option value="<?php echo $year[$i]['year']; ?>" <?php if ($selected_year == $year[$i]['year']) { echo "selected"; } ?>>
                                <?php echo $year[$i]['year']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </td>
            </tr>
        </table>
        <br>
        <input name="filter" type="submit" value="Filter">
    </form>

    <hr>

    <h3>Sales Records</h3>
    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <th>Receipt No.</th>
            <th>Date</th>
            <th>Time</th>
            <th>Cashier</th>
            <th>Member</th>
            <th>Payment Method</th>
            <th>Final Amount Received</th>
            <th>Action</th>
        </tr>

        <?php for ($i = 0; $i < count($sales_list); $i++) {
            $subtotal = $sales_list[$i]['subtotal'];
            if ($subtotal == NULL) {
                $subtotal = 0;
            }

            $discount_rate = $sales_list[$i]['quantity_discount_rate'];
            if ($discount_rate == NULL) {
                $discount_rate = 0;
            }

            $discount_amount = $subtotal * ($discount_rate / 100);
            $after_discount = $subtotal - $discount_amount;

            $applied_gift_box = 0;
            if ($sales_list[$i]['gift_box'] == 1) {
                $applied_gift_box = $gift_box_fee;
            }

            $before_surcharge = $after_discount + $applied_gift_box;

            $surcharge = 0;
            if ($sales_list[$i]['payment_method'] == "credit card") {
                $surcharge = $before_surcharge * ($card_surcharge_rate / 100);
            }

            $total_amount = $before_surcharge + $surcharge;
        ?>
        <tr>
            <td><?php echo "INV" . str_pad($sales_list[$i]['sale_id'], 6, "0", STR_PAD_LEFT); ?></td>
            <td><?php echo $sales_list[$i]['date_formatted']; ?></td>
            <td><?php echo $sales_list[$i]['time_formatted']; ?></td>
            <td><?php echo $sales_list[$i]['cashier_name']; ?></td>
            <?php
            if ($sales_list[$i]['member_id'] == NULL) {
                echo "<td>Walk-in</td>";
            } else {
                $mem_code = "MEM" . str_pad($sales_list[$i]['member_id'], 6, "0", STR_PAD_LEFT);
                echo "<td>" . $mem_code . " - " . $sales_list[$i]['full_name'] . "</td>";
            }
            ?>
            <td><?php echo $sales_list[$i]['payment_method']; ?></td>
            <td align="right">RM <?php echo number_format($total_amount, 2); ?></td>
            <td align="center">
                <form method="POST" action="reprint.php">
                    <input type="hidden" name="sale_id" value="<?php echo $sales_list[$i]['sale_id']; ?>">
                    <input type="submit" value="Reprint Receipt">
                </form>
            </td>
        </tr>
        <?php } ?>

        <?php if (count($sales_list) == 0) { ?>
        <tr>
            <td colspan="8" align="center">No sales records found.</td>
        </tr>
        <?php } ?>
    </table>

    <p>Number of Transactions: <b><?php echo $total_transactions; ?></b></p>
    <p>Total Amount: <b>RM <?php echo number_format($grand_total, 2); ?></b></p>

    <hr>

    <form method="POST" action="05_dashboard_manager.php">
        <input type="submit" value="Back to Dashboard">
    </form>

</body>
</html>