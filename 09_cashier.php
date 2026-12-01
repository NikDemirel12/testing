<?php
session_start();
include("03_db.connect.php");

$success = "";
$error = "";



// 1. daftar Akaun Cashier
if (isset($_POST['register_cashier'])) {
    $full_name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $gender = "";
    if (isset($_POST['gender'])) {
        $gender = trim($_POST['gender']);
    }
    $birthday = trim($_POST['birthday']);
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    if ($full_name == "" || $phone == "" || $gender == "" || $birthday == "" || $username == "" || $password == "" || $confirm_password == "") {
        $error = "Please fill in all required fields.";
    } else {
        if ($password == $confirm_password) {
            // check username 
            $check_sql = "SELECT * FROM user WHERE username = '$username'";
            $check_result = mysqli_query($conn, $check_sql);
            $check_rows = mysqli_fetch_all($check_result, MYSQLI_ASSOC);

            if (count($check_rows) > 0) {
                $error = "Username is already taken. Please choose another username.";
            } else {
            
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                $insert_sql = "INSERT INTO user (full_name, phone, gender, birthday, username, password, role, status, is_first_login) 
                               VALUES ('$full_name', '$phone', '$gender', '$birthday', '$username', '$hashed_password', 'cashier', 'active', 1)";

                if (mysqli_query($conn, $insert_sql)) {
                    $new_id = mysqli_insert_id($conn);
                    $new_code = "USR" . str_pad($new_id, 4, "0", STR_PAD_LEFT);
                    $success = "New cashier registered successfully (" . $new_code . " - " . $full_name . ").";
                } else {
                    $error = "Failed to register cashier: " . mysqli_error($conn);
                }
            }
        } else {
            $error = "Password and Confirm Password do not match.";
        }
    }
}


// Update Cashier Status
if(isset($_POST['update_status'])){

    $target_id = $_POST['target_user_id'];
    $new_status = $_POST['status'];

    if($new_status == "active" OR $new_status == "inactive"){

        $update_sql = "UPDATE user
                       SET status = '$new_status'
                       WHERE user_id = '$target_id'
                       AND role = 'cashier'";

        if(mysqli_query($conn, $update_sql)){

            $success = "Cashier status updated successfully.";

        }else{

            $error = "Failed to update cashier status.";

        }
    }
}


$sql = "SELECT * FROM user WHERE role = 'cashier' ORDER BY user_id ASC";
$result = mysqli_query($conn, $sql);
$cashiers = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>


<!DOCTYPE html>
<html>
<head>
    <title>Manage Cashiers - Sweet Box Bakery</title>
</head>
<body>

    <?php include("nav_manager.php"); ?>

    <h1>Sweet Box Bakery</h1>
    <hr>
    <h2>User Management (Cashiers)</h2>

    <?php
    if ($success == "") {
    } else {
        echo "<p style='color:green;'><b>$success</b></p>";
    }
    if ($error == "") {
    } else {
        echo "<p style='color:red;'><b>$error</b></p>";
    }
    ?>

    <h3>Register New Cashier</h3>
    <form method="post" action="manager_users.php">
        <table border="1" cellpadding="6" cellspacing="0">
            <tr>
                <td>Full Name</td>
                <td><input type="text" name="name" required></td>
            </tr>
            <tr>
                <td>Phone Number</td>
                <td><input type="tel" name="phone" required></td>
            </tr>
            <tr>
                <td>Gender</td>
                <td>
                    <input type="radio" name="gender" value="male" required> Male
                    <input type="radio" name="gender" value="female"> Female
                </td>
            </tr>
            <tr>
                <td>Birthday</td>
                <td><input type="date" name="birthday" required></td>
            </tr>
            <tr>
                <td>Username</td>
                <td><input type="text" name="username" required></td>
            </tr>
            <tr>
                <td>Temporary Password</td>
                <td><input type="password" name="password" required></td>
            </tr>
            <tr>
                <td>Confirm Password</td>
                <td><input type="password" name="confirm_password" required></td>
            </tr>
        </table>
        <br>
        <input type="submit" name="register_cashier" value="Register Cashier">
    </form>

    <hr>

    <h3>Registered Cashiers</h3>
    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <th>User ID</th>
            <th>Full Name</th>
            <th>Username</th>
            <th>Phone Number</th>
            <th>Gender</th>
            <th>Birthday</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        <?php
        if (count($cashiers) > 0) {
            for ($i = 0; $i < count($cashiers); $i++) {
                $user_code = "USR" . str_pad($cashiers[$i]['user_id'], 4, "0", STR_PAD_LEFT);
        ?>
        <tr>
            <td><?php echo $user_code; ?></td>
            <td><?php echo $cashiers[$i]['full_name']; ?></td>
            <td><?php echo $cashiers[$i]['username']; ?></td>
            <td><?php echo $cashiers[$i]['phone']; ?></td>
            <td><?php echo $cashiers[$i]['gender']; ?></td>
            <td><?php echo $cashiers[$i]['birthday']; ?></td>
            <td><?php echo $cashiers[$i]['status']; ?></td>
            <td>
                <form method="post" action="09_cashier.php">
                    <input type="hidden" name="target_user_id"
                    value="<?php echo $cashiers[$i]['user_id']; ?>">

                    <input type="radio" name="status"
                    value="active"
                    <?php if($cashiers[$i]['status'] == "active"){ echo "checked"; } ?>>
                    Active

                    <br>
                    <input type="radio" name="status"
                    value="inactive"
                    <?php if($cashiers[$i]['status'] == "inactive"){ echo "checked"; } ?>>
                    Inactive

                    <br>
                    <input type="submit" name="update_status" value="Update">

                </form>
            </td>
        </tr>
        <?php
            }
        } else {
        ?>
        <tr>
            <td colspan="8">No cashier accounts found.</td>
        </tr>
        <?php
        }
        ?>
    </table>

    <hr>

    <form method="post" action="05_dashboard_manager.php">
        <input type="submit" value="Back to Dashboard">
    </form>

</body>
</html>