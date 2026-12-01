<?php
session_start();
include("03_db.connect.php");


if (isset($_SESSION['user_id'])) {
    $current_user_id = $_SESSION['user_id'];
} else {
    header("Location: 01_login.php");
    exit();
}

$success = "";
$error = "";
$member_id = "";

if (isset($_POST['member_id'])) {
    $member_id = trim($_POST['member_id']);
}


if (isset($_POST['update_member'])) {
    $full_name = trim($_POST['name']);
    $gender = "";
    if (isset($_POST['gender'])) {
        $gender = trim($_POST['gender']);
    }
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $birthday = trim($_POST['birthday']);

    if ($member_id == "") {
        $error = "Invalid member ID.";
    } else {
        if ($full_name == "" || $gender == "" || $phone == "" || $email == "" || $birthday == "") {
            $error = "Please fill in all required fields.";
        } else {
            
            $check_sql = "SELECT * FROM member WHERE phone = '$phone' AND member_id <> '$member_id'";
            $check_result = mysqli_query($conn, $check_sql);
            $check_rows = mysqli_fetch_all($check_result, MYSQLI_ASSOC);

            if (count($check_rows) > 0) {
                $error = "Phone number is already registered to another member.";
            } else {
                $update_sql = "UPDATE member 
                               SET full_name = '$full_name', 
                                   gender = '$gender', 
                                   phone = '$phone', 
                                   email = '$email', 
                                   birthday = '$birthday' 
                               WHERE member_id = '$member_id'";

                if (mysqli_query($conn, $update_sql)) {
                    $success = "Member details updated successfully.";
                } else {
                    $error = "Failed to update member details: " . mysqli_error($conn);
                }
            }
        }
    }
}


$member = array();
if ($member_id == "") {
    $error = "No member selected. Please go back and select a member to edit.";
} else {
    $sql = "SELECT * FROM member WHERE member_id = '$member_id'";
    $result = mysqli_query($conn, $sql);
    $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);

    if (count($rows) > 0) {
        $member = $rows[0];
    } else {
        $error = "Member record not found.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Member Details - Sweet Box Bakery</title>
</head>
<body>

    <?php
    if (isset($_SESSION['role'])) {
        if ($_SESSION['role'] == 'manager') {
            include("nav_manager.php");
        } else {
            if ($_SESSION['role'] == 'cashier') {
                include("nav_cashier.php");
            }
        }
    }
    ?>

    <h1>Sweet Box Bakery</h1>
    <hr>
    <h2>Edit Member Details</h2>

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

    <?php
    if (count($member) > 0) {
        $member_code = "MEM" . str_pad($member['member_id'], 6, "0", STR_PAD_LEFT);
    ?>
    <form method="post" action="15_member_edit.php">
        <input type="hidden" name="member_id" value="<?php echo $member['member_id']; ?>">
        <table border="1">
            <tr>
                <td>Member ID</td>
                <td><b><?php echo $member_code; ?></b></td>
            </tr>
            <tr>
                <td>Full Name</td>
                <td><input type="text" name="name" value="<?php echo $member['full_name']; ?>" required></td>
            </tr>
            <tr>
                <td>Gender</td>
                <td>
                    <input type="radio" name="gender" value="male" <?php if ($member['gender'] == 'male') { echo "checked"; } ?> required> Male
                    <input type="radio" name="gender" value="female" <?php if ($member['gender'] == 'female') { echo "checked"; } ?>> Female
                </td>
            </tr>
            <tr>
                <td>Phone Number</td>
                <td><input type="tel" name="phone" value="<?php echo $member['phone']; ?>" required></td>
            </tr>
            <tr>
                <td>Email</td>
                <td><input type="email" name="email" value="<?php echo $member['email']; ?>" required></td>
            </tr>
            <tr>
                <td>Birthday</td>
                <td><input type="date" name="birthday" value="<?php echo $member['birthday']; ?>" required></td>
            </tr>
        </table>
        <input type="submit" name="update_member" value="Update Member">
    </form>
    <?php
    }
    ?>

    <hr>

    <form method="post" action="14_member.php">
        <input type="submit" value="Back to Membership Directory">
    </form>

    <?php
    $dashboard_page = "06_dashboard_cashier.php";
    if (isset($_SESSION['role'])) {
        if ($_SESSION['role'] == 'manager') {
            $dashboard_page = "05_dashboard_manager.php";
        }
    }
    ?>
    <form method="post" action="<?php echo $dashboard_page; ?>">
        <input type="submit" value="Back to Dashboard">
    </form>

</body>
</html>