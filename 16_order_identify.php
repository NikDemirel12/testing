<?php
session_start();
include("03_db.connect.php");

$error = "";
$register_error = "";
$search_phone = "";

// 1. Semak Existing Member bila butang Check Member ditekan
if (isset($_POST['check_member'])) {
    $search_phone = $_POST['search_phone'];

    $sql = "SELECT * FROM member WHERE phone = '$search_phone'";
    $result = mysqli_query($conn, $sql);
    $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);

    if (count($rows) > 0) {
        $_SESSION['member_id'] = $rows[0]['member_id'];
        $_SESSION['member_name'] = $rows[0]['full_name'];
        $_SESSION['member_phone'] = $rows[0]['phone'];

        header("Location: 17_order_take.php");
        exit();
    } else {
        $error = "Customer not a member.";
    }
}

// 2. Daftar Member Baru (member_id dijana auto oleh database sebagai INT)
if (isset($_POST['register_member'])) {
    $user_id = $_SESSION['user_id'];
    $full_name = $_POST['full_name'];
    $phone = $_POST['phone'];
    $gender = $_POST['gender'];
    $birthday = $_POST['birthday'];
    $email = $_POST['email'];

    // Semak dulu sama ada nombor telefon dah pernah didaftar
    $sql = "SELECT * FROM member WHERE phone = '$phone'";
    $result = mysqli_query($conn, $sql);
    $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);

    if (count($rows) > 0) {
        $register_error = "Phone number already registered. Please use Existing Member above.";
    } else {
        $sql = "INSERT INTO member (full_name, phone, gender, birthday, email, registered_by_user_id) VALUES ('$full_name', '$phone', '$gender', '$birthday', '$email', '$user_id')";

        if (mysqli_query($conn, $sql)) {
            $sql = "SELECT * FROM member WHERE phone = '$phone'";
            $result = mysqli_query($conn, $sql);
            $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);

            $_SESSION['member_id'] = $rows[0]['member_id'];
            $_SESSION['member_name'] = $rows[0]['full_name'];
            $_SESSION['member_phone'] = $rows[0]['phone'];

            header("Location: 17_order_take.php");
            exit();
        } else {
            $register_error = "Failed to register member: " . mysqli_error($conn);
        }
    }
}

// 3. Pelanggan Walk-in (Bukan Member)
if (isset($_POST['walk_in'])) {
    unset($_SESSION['member_id']);
    unset($_SESSION['member_name']);
    unset($_SESSION['member_phone']);

    header("Location: 17_order_take.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>New Order - Identify Customer - Sweet Box Bakery</title>
</head>
<body>

    <?php include("nav_cashier.php"); ?>

    <h2>New Order - Customer Identification</h2>

    <!-- 1. Semak Member Sedia Ada -->
    <h3>1. Existing Member</h3>
    <form method="post" action="">
        <table cellpadding="6" cellspacing="0">
            <tr>
                <td>Phone Number :</td>
                <td><input type="text" name="search_phone" value="<?php echo $search_phone; ?>" placeholder="e.g. 0123456789" required></td>
                <td><input type="submit" name="check_member" value="Check Member"></td>
            </tr>
        </table>
    </form>

    <?php
    if ($error != "") {
        echo "<p style='color:red;'><b>$error</b></p>";
    }
    ?>

    <br>
    <hr>

    <!-- 2. Daftar Pelanggan Baru sebagai Member -->
    <h3>2. Register New Member</h3>
    <form method="post" action="">
        <table cellpadding="6" cellspacing="0">
            <tr>
                <td>Full Name :</td>
                <td><input type="text" name="full_name" required></td>
            </tr>
            <tr>
                <td>Phone Number :</td>
                <td><input type="text" name="phone" value="<?php echo $search_phone; ?>" placeholder="e.g. 0123456789" required></td>
            </tr>
            <tr>
                <td>Gender :</td>
                <td>
                    <select name="gender" required>
                        <option value="">-- Select Gender --</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Birthday :</td>
                <td><input type="date" name="birthday" required></td>
            </tr>
            <tr>
                <td>Email :</td>
                <td><input type="email" name="email" required></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" name="register_member" value="Register & Continue"></td>
            </tr>
        </table>
    </form>

    <?php
    if ($register_error != "") {
        echo "<p style='color:red;'><b>$register_error</b></p>";
    }
    ?>

    <br>
    <hr>

    <!-- 3. Pelanggan Biasa (Bukan Member) -->
    <h3>3. Walk-in Customer (Non-Member)</h3>
    <form method="post" action="">
        <input type="submit" name="walk_in" value="Continue as Walk-in">
    </form>

</body>
</html>