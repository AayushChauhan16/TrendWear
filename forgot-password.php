<?php
include("conn.php");

$error1 = "";
$error2 = "";
$error3 = "";

if(isset($_POST['reset']))
{
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) == 0)
    {
        $error1 = "Email address not found!";
    }
   elseif($password == "")
    {
        $error2 = "Password is required!";
    }
    elseif(strlen($password) < 6)
    {
        $error2 = "Password must be at least 6 characters!";
    }
    elseif($confirm == "")
    {
        $error3 = "Confirm password is required!";
    }
    elseif($password != $confirm)
    {
        $error3 = "Passwords do not match!";
    }
    else
    {
        $sql = "UPDATE users SET password = '$password' WHERE email = '$email'";

        if(mysqli_query($conn, $sql))
        {
            echo "<script> 
            alert('Password updated successfully!');
            window.location.href = 'login.php';
            </script>";
            exit();
        }
        else
        {
            echo "<script>alert('Failed to update password!');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TrendWear | Reset Password</title>
    <link rel="stylesheet" href="login.css">
    <link rel="icon" type="image/png" href="images/favicon.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
</head>
<body>
    <header>
        <div class="navbar">
            <div class="logo">
                <h2>Trend<span>Wear</span></h2>
            </div>
            <div class="nav-icons">
                <a href="login.php"><i class="fa-regular fa-user"></i> Login</a>
                <a href="index.php"><i class="fa-solid fa-house"></i> Home</a>
            </div>
        </div>
        <div class="menu">
            <a href="index.php">Home</a>
            <a href="men.php">Men</a>
            <a href="women.php">Women</a>
            <a href="kids.php">Kids</a>
            <a href="shoes.php">Shoes</a>
        </div>
    </header>

    <section class="login-section">
        <div class="login-box">

            <div style="text-align:center;margin-bottom:20px;">
                <i class="fa-solid fa-lock" style="font-size:40px;color:#0d47a1;"></i>
            </div>

            <h2>Forgot Password</h2>
            <p>Create a new password for your TrendWear account.</p>
            <form action="#" method="POST">

                <div class="input-box">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" placeholder="Enter your registered email" required>
                     <?php
                        if($error1 != "")
                        {
                            echo "<p style='color:red; font-size:13px; margin-top:5px;'>$error1</p>";
                        }
                    ?>
                </div>

                <div class="input-box">
                    <label for="password">New Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter new password" minlength="6" required>
                    <?php
                        if($error2 != "")
                        {
                            echo "<p style='color:red; font-size:13px; margin-top:5px;'>$error2</p>";
                        }
                    ?>
                </div>

                <div class="input-box">
                    <label for="confirm-password">Confirm New Password</label>
                    <input type="password" id="confirm-password" name="confirm_password" placeholder="Confirm new password" minlength="6" required>
                    <?php
                        if($error3 != "")
                        {
                            echo "<p style='color:red; font-size:13px; margin-top:5px;'>$error3</p>";
                        }
                    ?>
                </div>

                <button type="submit" class="login-btn" name="reset">Update Password</button>

            </form>
            <div class="register">
                Remember your password? <a href="login.php">Login</a>
            </div>
        </div>
    </section>
</body>
</html>
