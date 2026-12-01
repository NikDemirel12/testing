<!DOCTYPE html>
<html>
<head>
    <title>Sales Report by Product - Sweet Box Bakery</title>
</head>
<body>
    <h1>Sweet Box Bakery</h1>
    <hr>
    <h2>Sales Report by Product</h2>

<form method="post" action="22_sales_report_product.php">
    
    <table border="1">
<tr><td>Product</td><td><input type="text" name="product"></td></tr>
    <tr><td>Month</td><td><input type="number" name="month" min="1" max="12"></td></tr>
    <tr><td>Year</td><td><input type="number" name="year" min="2000"></td></tr>
    </table>

    <input type="submit" value="Filter Report">
</form>
<hr>
    <h3>Sales by Product</h3>
    <table border="1">
        <tr>
            <th>Receipt No.</th>
            <th>Date / Time</th>
            <th>Product</th>
            <th>Quantity</th>
            <th>Unit Price Charged</th>
            <th>Line Total</th>
            <th>Action</th>
        </tr>
        <tr>
            <td>[INV000001]</td>
            <td>[Date / Time]</td>
            <td>[Product]</td>
            <td>[Quantity]</td>
            <td>[Unit Price]</td>
            <td>[Line Total]</td>
            <td>Reprint Receipt</td>
        </tr>
    </table>

    <p>Total Quantity: [Total Quantity]</p>
    <p>Total Line Total: [Total Amount]</p>
    <p>Number of Transactions: [Total]</p>
    <p>Total Amount: [Total Amount]</p>
<hr>
<form method="post" action="05_dashboard_manager.php">
    <input type="submit" value="Back to Manager Dashboard">
</form>


</body>
</html>
