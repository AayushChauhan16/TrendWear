<?php
include("conn.php");
session_start();

if (!isset($_SESSION['userid'])) {
    header("Location: login.php");
    exit();
}

$user_id = (int) $_SESSION['userid'];
$cartMessage = "";

// INCREASE QUANTITY
if (isset($_POST['increase'])) {
    $cart_id = (int) $_POST['increase'];

    $sql = "SELECT cart_items.quantity, product.stock
            FROM cart_items
            JOIN product ON cart_items.product_id = product.id
            WHERE cart_items.id = '$cart_id'
            AND cart_items.user_id = '$user_id'";

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        if ($row['quantity'] < $row['stock']) {
            $sql = "UPDATE cart_items
                    SET quantity = quantity + 1
                    WHERE id = '$cart_id'
                    AND user_id = '$user_id'";

            mysqli_query($conn, $sql);
        } else {
            $cartMessage = "Available stock limit reached!";
        }
    }
}

// DECREASE QUANTITY
if (isset($_POST['decrease'])) {
    $cart_id = (int) $_POST['decrease'];

    $sql = "UPDATE cart_items
            SET quantity = quantity - 1
            WHERE id = '$cart_id'
            AND user_id = '$user_id'
            AND quantity > 1";

    mysqli_query($conn, $sql);
}

// REMOVE PRODUCT
if (isset($_POST['remove'])) {
    $cart_id = (int) $_POST['remove'];

    $sql = "DELETE FROM cart_items
            WHERE id = '$cart_id'
            AND user_id = '$user_id'";

    mysqli_query($conn, $sql);

    $cartMessage = "Product removed from cart!";
}

// FETCH CART PRODUCTS
$sql = "SELECT cart_items.id AS cart_id,
               cart_items.quantity,
               product.id AS product_id,
               product.productName,
               product.price,
               product.image,
               product.stock,
               product.category
        FROM cart_items
        JOIN product ON cart_items.product_id = product.id
        WHERE cart_items.user_id = '$user_id'";

$result = mysqli_query($conn, $sql);

// CALCULATE SUBTOTAL
$sql = "SELECT SUM(product.price * cart_items.quantity) AS subtotal
        FROM cart_items
        JOIN product ON cart_items.product_id = product.id
        WHERE cart_items.user_id = '$user_id'";

$subtotalResult = mysqli_query($conn, $sql);
$subtotalRow = mysqli_fetch_assoc($subtotalResult);

$subtotal = $subtotalRow['subtotal'] ?? 0;

$discount = 0;
$total = $subtotal;
$couponMessage = "";
$couponCode = "";

// APPLY COUPON
if (isset($_POST['applyCoupon'])) {
    $couponCode = strtoupper(trim($_POST['coupon']));
    $_SESSION['coupon_code'] = $couponCode;
}

// REMOVE COUPON
if (isset($_POST['removeCoupon'])) {
    unset($_SESSION['coupon_code']);
    $couponMessage = "Coupon removed successfully!";
}

