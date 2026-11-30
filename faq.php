<?php
include("conn.php");
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TrendWear | FAQ</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="faq.css">
    <link rel="icon" type="image/png" href="images/favicon.png">
</head>

<body>

    <header>
        <nav class="navbar">

            <div class="logo">
                <h2>Trend<span>Wear</span></h2>
            </div>

            <form class="search-box" method="GET" action="index.php">
                <input type="text" name="search" placeholder="Search for products, brands and more">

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
            <a href="index.php#contact">Contact</a>
        </div>

    </header>

    <section class="faq-banner">

        <div>
            <h1>Frequently Asked Questions</h1>

            <p>
                Find answers to common questions about shopping
                with TrendWear.
            </p>

            <a href="#faq-section" class="btn">
                Explore FAQs
            </a>
        </div>

    </section>

    <section class="faq-container" id="faq-section">

        <div class="faq-heading">
            <h2>How Can We Help You?</h2>
            <p>
                Here are some commonly asked questions to help you
                with your shopping experience.
            </p>
        </div>

        <div class="faq-category">

            <h3>
                <i class="fa-solid fa-user"></i>
                Account & Registration
            </h3>

            <details class="faq-item">
                <summary>How can I create an account on TrendWear?</summary>
                <p>
                    Click on the Login option and select the registration
                    option. Enter your required details and submit the form
                    to create your account.
                </p>
            </details>

            <details class="faq-item">
                <summary>What should I do if I forget my password?</summary>
                <p>
                    Go to the Login page and select Forgot Password.
                    Enter your registered email address and follow
                    the instructions to set a new password.
                </p>
            </details>

            <details class="faq-item">
                <summary>Can I update my profile information?</summary>
                <p>
                    Yes. Log in to your account and visit the My Profile
                    section to manage your available profile information.
                </p>
            </details>

        </div>

        <div class="faq-category">

            <h3>
                <i class="fa-solid fa-box"></i>
                Orders & Delivery
            </h3>

            <details class="faq-item">
                <summary>How can I place an order?</summary>
                <p>
                    Select your favourite products, add them to your cart,
                    proceed to checkout, enter the required details and
                    place your order.
                </p>
            </details>

            <details class="faq-item">
                <summary>How can I track my order?</summary>
                <p>
                    Visit the Orders section from the navigation bar or
                    your profile. You can check your order details and
                    current order status there.
                </p>
            </details>

            <details class="faq-item">
                <summary>Can I cancel my order?</summary>
                <p>
                    Yes. You can cancel an eligible order from the
                    My Orders section, subject to its current order status.
                </p>
            </details>

            <details class="faq-item">
                <summary>Is delivery free on all orders?</summary>
                <p>
                    Free delivery is available on orders above ₹999.
                </p>
            </details>

        </div>

        <div class="faq-category">

            <h3>
                <i class="fa-solid fa-credit-card"></i>
                Payments & Coupons
            </h3>

            <details class="faq-item">
                <summary>What payment options are available?</summary>
                <p>
                    You can enter your card details through the payment
                    section available during checkout.
                </p>
            </details>

            <details class="faq-item">
                <summary>How can I apply a coupon code?</summary>
                <p>
                    Enter your valid coupon code in the coupon section
                    of your cart or checkout page and apply it to
                    receive the available discount.
                </p>
            </details>

            <details class="faq-item">
                <summary>Why is my coupon code not working?</summary>
                <p>
                    Check whether the coupon code is entered correctly
                    and whether it is valid according to its discount
                    conditions.
                </p>
            </details>

        </div>

        <div class="faq-category">

            <h3>
                <i class="fa-solid fa-rotate-left"></i>
                Returns & Wishlist
            </h3>

            <details class="faq-item">
                <summary>What is the return policy of TrendWear?</summary>
                <p>
                    TrendWear provides a 7-day return policy.
                    Please check the applicable return conditions
                    before requesting a return.
                </p>
            </details>

            <details class="faq-item">
                <summary>How can I add products to my wishlist?</summary>
                <p>
                    Click the heart icon available on a product card
                    to add that product to your wishlist. You can
                    view saved products from the Wishlist section.
                </p>
            </details>

            <details class="faq-item">
                <summary>Can I remove products from my wishlist?</summary>
                <p>
                    Yes. Visit your Wishlist page and use the
                    remove option to delete products from your list.
                </p>
            </details>

        </div>

    </section>

    <section class="faq-support">

        <i class="fa-solid fa-headset"></i>

        <h2>Still Have Questions?</h2>

        <p>
            Can't find the answer you are looking for?
            Feel free to contact our support team.
        </p>

        <a href="#contact" class="btn">
            <i class="fa-solid fa-envelope"></i>
            Contact Us
        </a>

    </section>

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
                    <li><a href="index.php#contact">Contact Us</a></li>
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