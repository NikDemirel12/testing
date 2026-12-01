<!DOCTYPE html>
<html>
<head>
    <title>Sales Report by Member - Sweet Box Bakery</title>
</head>
<body>
    <h1>Sweet Box Bakery</h1>
    <hr>
    <h2>Sales Report by Member</h2>

<form method="post" action="23_sales_report_member.php">
    
    <table border="1">
<tr><td>Member</td><td><input type="text" name="member"></td></tr>
    <tr><td>Month</td><td><input type="number" name="month" min="1" max="12"></td></tr>
    <tr><td>Year</td><td><input type="number" name="year" min="2000"></td></tr>
    </table>

    <input type="submit" value="Filter Report">
</form>
<hr>
    <h3>Sales by Member</h3>
    <table border="1">
        <tr>
            <th>Receipt No.</th>
            <th>Date / Time</th>
            <th>Cashier</th>
            <th>Total Amount</th>
            <th>Action</th>
        </tr>
        <tr>
            <td>[INV000001]</td>
            <td>[Date / Time]</td>
            <td>[Cashier]</td>
            <td>[Amount]</td>
            <td>Reprint Receipt</td>
        </tr>
    </table>

    <p>Number of Transactions: [Total]</p>
    <p>Total Amount: [Total Amount]</p>
<hr>
<form method="post" action="06_dashboard_cashier.php">
    <input type="submit" value="Back to Dashboard">
</form>


</body>
</html>
