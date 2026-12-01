<?php
session_start();
include("03_db.connect.php");

$success = "";
$error = "";

// 1. Check session
if(isset($_SESSION['user_id'])){
    $user_id = $_SESSION['user_id'];
}else{
    header("Location: 01_login.php");
    exit();
}

// 2. Pastikan hanya Owner boleh access
if($_SESSION['role'] == "owner"){
    $proceed = true;
}else{
    header("Location: 01_login.php");
    exit();
}


// 3. Register New Manager
if(isset($_POST['register_manager'])){

    $full_name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $gender = "";

    if(isset($_POST['gender'])){
        $gender = trim($_POST['gender']);
    }

    $birthday = trim($_POST['birthday']);
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    // Check required fields
    if($full_name == "" OR $phone == "" OR $gender == "" OR
       $birthday == "" OR $username == "" OR
       $password == "" OR $confirm_password == ""){

        $error = "Please fill in all required fields.";

    }else{

        // Check password
        if($password == $confirm_password){

            // Check username availability
            $check_sql = "SELECT * FROM user
                          WHERE username = '$username'";

            $check_result = mysqli_query($conn, $check_sql);

            if($check_result == false){

                $error = "Error checking username.";

            }else{

                $check_rows = mysqli_fetch_all($check_result, MYSQLI_ASSOC);

                if(count($check_rows) > 0){

                    $error = "Username already exists.";

                }else{

                    // Hash password
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                    // Insert new Manager
                    $insert_sql = "INSERT INTO user
                    (full_name, phone, gender, birthday, username, password,
                     role, status, is_first_login, created_by_user_id)
                    VALUES
                    ('$full_name', '$phone', '$gender', '$birthday',
                     '$username', '$hashed_password', 'manager',
                     'active', 1, '$user_id')";

                    if(mysqli_query($conn, $insert_sql)){

                        $success = "Manager registered successfully.";

                    }else{

                        $error = "Failed to register manager: " . mysqli_error($conn);

                    }
                }
            }

        }else{

            $error = "Password and Confirm Password do not match.";

        }
    }
}


// 4. Update Manager Status
if(isset($_POST['update_status'])){

    $target_id = $_POST['target_user_id'];
    $new_status = $_POST['status'];

    if($new_status == "active" OR $new_status == "inactive"){

        $update_sql = "UPDATE user
                       SET status = '$new_status'
                       WHERE user_id = '$target_id'
                       AND role = 'manager'";

        if(mysqli_query($conn, $update_sql)){

            $success = "Manager status updated successfully.";

        }else{

            $error = "Failed to update manager status.";

        }
    }
}


// 5. Retrieve all Manager records
$sql = "SELECT * FROM user
        WHERE role = 'manager'
        ORDER BY user_id ASC";

$result = mysqli_query($conn, $sql);

if($result == false){
    echo "Error retrieving manager records: " . mysqli_error($conn);
    exit();
}

$managers = mysqli_fetch_all($result, MYSQLI_ASSOC);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Manager Management - Sweet Box Bakery</title>
</head>
<body>

<h1>Sweet Box Bakery</h1>
<hr>

<h3>Register New Manager</h3>

<?php
if($success != ""){
    echo "<p style='color:green;'><b>$success</b></p>";
}

if($error != ""){
    echo "<p style='color:red;'><b>$error</b></p>";
}
?>

<form method="post" action="07_manager.php">

    <table border="1" cellpadding="6" cellspacing="0">

        <tr>
            <td>Full Name</td>
            <td>
                <input type="text" name="name" required>
            </td>
        </tr>

        <tr>
            <td>Phone Number</td>
            <td>
                <input type="tel" name="phone" required>
            </td>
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
            <td>
                <input type="date" name="birthday" required>
            </td>
        </tr>

        <tr>
            <td>Username</td>
            <td>
                <input type="text" name="username" required>
            </td>
        </tr>

        <tr>
            <td>Temporary Password</td>
            <td>
                <input type="password" name="password" required>
            </td>
        </tr>

        <tr>
            <td>Confirm Password</td>
            <td>
                <input type="password" name="confirm_password" required>
            </td>
        </tr>

    </table>

    <br>

    <input type="submit" name="register_manager" value="Register Manager">

</form>

<hr>


<h3>Registered Managers</h3>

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
    if(count($managers) > 0){

        for($i = 0; $i < count($managers); $i++){

            $manager_code = "MGR" . str_pad(
                $managers[$i]['user_id'], 6, "0", STR_PAD_LEFT
            );
    ?>

    <tr>
        <td><?php echo $manager_code; ?></td>
        <td><?php echo $managers[$i]['full_name']; ?></td>
        <td><?php echo $managers[$i]['username']; ?></td>
        <td><?php echo $managers[$i]['phone']; ?></td>
        <td><?php echo $managers[$i]['gender']; ?></td>
        <td><?php echo $managers[$i]['birthday']; ?></td>
        <td><?php echo $managers[$i]['status']; ?></td>

        <td>
            <form method="post" action="07_manager.php">
                <input type="hidden" name="target_user_id"
                value="<?php echo $managers[$i]['user_id']; ?>">

                <input type="radio" name="status"
                value="active"
                <?php if($managers[$i]['status'] == "active"){ echo "checked"; } ?>>
                Active

        <br>
                <input type="radio" name="status"
                value="inactive"
                <?php if($managers[$i]['status'] == "inactive"){ echo "checked"; } ?>>
                Inactive
        <br>
                <input type="submit" name="update_status" value="Update">
            </form>
        </td>
    </tr>

    <?php
        }

    }else{
    ?>

    <tr>
        <td colspan="8">No manager record found.</td>
    </tr>

    <?php
    }
    ?>

</table>

<br>

<form method="post" action="04_dashboard_owner.php">
    <input type="submit" value="Back to Dashboard">
</form>

</body>
</html>