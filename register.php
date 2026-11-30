<?php
include("conn.php");

$error1 = "";
$error2 = "";
$error3 = "";
$error4 = "";
$error5 = "";

if(isset($_POST['register']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if($name == "")
    {
        $error1 = "Name is required!";
    }
    elseif($email == "")
    {
        $error2 = "Email is required!";
    }
    elseif(strpos($email, "@") === false || strpos($email, ".") === false)
    {
        $error2 = "Invalid email address!";
    }
    elseif($phone == "")
    {
        $error3 = "Phone number is required!";
    }
    elseif(strlen($phone) != 10 || !is_numeric($phone))
    {
        $error3 = "Phone number must contain 10 digits!";
    }
    elseif($password == "")
    {
        $error4 = "Password is required!";
    }
    elseif(strlen($password) < 6)
    {
        $error4 = "Password must be at least 6 characters!";
    }
    elseif($confirm_password == "")
    {
        $error5 = "Confirm password is required!";
    }
    elseif($password != $confirm_password)
    {
        $error5 = "Password do not match!";
    }
    else
    {
        $sql = "SELECT * FROM users WHERE email = '$email'";
        $result = mysqli_query($conn, $sql);

        if(mysqli_num_rows($result) > 0)
        {
            $error2 = "Email address already exists!";
        }
        else
        {

        
        $sql = "INSERT INTO users(name, email, phone, password) VALUES ('$name', '$email', '$phone', '$password')";

        if(mysqli_query($conn, $sql))
        {
            echo "<script>alert('Registration successful!');
                   window.location.href = 'index.php';
            </script>";
        }
        else
        {
            echo "<script>alert('Registration failed!');</script>";
        }
      }
    }
}
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>TrendWear | Register</title>
    <link rel="stylesheet" href="login.css" />
    <link rel="icon" type="image/png" href="images/favicon.png" />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
    />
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
        <a href="men.php">Men</a>
        <a href="women.php">Women</a>
        <a href="kids.php">Kids</a>
        <a href="shoes.php">Shoes</a>
      </div>

    </header>

    <section class="login-section">
      <div class="login-box">
        <h2>Create Account</h2>
        <p>Register to start shopping with TrendWear.</p>

        <form id="registerForm" action="#" method="POST">

          <div class="input-box">
            <label for="registerName">Full Name</label>
            <input id="registerName" type="text" name="name" required/>

            <?php
              if($error1 != "")
              {
                  echo "<p style='color:red; font-size:13px; margin-top:5px;'>$error1</p>";
              }
            ?>
          </div>

          <div class="input-box">
            <label for="registerEmail">Email Address</label>
            <input id="registerEmail" type="email" name="email" required/>

            <?php
              if($error2 != "")
              {
                  echo "<p style='color:red; font-size:13px; margin-top:5px;'>$error2</p>";
              }
            ?>
          </div>

          <div class="input-box">
            <label for="registerPhone">Phone Number</label>
            <input id="registerPhone" type="tel" pattern="[0-9]{10}" minlength="10" maxlength="10" name="phone" required/>
            
            <?php
              if($error3 != "")
              {
                  echo "<p style='color:red; font-size:13px; margin-top:5px;'>$error3</p>";
              }
            ?>
          </div>

          <div class="input-box">
            <label for="registerPassword">Password</label>
            <input id="registerPassword" type="password" minlength="6" name="password" required/>
            
            <?php
              if($error4 != "")
              {
                  echo "<p style='color:red; font-size:13px; margin-top:5px;'>$error4</p>";
              }
            ?>
          </div>

          <div class="input-box">
            <label for="confirmPassword">Confirm Password</label>
            <input id="confirmPassword" type="password" minlength="6" name="confirm_password" required/>

            <?php
              if($error5 != "")
              {
                  echo "<p style='color:red; font-size:13px; margin-top:5px;'>$error5</p>";
              }
            ?>
          </div>

        <input type="submit" value="Register" class="login-btn" name="register">
        </form>

          <div class="register">
            Already have an account? <a href="login.php">Login</a>
          </div>

      </div>

    </section>
  </body>
</html>