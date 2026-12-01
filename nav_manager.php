<?php 

if (isset($_SESSION['user_id'])) {

    // 2. Check role - tunjuk nav bar kalau dia manager 
    if ($_SESSION['role'] == "manager") {
?>

<table cellpadding="4" cellspacing="0">
    <tr>
        <td>
            <form method="post" action="05_dashboard_manager.php">
                <input type="submit" value="Dashboard">
            </form>
        </td>
        <td>|</td>
        <td>
            <form method="post" action="09_cashier.php">
                <input type="submit" value="Users">
            </form>
        </td>
        <td>|</td>
        <td>
            <form method="post" action="11_product.php">
                <input type="submit" value="Products">
            </form>
        </td>
        <td>|</td>
        <td>
    <form method="post" action="13_discount.php">
        <input type="submit" value="Discounts">
    </form>
</td>
        <td>|</td>
        <td>
            <form method="post" action="14_member.php">
                <input type="submit" value="Members">
            </form>
        </td>
        <td>|</td>
        <td>
            <form method="post" action="21_sales_report_manager.php">
            <input type="submit" value="Reports">
            </form>
        </td>
        <td>|</td>
        <td>
            <form method="post" action="25_login_log.php">
            <input type="submit" value="Login Logs">
            </form>
        </td>
    </tr>
    <tr>
        <td>
            <form method="post" action="24_logout.php">
                <input type="submit" value="Log out">
            </form>
        </td>
    </tr>
</table>

<hr>

<?php
    } else {
        // Kalau bukan manager (walaupun taip URL terus), sorok nav bar
        echo "<p style='color:red;'>Access denied. Manager only.</p>";

        if ($_SESSION['role'] == "owner") {
            echo "<form method='post' action='04_dashboard_owner.php'>
                    <input type='submit' value='Back to Owner Dashboard'>
                  </form>";
        } else {
            if ($_SESSION['role'] == "cashier") {
                echo "<form method='post' action='06_dashboard_cashier.php'>
                        <input type='submit' value='Back to Cashier Dashboard'>
                      </form>";
            } else {
                echo "<form method='post' action='01_login.php'>
                        <input type='submit' value='Back to Login'>
                      </form>";
            }
        }

        echo "</body></html>";
        exit();
    }

} else {
    // Kalau belum login langsung
    echo "<p style='color:red;'>Please login first.</p>";
    echo "<form method='post' action='01_login.php'>
            <input type='submit' value='Go to Login'>
          </form>";
    echo "</body></html>";
    exit();
}
?>