<?php
// 1. Check  user login ke belum
if (isset($_SESSION['user_id'])) {


    if ($_SESSION['role'] == "cashier") {
?>

    
        <table cellpadding="4" cellspacing="0">
            <tr>
                <td>
                    <form method="post" action="06_dashboard_cashier.php">
                        <input type="submit" value="Dashboard">
                    </form>
                </td>
                <td>|</td>
                <td>
                    <form method="post" action="16_order_identify.php">
                        <input type="submit" value="New Order">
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
                    <form method="post" action="20_sales_report_cashier.php">
                        <input type="submit" value="Sales Report">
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
        // Kalau bukan cashier sorok nav bar
        echo "<p style='color:red;'>Access denied. Cashier only.</p>";

        if ($_SESSION['role'] == "owner") {
            echo "<form method='post' action='04_dashboard_owner.php'>
                    <input type='submit' value='Back to Owner Dashboard'>
                  </form>";
        } else {
            if ($_SESSION['role'] == "manager") {
                echo "<form method='post' action='05_dashboard_manager.php'>
                        <input type='submit' value='Back to Manager Dashboard'>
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
    // Kalau belum login 
    echo "<p style='color:red;'>Please login first.</p>";
    echo "<form method='post' action='01_login.php'>
            <input type='submit' value='Go to Login'>
          </form>";
    echo "</body></html>";
    exit();
}
?>