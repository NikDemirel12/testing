<?php
session_start();
include("03_db.connect.php");

$success = "";
$error = "";

// 1. register
if (isset($_POST['register_member'])) {
    $full_name = trim($_POST['name']);
    $gender = "";
    if (isset($_POST['gender'])) {
        $gender = trim($_POST['gender']);
    }
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $birthday = trim($_POST['birthday']);

    $registered_by = "";
    if (isset($_SESSION['user_id'])) {
        $registered_by = $_SESSION['user_id'];
    }

    if ($registered_by == "") {
        $error = "Session expired. Please login again.";
    } else {
        if ($full_name == "" || $gender == "" || $phone == "" || $email == "" || $birthday == "") {
            $error = "Please fill in all required fields.";
        } else {
            // check no phone
            $check_sql = "SELECT * FROM member WHERE phone = '$phone'";
            $check_result = mysqli_query($conn, $check_sql);
            $check_rows = mysqli_fetch_all($check_result, MYSQLI_ASSOC);

            if (count($check_rows) > 0) {
                $error = "Phone number is already registered.";
            } else {
                $insert_sql = "INSERT INTO member (full_name, phone, gender, email, birthday, registered_by_user_id) 
                               VALUES ('$full_name', '$phone', '$gender', '$email', '$birthday', '$registered_by')";

                if (mysqli_query($conn, $insert_sql)) {
                    $new_id = mysqli_insert_id($conn);
                    $new_code = "MEM" . str_pad($new_id, 6, "0", STR_PAD_LEFT);
                    $success = "New member registered successfully (" . $new_code . " - " . $full_name . ").";
                } else {
                    $error = "Failed to register member: " . mysqli_error($conn);
                }
            }
        }
    }
}


$search_phone = "";
if (isset($_POST['search_member'])) {
    $search_phone = trim($_POST['search_phone']);
}

if ($search_phone == "") {
    $sql = "SELECT * FROM member ORDER BY member_id ASC";
} else {
    $sql = "SELECT * FROM member WHERE phone LIKE '%$search_phone%' ORDER BY member_id ASC";
}

$result = mysqli_query($conn, $sql);
$members = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Membership Directory and Registration - Sweet Box Bakery</title>
</head>
<body>
    <h1>Sweet Box Bakery</h1>
    <hr>
    <h2>Membership Directory and Registration</h2>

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

    <h3>Search Member</h3>
    <form method="post" action="14_member.php">
        <table border="1">
            <tr>
                <td>Search by Phone Number</td>
                <td><input type="tel" name="search_phone" value="<?php echo $search_phone; ?>"></td>
            </tr>
        </table>
        <input type="submit" name="search_member" value="Search Member">
        <input type="submit" name="show_all" value="Show All">
    </form>

    <hr>

    <h3>Membership Directory</h3>
    <table border="1">
        <tr>
            <th>Member ID</th>
            <th>Name</th>
            <th>Phone Number</th>
            <th>Email</th>
            <th>Action</th>
        </tr>
        <?php
        if (count($members) > 0) {
            for ($i = 0; $i < count($members); $i++) {
                $member_code = "MEM" . str_pad($members[$i]['member_id'], 6, "0", STR_PAD_LEFT);
        ?>
        <tr>
            <td><?php echo $member_code; ?></td>
            <td><?php echo $members[$i]['full_name']; ?></td>
            <td><?php echo $members[$i]['phone']; ?></td>
            <td><?php echo $members[$i]['email']; ?></td>
            <td>
                <form method="post" action="15_member_edit.php">
                    <input type="hidden" name="member_id" value="<?php echo $members[$i]['member_id']; ?>">
                    <input type="submit" value="Edit">
                </form>
            </td>
        </tr>
        <?php
            }
        } else {
        ?>
        <tr>
            <td colspan="5">No member records found.</td>
        </tr>
        <?php
        }
        ?>
    </table>

    <hr>

    <h3>Register New Member</h3>
    <form method="post" action="14_member.php">
        <table border="1">
            <tr>
                <td>Full Name</td>
                <td><input type="text" name="name" required></td>
            </tr>
            <tr>
                <td>Gender</td>
                <td>
                    <input type="radio" name="gender" value="male" required> Male
                    <input type="radio" name="gender" value="female"> Female
                </td>
            </tr>
            <tr>
                <td>Phone Number</td>
                <td><input type="tel" name="phone" required></td>
            </tr>
            <tr>
                <td>Email</td>
                <td><input type="email" name="email" required></td>
            </tr>
            <tr>
                <td>Birthday</td>
                <td><input type="date" name="birthday" required></td>
            </tr>
        </table>
        <input type="submit" name="register_member" value="Register Member">
    </form>

    <hr>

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