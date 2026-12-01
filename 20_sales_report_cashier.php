<?php
session_start();
include("03_db.connect.php");

// 1. cashier shj
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 'cashier') {
        $user_id = $_SESSION['user_id'];
    } else {
        header("Location: 01_login.php");
        exit();
    }
} else {
    header("Location: 01_login.php");
    exit();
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

$year_sql = "SELECT DISTINCT YEAR(sale_datetime) AS year
             FROM sale
             WHERE cashier_user_id = '$user_id'
             ORDER BY year DESC";
$year_result = mysqli_query($conn, $year_sql);
$year = mysqli_fetch_all($year_result, MYSQLI_ASSOC);


$selected_member = "";
$selected_month = "all";
$selected_year = "all";


$sql = "SELECT sale.*,
        member.full_name,
        member.phone,
        DATE_FORMAT(sale.sale_datetime, '%d %b %Y') AS date_formatted,
        DATE_FORMAT(sale.sale_datetime, '%h:%i %p') AS time_formatted,
        SUM(sale_item.unit_price * sale_item.quantity) AS subtotal
        FROM sale
        LEFT JOIN member
        ON sale.member_id = member.member_id
        LEFT JOIN sale_item
        ON sale.sale_id = sale_item.sale_id";


$where = " WHERE sale.cashier_user_id = '$user_id'";

if (isset($_POST['filter'])) {
    $selected_member = trim($_POST['member']);
    $selected_month = $_POST['month'];
    $selected_year = $_POST['year'];

    if ($selected_member == "") {
    } else {
        $where = $where . " AND (member.full_name = '$selected_member' OR member.phone = '$selected_member')";
    }

    if ($selected_month == "all") {
    } else {
        $where = $where . " AND MONTH(sale.sale_datetime) = '$selected_month'";
    }

    if ($selected_year == "all") {
    } else {
        $where = $where . " AND YEAR(sale.sale_datetime) = '$selected_year'";
    }
}

$sql = $sql . $where . " GROUP BY sale.sale_id, member.full_name, member.phone
                          ORDER BY sale.sale_datetime DESC";

$result = mysqli_query($conn, $sql);
$sales_list = mysqli_fetch_all($result, MYSQLI_ASSOC);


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
    <title>Cashier Sales Report - Sweet Box Bakery</title>
</head>
<body>

    <?php include("nav_cashier.php"); ?>

    <h1>Sweet Box Bakery</h1>
    <hr>
    <h2>Cashier Sales Report</h2>

    <form method="POST" action="20_sales_report_cashier.php">
        <table border="1" cellpadding="6" cellspacing="0">
            <tr>
                <td>Member</td>
                <td><input type="text" name="member" value="<?php echo $selected_member; ?>" placeholder="Member Name / Phone"></td>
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

    <h3>My Sales</h3>
    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <th>Receipt No.</th>
            <th>Date</th>
            <th>Time</th>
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
            <td colspan="7" align="center">No sales records found.</td>
        </tr>
        <?php } ?>
    </table>

    <p>Number of Transactions: <b><?php echo $total_transactions; ?></b></p>
    <p>Total Amount: <b>RM <?php echo number_format($grand_total, 2); ?></b></p>

    <hr>

    <form method="POST" action="06_dashboard_cashier.php">
        <input type="submit" value="Back to Dashboard">
    </form>

</body>
</html>