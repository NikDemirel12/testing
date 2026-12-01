<?php
session_start();
include("03_db.connect.php");


if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
} else {
    header("Location: 01_login.php");
    exit();
}


$selected_username = "";
$selected_status = "all";


$sql = "SELECT * FROM login_log";
$conditions = array();

if (isset($_POST['filter'])) {
    $selected_username = trim($_POST['username']);
    $selected_status = $_POST['status'];

    if ($selected_username <> "") {
        $conditions[] = "username_entered LIKE '%$selected_username%'";
    }

    if ($selected_status <> "all") {
        $conditions[] = "status = '$selected_status'";
    }
}

if (count($conditions) > 0) {
    $sql = $sql . " WHERE " . implode(" AND ", $conditions);
}

$sql = $sql . " ORDER BY attempt_time DESC";

$result = mysqli_query($conn, $sql);
$log_list = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login Logs - Sweet Box Bakery</title>
</head>
<body>

    <?php include("nav_manager.php"); ?>

    <h1>Sweet Box Bakery</h1>
    <hr>
    <h2>Login Logs</h2>

    <form method="POST" action="25_login_log.php">
        <table border="1" cellpadding="6" cellspacing="0">
            <tr>
                <td>Username</td>
                <td><input type="text" name="username" value="<?php echo $selected_username; ?>" placeholder="Enter username"></td>
            </tr>
            <tr>
                <td>Status</td>
                <td>
                    <select name="status">
                        <option value="all" <?php if ($selected_status == "all") { echo "selected"; } ?>>All</option>
                        <option value="success" <?php if ($selected_status == "success") { echo "selected"; } ?>>Success</option>
                        <option value="failed" <?php if ($selected_status == "failed") { echo "selected"; } ?>>Failed</option>
                    </select>
                </td>
            </tr>
        </table>
        <br>
        <input type="submit" name="filter" value="Filter">
    </form>

    <hr>

    <h3>Login Attempt History</h3>
    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <th>No.</th>
            <th>Attempt Time</th>
            <th>Username Entered</th>
            <th>Status</th>
            <th>Failure Reason</th>
        </tr>

        <?php for ($i = 0; $i < count($log_list); $i++) { ?>
        <tr>
            <td align="center"><?php echo $i + 1; ?></td>
            <td><?php echo $log_list[$i]['attempt_time']; ?></td>
            <td><?php echo $log_list[$i]['username_entered']; ?></td>
            <td>
                <?php
                if ($log_list[$i]['status'] == "success") {
                    echo "<span style='color:green;'><b>Success</b></span>";
                } else {
                    echo "<span style='color:red;'><b>Failed</b></span>";
                }
                ?>
            </td>
            <td>
                <?php
                if ($log_list[$i]['failure_reason'] == NULL) {
                    echo "-";
                } else {
                    echo $log_list[$i]['failure_reason'];
                }
                ?>
            </td>
        </tr>
        <?php } ?>

        <?php if (count($log_list) == 0) { ?>
        <tr>
            <td colspan="5" align="center">No login logs found.</td>
        </tr>
        <?php } ?>
    </table>

    <p>Total Records: <b><?php echo count($log_list); ?></b></p>

    <hr>

    <form method="POST" action="05_dashboard_manager.php">
        <input type="submit" value="Back to Dashboard">
    </form>

</body>
</html>