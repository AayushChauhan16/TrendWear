<?php
include("conn.php");
session_start();

$category = "";
include("search.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TrendWear | Home</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="homePage.css">
    <link rel="icon" type="image/png" href="images/favicon.png">
</head>

<body>

    <header>
        <nav class="navbar">
            <div class="logo">
                <h2>Trend<span>Wear</span></h2>
            </div>

            <form class="search-box" method="GET" action="#result">
                <input type="text" name="search" placeholder="Search for products, brands and more"
                    value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">

                <button type="submit">
                    <i class="fa-solid fa-search"></i>
                </button>
            </form>

            <div class="nav-icons">
                <?php
                if (isset($_SESSION['userid'])) {
                    echo '<a href="profile.php">
                        <i class="fa-regular fa-user"></i>
                        My Profile
                        </a>';
                } else {
                    echo '<a href="login.php">
                        <i class="fa-regular fa-user"></i>
                        Login
                        </a>';
                }
                ?>

                <a href="wishlist.php">
                    <i class="fa-regular fa-heart"></i>
                    Wishlist
                </a>

                <a href="cart.php">
                    <i class="fa-solid fa-cart-shopping"></i>
                    Cart
                </a>

                <a href="orders.php">
                    <i class="fa-solid fa-truck"></i>
                    Orders
                </a>
            </div>
        </nav>

        <div class="menu">
            <a href="men.php">Men</a>
            <a href="women.php">Women</a>
            <a href="kids.php">Kids</a>
            <a href="shoes.php">Shoes</a>
            <a href="#contact">Contact</a>
        </div>

    </header>

    <section class="hero">
        <div class="hero-content">
            <h1>New Collection 2026</h1>
            <p>
                Discover the latest fashion trends for Men, Women and Kids.
            </p>
            <a href="men.php" class="btn">
                Shop Now
            </a>
        </div>

        <div class="hero-image">
            <img src="images/banner.png" alt="Banner">
        </div>
    </section>

    <section class="categories">
        <div class="category-card">
            <img src="images/man.png" alt="">
            <h3>Men</h3>
            <a href="men.php">Shop Now</a>
        </div>

        <div class="category-card">
            <img src="images/woman.png" alt="">
            <h3>Women</h3>
            <a href="women.php">Shop Now</a>
        </div>

        <div class="category-card">
            <img src="images/kids.png" alt="">
            <h3>Kids</h3>
            <a href="kids.php">Shop Now</a>
        </div>

        <div class="category-card">
            <img src="images/shoes.png" alt="">
            <h3>Shoes</h3>
            <a href="shoes.php">Shop Now</a>
        </div>
    </section>

    <section class="features">
        <div class="feature">
            <i class="fa-solid fa-truck-fast"></i>
            <h4>Free Delivery</h4>
            <p>On orders above ₹999</p>
        </div>

        <div class="feature">
            <i class="fa-solid fa-rotate-left"></i>
            <h4>Easy Returns</h4>
            <p>7 Days Return Policy</p>
        </div>

        <div class="feature">
            <i class="fa-solid fa-shield-halved"></i>
            <h4>Secure Payment</h4>
            <p>100% Safe Payments</p>
        </div>

        <div class="feature">
            <i class="fa-solid fa-headset"></i>
            <h4>24×7 Support</h4>
            <p>Always Here To Help</p>
        </div>
    </section>

    <?php
    if (isset($_GET['search']) && $_GET['search'] != "") {
        ?>

        <section class="products">
            <h2>Search Results for "<?php echo htmlspecialchars($_GET['search']); ?>"</h2>

            <br>
            <div class="product-grid">

                <?php
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        ?>

                        <div class="product-card" id="result">
                            <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="Product">

                            <h3><?php echo htmlspecialchars($row['productName']); ?></h3>

                            <p>₹<?php echo htmlspecialchars($row['price']); ?></p>

                            <button>
                                <a href="<?php echo htmlspecialchars($row['category']); ?>.php">
                                    Explore
                                </a>
                            </button>

                        </div>

                        <?php
                    }
                } else {
                    echo "<h3>No products found!</h3>";
                }
                ?>

            </div>
        </section>

        <?php
    }
    ?>

    <?php
    if (!isset($_GET['search']) || $_GET['search'] == "") {
        ?>

        <section class="products">
            <h2>Best Sellers</h2>

            <div class="product-grid">

                <div class="product-card" data-category="men">
                    <img src="images/blacktshirt.png" alt="">
                    <h3>Black T-Shirt</h3>
                    <p>₹499</p>
                    <button><a href="men.php">Explore</a></button>
                </div>

                <div class="product-card" data-category="men">
                    <img src="images/denimshirt.png" alt="">
                    <h3>Denim Shirt</h3>
                    <p>₹799</p>
                    <button><a href="men.php">Explore</a></button>
                </div>

                <div class="product-card" data-category="men">
                    <img src="images/bluejeans.png" alt="">
                    <h3>Blue Jeans</h3>
                    <p>₹1299</p>
                    <button><a href="men.php">Explore</a></button>
                </div>

                <div class="product-card" data-category="shoes">
                    <img src="images/shoes.png" alt="">
                    <h3>Shoes</h3>
                    <p>₹999</p>
                    <button><a href="shoes.php">Explore</a></button>
                </div>

            </div>
        </section>

        <?php
    }
    ?>

    <?php
    if (!isset($_GET['search']) || $_GET['search'] == "") {
        ?>

        <section class="trending">
            <h2>Trending Categories</h2>
            <br>

            <div class="trending-list">
                <div>T-Shirts</div>
                <div>Shirts</div>
                <div>Jeans</div>
                <div>Shoes</div>
            </div>
        </section>

        <?php
    }
    ?>

    <footer id="contact">
        <div class="footer-container">

            <div>
                <h3>Trend<span>Wear</span></h3>
                <p>Fashion for everyone.</p>
            </div>

            <div>
                <h3>Shop</h3>
                <ul>
                    <li><a href="men.php">Men</a></li>
                    <li><a href="women.php">Women</a></li>
                    <li><a href="kids.php">Kids</a></li>
                    <li><a href="shoes.php">Shoes</a></li>
                </ul>
            </div>

            <div>
                <h3>Customer Service</h3>
                <ul>
                    <li><a href="#">Contact Us</a></li>
                    <li><a href="orders.php">Track Order</a></li>
                    <li><a href="faq.php">FAQs</a></li>
                </ul>
            </div>

            <div>
                <h3>Contact Us</h3>

                <ul class="contact-list">
                    <li>
                        <i class="fa-solid fa-location-dot"></i>
                        Rajkot, Gujarat, India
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

        <p align="center">
            © 2026 TrendWear. All Rights Reserved.
        </p>
    </footer>

</body>

</html>