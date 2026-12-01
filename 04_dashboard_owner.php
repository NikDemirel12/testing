<!DOCTYPE html>
<html>
<head>
    <title>Owner Dashboard - Sweet Box Bakery</title>
</head>
<body>
    <h1>Sweet Box Bakery</h1>
    <hr>
    <h2>Owner Dashboard</h2>

    <p>Welcome, Owner.</p>
    <h3>Business Overview</h3>
    <table border="1">
        <tr>
            <th>Key Figure</th>
            <th>Value</th>
        </tr>
        <tr>
            <td>Total Managers</td>
            <td>[From database]</td>
        </tr>
        <tr>
            <td>Total Cashiers</td>
            <td>[From database]</td>
        </tr>
        <tr>
            <td>Total Sales</td>
            <td>[From database]</td>
        </tr>
    </table>

    <h3>Sales Overview</h3>
    <p>[CSS chart area]</p>
    <hr>
<form method="post" action="07_manager.php">
    <input type="submit" value="Manager Management">
</form>

<form method="post" action="20_sales_report_cashier.php">
    <input type="submit" value="Cashier Sales Report">
</form>

<form method="post" action="21_sales_report_staff.php">
    <input type="submit" value="Sales Report by Staff">
</form>

<form method="post" action="22_sales_report_product.php">
    <input type="submit" value="Sales Report by Product">
</form>

<form method="post" action="23_sales_report_member.php">
    <input type="submit" value="Sales Report by Member">
</form>

<form method="post" action="24_logout.php">
    <input type="submit" value="Logout">
</form>


</body>
</html>
