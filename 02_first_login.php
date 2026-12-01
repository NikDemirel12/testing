<?php
session_start();
include ("03_db.connect.php");

$error = "";
$proceed = true;

// URL block
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
} else {
    header("Location: 01_login.php");
    exit();
}

// bila nak update new 
if (isset($_POST['update'])) {
    $new_username= $_POST['username'];
    $new_password= $_POST['new_password'];
    $confirm_password= $_POST['confirm_password'];

    //kalau ada detail yang tak isi
    if ($new_username == "" OR $new_password == "" OR $confirm_password == "") {
        $error = "Please fill in all fields.";
        $proceed = false;
    } else {
        $proceed = true;
    }

    //make sure both password sama
    if ($proceed == true) {
        if ($new_password == $confirm_password) {
            $proceed = true;
        } else {
            $error = "New password and confirm password do not match.";
            $proceed = false;
        }
    }

    //check if username baru available tak
    if ($proceed == true) {
        //nak check username available ke tak, tapi xnk kira user tu sendiri
        $sql = "SELECT * FROM user WHERE username = '$new_username' AND user_id != '$user_id'";
        $result = mysqli_query($conn, $sql);
        $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);

        if (count($rows) > 0) {
            $error = "Username already exists. Please choose another username.";
            $proceed = false;
        } else {
            $proceed = true;
        }
    }

    //hash password baru & update database
    if ($proceed == true) {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $sql = "UPDATE user SET username = '$new_username', password = '$hashed_password', is_first_login = 0 WHERE user_id = '$user_id'";

        if (mysqli_query($conn, $sql)) {
            session_unset();
            session_destroy();

            header("Location: 01_login.php");
            exit();
        } else {
            $error = "Failed to update login details: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>First Login - Sweet Box Bakery</title>
</head>
<body>
    <h1>Sweet Box Bakery</h1>
    <hr>
    <h2>First Login</h2>

    <p>Please update your login details before using the system.</p>

    <?php
    if ($error == "") {
        // tiada error
    } else {
        echo "<p style='color:red;'>$error</p>";
    }
    ?>

    <form method="post" action="02_first_login.php">
        <table border="1">
            <tr>
                <td>New Username</td>
                <td><input type="text" name="username" value="<?php echo $_SESSION['username']; ?>" required></td>
            </tr>
            <tr>
                <td>New Password</td>
                <td><input type="password" name="new_password" required></td>
            </tr>
            <tr>
                <td>Confirm New Password</td>
                <td><input type="password" name="confirm_password" required></td>
            </tr>
        </table>

        <input type="submit" name="update" value="Update Login Details">
    </form>

    <hr>
    <form method="post" action="01_login.php">
        <input type="submit" value="Back to Login">
    </form>

</body>
</html>
