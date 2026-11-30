<?php
include("conn.php");
session_start();

$error1 = "";
$error2 = "";

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) == 0)
    {
        $error1 = "Email address not found!";
    }
    else
    {
        $user = mysqli_fetch_assoc($result);

        if($user['password'] != $password)
        {
            $error2 = "Incorrect Password!";
        }
        else
        {
            $_SESSION['userid'] = $user['id'];
            $_SESSION['username'] = $user['name'];
            $_SESSION['role'] = $user['role'];
        
            if($user['role'] == 'admin') {
                    echo "<script> 
                    alert('Admin login successful!');
                    window.location.href = 'admin/dashboard.php';
                    </script>";
            }
            else {
                    echo "<script>
                    alert('Login successful! Explore TrendWear');
                    window.location.href = 'index.php';
                    </script>";
            }

            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TrendWear | Login</title>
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

            <div class="search-box">
                <input type="text" placeholder="Search for products, brands and more">
                <button>
                    <i class="fa-solid fa-search"></i>
                </button>
            </div>

            <div class="nav-icons">
                <a href="login.php">
                    <i class="fa-regular fa-user"></i>
                    Login
                </a>
                <a href="wishlist.php">
                    <i class="fa-regular fa-heart"></i>
                    Wishlist
                </a>
                <a href="cart.php">
                    <i class="fa-solid fa-cart-shopping"></i>
                    Cart
                </a>
            </div>
        </div>

        <div class="menu">
            <a href="index.php">Home</a>
            <a href="men.php">Men</a>
            <a href="women.php">Women</a>
            <a href="kids.php">Kids</a>
            <a href="shoes.php">Shoes</a>
            <a href="#contact">Contact</a>
        </div>

    </header>

    <section class="login-section">
        <div class="login-box">
            <h2>Login</h2>
            <p>
                Welcome back! Login to continue shopping.
            </p>
            <form action="#" method="POST">
                <div class="input-box">
                    <label>Email Address</label>
                    <input type="email" placeholder="Enter your email" required name="email">
                    <?php
                        if($error1 != "")
                        {
                            echo "<p style='color:red; font-size:13px; margin-top:5px;'>$error1</p>";
                        }
                    ?>
                </div>
                <div class="input-box">
                    <label>Password</label>
                    <input type="password" placeholder="Enter your password" required name="password">
                    <?php
                        if($error2 != "")
                        {
                            echo "<p style='color:red; font-size:13px; margin-top:5px;'>$error2</p>";
                        }
                    ?>
                </div>
                <div class="remember">
                    <a href="forgot-password.php">Forgot Password?</a>
                </div>

                <button class="login-btn" name="login">
                    Login
                </button>
            </form>

            <div class="register">
                Don't have an account?
                <a href="register.php">
                    Register
                </a>
            </div>
        </div>
    </section>

    <footer id="contact">
        <div class="footer-container">
            <div>
                <h3>Trend<span>Wear</span></h3>
                <p>
                    Your one-stop destination for stylish and affordable fashion.
                </p>
            </div>

            <div>
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="men.php">Men</a></li>
                    <li><a href="women.php">Women</a></li>
                    <li><a href="kids.php">Kids</a></li>
                    <li><a href="shoes.php">Shoes</a></li>
                </ul>
            </div>

            <div>
                <h3>Customer Service</h3>
                <ul>
                    <li><a href="#">My Orders</a></li>
                    <li><a href="#">Wishlist</a></li>
                    <li><a href="faq.php">FAQs</a></li>
                </ul>
            </div>

            <div>
                <h3>Contact Us</h3>
                <ul class="contact-list">
                    <li>
                        <i class="fa-solid fa-location-dot"></i>
                        Rajkot, Gujarat
                    </li>
                    <li>
                        <i class="fa-solid fa-phone"></i>
                        +91 98765 43210
                    </li>
                    <li>
                        <i class="fa-solid fa-envelope"></i>
                        support@trendwear.com
                    </li>
                    <li>
                        <i class="fa-solid fa-clock"></i>
                        Mon - Sat : 9:00 AM - 7:00 PM
                    </li>
                </ul>
            </div>
        </div>

        <hr>
        <p>© 2026 TrendWear. All Rights Reserved.</p>
    </footer>

</body>

</html>