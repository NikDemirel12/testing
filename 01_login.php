<?php
session_start();
include ("03_db.connect.php");

$error = "";
$proceed = true;

//bila login
if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    //check username and password 
    //(kalau kosong)
    if($username == "" OR $password == ""){
        $error = "Please enter username and password.";
        $proceed = false;

    //(kalau ada)
    }else{
        $proceed = true;
    }

    //bila ada, check database user
    if($proceed == true){
        $sql = "SELECT * FROM user WHERE username = '$username'";
        $result = mysqli_query($conn, $sql);

        //1. check username wujud ke tak
        if(mysqli_num_rows($result) == 1){
            $row = mysqli_fetch_assoc($result);
            $proceed = true;

        //1. kalau tak wujud
        }else{
            $error = "Invalid username or password.";
            $proceed = false;

            //record user tak wujud
            $sql = "INSERT INTO login_log(attempt_time, username_entered, status, failure_reason)
            VALUES (NOW(), '$username', 'failed', 'Unknown username')";
            mysqli_query($conn, $sql);
        }
    }

        //2. check user status
        //(status: active)
        if($proceed == true){
            if($row['status'] == "active"){
            $proceed = true;

            //(status:tak aktif)
            }else{
                $error = "Your account is Inactive.";
                $proceed = false;

                //rekod akaun tidak aktif
                $sql = "INSERT INTO login_log(attempt_time, username_entered, status, failure_reason)
                VALUES (NOW(), '$username', 'failed', 'Inactive account')";
                mysqli_query($conn, $sql);
            }
        }

        //3. check password
        if($proceed == true){
            if(password_verify($password, $row['password'])){
                $proceed = true;

            }else{
                $error = "Invalid username or password.";
                $proceed = false;

                //rekod password salah
                $sql = "INSERT INTO login_log(attempt_time, username_entered, status, failure_reason)
                VALUES (NOW(), '$username', 'failed', 'Wrong password')";
                mysqli_query($conn, $sql);
            }
        }

        //4. check user role
        if($proceed == true){
            if($row['role'] == "owner"){
                $proceed = true;

            }else{
                if($row['role'] == "manager"){
                    $proceed = true;

                }else{
                    if($row['role'] == "cashier"){
                        $proceed = true;

                    }else{
                        $error = "Invalid username or password.";
                        $proceed = false;
                    }
                }
            }
        }   

    //5. rekod login 
    if($proceed == true){
        $sql = "INSERT INTO login_log(attempt_time, username_entered, status, failure_reason)
        VALUES (NOW(), '$username', 'success', NULL)";
        mysqli_query($conn, $sql);

        //simpan data guna session
        $_SESSION['user_id'] = $row['user_id'];
        $_SESSION['full_name'] = $row['full_name'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['role'] = $row['role'];

        //6. check first login
        if($row['is_first_login'] == 1){
            header("Location: 02_first_login.php");
            exit();

        }else{
            $proceed = true;
        }
    }

        //7. bila dah bukan first login
        if($proceed == true){
            if($row['role'] == "owner"){
                header("Location: 04_dashboard_owner.php");
                exit();

            }else{
                if($row['role'] == "manager"){
                    header("Location: 05_dashboard_manager.php");
                    exit();

                }else{
                    if($row['role'] == "cashier"){
                        header("Location: 06_dashboard_cashier.php");
                        exit();
                    }
                }
            }
        }      
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Login - Sweet Box Bakery</title>
</head>
<body>

<h1>Sweet Box Bakery</h1>
<hr>
<h2>Staff Login</h2>

<?php
if($error!=""){
    echo "<p style='color:red;'>$error</p>";
}
?>

<form method="post" action="01_login.php">  
    <table border="1">
        <tr>
            <td>Username</td>
            <td><input type="text" name="username" required></td>
        </tr>
        <tr>
            <td>Password</td>
            <td><input type="password" name="password" required></td>
        </tr>
    </table>

    <input type="submit" name="login" value="Login">
</form>

<hr>
<form method="post" action="00_index.php">
    <input type="submit" value="Back">
</form>   
</body>
</html>