// CHECK APPLIED COUPON
if (isset($_SESSION['coupon_code']) && $subtotal > 0) {
    $couponCode = $_SESSION['coupon_code'];
    $couponCode = mysqli_real_escape_string($conn, $couponCode);

    $sql = "SELECT * FROM coupons
        WHERE code = '$couponCode'
        AND is_active = 1
        AND (expiry_date IS NULL OR expiry_date >= CURDATE())";

    $couponResult = mysqli_query($conn, $sql);

    if (!$couponResult) {
        die("Coupon Query Error: " . mysqli_error($conn));
    }

    if (mysqli_num_rows($couponResult) > 0) {
        $coupon = mysqli_fetch_assoc($couponResult);

        if ($subtotal >= $coupon['min_order_amount']) {
            $discount = ($subtotal * $coupon['discount_percent']) / 100;
            $total = $subtotal - $discount;

            $couponMessage = "Coupon applied successfully!";
        } else {
            unset($_SESSION['coupon_code']);
            $couponCode = "";
            $couponMessage = "Minimum order amount for this coupon is ₹" . $coupon['min_order_amount'];
        }
    } else {
        unset($_SESSION['coupon_code']);
        $couponCode = "";
        $couponMessage = "Invalid, expired or inactive coupon!";
    }
} elseif (isset($_SESSION['coupon_code'])) {
    unset($_SESSION['coupon_code']);
    $couponCode = "";
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TrendWear | Shopping Cart</title>
    <link rel="stylesheet" href="cart.css">
    <link rel="stylesheet" href="collection.css">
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
            <span>Shopping Cart</span>
        </div>

        <section class="cart-banner">
            <div class="banner-content">
                <h1>Shopping Cart</h1>
                <p>
                    Review your selected products before proceeding to checkout.
                </p>
            </div>
        </section>
        <?php
        if ($cartMessage != "") {
            echo "<p class='cart-message'>$cartMessage</p>";
        }
        ?>
        <section class="cart-container">

            <div class="cart-items">

                <?php
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        $itemSubtotal = $row['price'] * $row['quantity'];
                        ?>

                        <div class="cart-item">

                            <img src="<?php echo $row['image']; ?>" alt="<?php echo $row['productName']; ?>">

                            <div class="item-details">
                                <h3><?php echo $row['productName']; ?></h3>
                                <p>Category : <?php echo $row['category']; ?></p>
                                <h4>₹<?php echo number_format($row['price']); ?></h4>
                            </div>

                            <div class="quantity">

                                <form method="POST" action="">
                                    <button type="submit" name="decrease" value="<?php echo $row['cart_id']; ?>">-</button>

                                    <input type="text" value="<?php echo $row['quantity']; ?>" readonly>

                                    <button type="submit" name="increase" value="<?php echo $row['cart_id']; ?>">+</button>
                                </form>

                            </div>

                            <div class="subtotal">
                                <h4>₹<?php echo number_format($itemSubtotal); ?></h4>
                            </div>

                            <form method="POST" action="">
                                <button type="submit" name="remove" value="<?php echo $row['cart_id']; ?>" class="remove-btn">

                                    <i class="fa-solid fa-trash"></i>
                                    Remove

                                </button>
                            </form>

                        </div>

                        <?php
                    }
                } else {
                    ?>

                    <div class="empty-cart">
                        <i class="fa-solid fa-cart-shopping"></i>
                        <h3>Your Cart is Empty!</h3>
                        <p>Add some products to your cart before checkout.</p>
                        <a href="men.php">Continue Shopping</a>
                    </div>

                    <?php
                }
                ?>

            </div>

            </div>

            <div class="cart-summary">

                <div class="coupon-box">
                    <h3>Apply Coupon</h3>
                    <p>Have a coupon code? Enter it below.</p>

                    <form class="coupon-input" method="POST" action="">

                        <input type="text" name="coupon" id="couponInput" placeholder="Enter Coupon Code"
                            value="<?php echo htmlspecialchars($couponCode); ?>" required>

                        <button type="submit" name="applyCoupon">
                            Apply
                        </button>

                    </form>

                    <?php
                    if ($couponMessage != "") {
                        echo "<p class='coupon-message'>$couponMessage</p>";
                    }

                    if (isset($_SESSION['coupon_code']) && $discount > 0) {
                        ?>

                        <form method="POST" action="">
                            <button type="submit" name="removeCoupon" class="remove-coupon">
                                Remove Coupon
                            </button>
                        </form>

                        <?php
                    }
                    ?>

                </div>

                <div class="summary-box">

                    <h2>Order Summary</h2>
                    <hr>

                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span>₹<?php echo number_format($subtotal); ?></span>
                    </div>

                    <div class="summary-row">
                        <span>Discount</span>
                        <span>- ₹<?php echo number_format($discount); ?></span>
                    </div>

                    <div class="summary-row">
                        <span>Shipping</span>
                        <span>FREE</span>
                    </div>

                    <hr>

                    <div class="summary-row total">
                        <span>Total</span>
                        <span>₹<?php echo number_format($total); ?></span>
                    </div>

                    <a href="checkout.php" class="checkout-btn">
                        <i class="fa-solid fa-credit-card"></i>
                        Proceed to Checkout
                    </a>

                </div>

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
                    <li><a href="cart.php">My Orders</a></li>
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
        <p>&copy; 2026 TrendWear. All Rights Reserved.</p>
    </footer>

</body>

</html>