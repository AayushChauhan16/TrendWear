<?php
include("conn.php");
session_start();

if (!isset($_SESSION['userid'])) {
    header("Location: login.php");
    exit();
}

$user_id = (int) $_SESSION['userid'];

// ADD TO CART

if (isset($_POST['add_to_cart'])) {
    $product_id = (int) $_POST['product_id'];

    $product_sql = "SELECT stock FROM product
                    WHERE id = '$product_id'";

    $product_result = mysqli_query($conn, $product_sql);
    $product = mysqli_fetch_assoc($product_result);

    if (!$product) {
        $_SESSION['wishlist_message'] = "Product not found!";
    } elseif ($product['stock'] <= 0) {
        $_SESSION['wishlist_message'] = "Sorry, this product is out of stock!";
    } else {
        $check_cart = "SELECT * FROM cart_items
                       WHERE user_id = '$user_id'
                       AND product_id = '$product_id'";

        $cart_result = mysqli_query($conn, $check_cart);

        if (mysqli_num_rows($cart_result) > 0) {
            $cart_row = mysqli_fetch_assoc($cart_result);

            if ($cart_row['quantity'] < $product['stock']) {
                $update_cart = "UPDATE cart_items
                                SET quantity = quantity + 1
                                WHERE user_id = '$user_id'
                                AND product_id = '$product_id'";

                mysqli_query($conn, $update_cart);

                $_SESSION['wishlist_message'] = "Product quantity updated in your cart!";
            } else {
                $_SESSION['wishlist_message'] = "Maximum available stock already added to your cart!";
            }
        } else {
            $insert_cart = "INSERT INTO cart_items
                            (user_id, product_id, quantity)
                            VALUES ('$user_id', '$product_id', 1)";

            if (mysqli_query($conn, $insert_cart)) {
                $_SESSION['wishlist_message'] = "Product successfully added to your cart!";
            } else {
                $_SESSION['wishlist_message'] = "Unable to add product to cart!";
            }
        }
    }

    header("Location: wishlist.php");
    exit();
}

// REMOVE PRODUCT FROM WISHLIST

if (isset($_POST['remove_wishlist'])) {
    $product_id = (int) $_POST['product_id'];

    $delete_sql = "DELETE FROM wishlist
                   WHERE user_id = '$user_id'
                   AND product_id = '$product_id'";

    if (mysqli_query($conn, $delete_sql)) {
        $_SESSION['wishlist_message'] = "Product removed from your wishlist!";
    } else {
        $_SESSION['wishlist_message'] = "Unable to remove product from wishlist!";
    }

    header("Location: wishlist.php");
    exit();
}

// FETCH WISHLIST PRODUCTS

$wishlist_sql = "SELECT product.*
                 FROM wishlist
                 INNER JOIN product
                 ON wishlist.product_id = product.id
                 WHERE wishlist.user_id = '$user_id'";

$wishlist_result = mysqli_query($conn, $wishlist_sql);

$wishlist_count = mysqli_num_rows($wishlist_result);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TrendWear | My Wishlist</title>
    <link rel="stylesheet" href="wishlist.css">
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
                    <i class="fa-solid fa-heart"></i>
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

    <main class="main">

        <div class="breadcrumb">
            <a href="index.php">Home</a>
            <span>></span>
            <span>My Wishlist</span>
        </div>

        <section class="wishlist-banner">
            <div class="banner-content">
                <h1>My Wishlist ❤️</h1>
                <p>
                    Save your favorite fashion products here.
                    Add them to your cart anytime and shop later.
                </p>
            </div>
        </section>

        <?php
        if (isset($_SESSION['wishlist_message'])) {
            echo '<div class="wishlist-message">';
            echo '<i class="fa-solid fa-circle-check"></i> ';
            echo $_SESSION['wishlist_message'];
            echo '</div>';

            unset($_SESSION['wishlist_message']);
        }
        ?>

        <div class="heading">
            <h2>Saved Products</h2>
            <p><?php echo $wishlist_count; ?> Items in your Wishlist</p>
        </div>

        <section class="products">
            <div class="product-grid">

                <?php
                if ($wishlist_count > 0) {
                    while ($row = mysqli_fetch_assoc($wishlist_result)) {
                        ?>

                        <div class="product-card">

                            <img src="<?php echo $row['image']; ?>" alt="<?php echo $row['productName']; ?>">

                            <h3><?php echo $row['productName']; ?></h3>

                            <p class="price">
                                ₹<?php echo $row['price']; ?>
                            </p>

                            <div class="btn-group">

                                <form method="POST" action="">

                                    <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">

                                    <button type="submit" name="add_to_cart" class="cart-btn">
                                        <i class="fa-solid fa-cart-shopping"></i>
                                        Add to Cart
                                    </button>

                                </form>

                                <form method="POST" action="">

                                    <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">

                                    <button type="submit" name="remove_wishlist" class="remove-btn">
                                        <i class="fa-solid fa-trash"></i>
                                        Remove
                                    </button>

                                </form>

                            </div>

                        </div>

                        <?php
                    }
                } else {
                    ?>

                    <div class="no-products">
                        <i class="fa-regular fa-heart"></i>
                        <h3>Your Wishlist is Empty!</h3>
                        <p>Add your favourite products to your wishlist.</p>
                        <a href="men.php">Continue Shopping</a>
                    </div>

                    <?php
                }
                ?>

            </div>
        </section>

    </main>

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
                    <li><a href="orders.php">My Orders</a></li>
                    <li><a href="wishlist.php">Wishlist</a></li>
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