<!DOCTYPE html>
<html>
<head>
    <title>Add Product - Sweet Box Bakery</title>
</head>
<body>
    <h1>Sweet Box Bakery</h1>
    <hr>
    <h2>Add Product</h2>

<form method="post" action="11_product.php">
    
    <table border="1">
<tr><td>Product Name</td><td><input type="text" name="product_name" required></td></tr>
    <tr><td>Normal Unit Price (RM)</td><td><input type="number" name="unit_price" step="0.01" min="0.01" required></td></tr>
    </table>

    <input type="submit" value="Save Product">
</form>
<hr>
<form method="post" action="11_product.php">
    <input type="submit" value="Back to Product Directory">
</form>


</body>
</html>
