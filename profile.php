<?php
session_start();
include("conn.php");

if(!isset($_SESSION['userid']))
{
    header("location:login.php");
    exit();
}

$id = $_SESSION['userid'];
$sql = "SELECT * FROM users WHERE id = '$id'";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile | TrendWear</title>
    <link rel="stylesheet" href="profile.css">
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
            <button><i class="fa-solid fa-search"></i></button>
        </div>

        <div class="nav-icons">
            <a href="profile.php">
                <i class="fa-regular fa-user"></i> My Profile
            </a>
            <a href="wishlist.php">
                <i class="fa-regular fa-heart"></i> Wishlist
            </a>
            <a href="cart.php">
                <i class="fa-solid fa-cart-shopping"></i> Cart
            </a>
            <a href="orders.php">
                <i class="fa-solid fa-truck"></i> Orders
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

<section class="profile-section">
    <div class="profile-heading">
        <h1>My Account</h1>
        <p>Welcome back, <?php echo $user['name']; ?>!</p>
    </div>

    <div class="profile-container">
        <aside class="profile-sidebar">
            <div class="profile-user">
                <div class="profile-avatar">
                    <i class="fa-solid fa-user"></i>
                </div>
                <h3><?php echo $user['name']; ?></h3>
                <p><?php echo $user['email']; ?></p>
            </div>

            <nav class="profile-menu">
                <a href="profile.php" class="active">
                    <i class="fa-regular fa-user"></i> My Profile
                </a>
                <a href="orders.php">
                    <i class="fa-solid fa-box"></i> My Orders
                </a>
                <a href="wishlist.php">
                    <i class="fa-regular fa-heart"></i> My Wishlist
                </a>
                <a href="cart.php">
                    <i class="fa-solid fa-cart-shopping"></i> My Cart
                </a>
                <a href="logout.php">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </a>
            </nav>
        </aside>

        <main class="profile-content">
            <div class="content-heading">
                <h2>Personal Information</h2>
                <p>View your account details below.</p>
            </div>

            <div class="details-grid">
                <div class="detail-item">
                    <label>Full Name</label>
                    <p><?php echo $user['name']; ?></p>
                </div>

                <div class="detail-item">
                    <label>Email Address</label>
                    <p><?php echo $user['email']; ?></p>
                </div>

                <div class="detail-item">
                    <label>Phone Number</label>
                    <p><?php echo $user['phone']; ?></p>
                </div>

                <div class="detail-item">
                    <label>Account Type</label>
                    <p><?php echo $user['role']; ?></p>
                </div>
            </div>

            <div class="account-note">
                <i class="fa-solid fa-circle-info"></i>
                Your personal information is linked to your TrendWear account.
            </div>
        </main>
    </div>
</section>

<footer id="contact">
    <div class="footer-container">
        <div>
            <h3>Trend<span>Wear</span></h3>
            <p>Your one-stop destination for stylish and affordable fashion.</p>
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
                <li><a href="orders.php">My Orders</a></li>
                <li><a href="wishlist.php">Wishlist</a></li>
                <li><a href="faq.php">FAQs</a></li>
            </ul>
        </div>

        <div>
            <h3>Contact Us</h3>
            <ul class="contact-list">
                <li><i class="fa-solid fa-location-dot"></i> Rajkot, Gujarat</li>
                <li><i class="fa-solid fa-phone"></i> +91 98765 43210</li>
                <li><i class="fa-solid fa-envelope"></i> support@trendwear.com</li>
                <li><i class="fa-solid fa-clock"></i> Mon - Sat : 9:00 AM - 7:00 PM</li>
            </ul>
        </div>
    </div>

    <hr>
    <p class="copyright">© 2026 TrendWear. All Rights Reserved.</p>
</footer>

</body>
</html>