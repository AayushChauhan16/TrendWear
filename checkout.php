<?php
include("conn.php");
session_start();

if (!isset($_SESSION['userid'])) {
    header("Location: login.php");
    exit();
}

$user_id = (int) $_SESSION['userid'];
$message = "";

$sql = "SELECT cart_items.quantity,
               product.id AS product_id,
               product.productName,
               product.price,
               product.image,
               product.stock
        FROM cart_items
        JOIN product ON cart_items.product_id = product.id
        WHERE cart_items.user_id = '$user_id'";

$result = mysqli_query($conn, $sql);

$cartItems = array();
$subtotal = 0;

while ($row = mysqli_fetch_assoc($result)) {
    $cartItems[] = $row;
    $subtotal = $subtotal + ($row['price'] * $row['quantity']);
}

// CHECK APPLIED COUPON
$discount = 0;
$coupon_id = "NULL";

if (isset($_SESSION['coupon_code']) && $subtotal > 0) {
    $couponCode = $_SESSION['coupon_code'];

    $sql = "SELECT * FROM coupons
            WHERE code = '$couponCode'
            AND is_active = 1
            AND (expiry_date IS NULL OR expiry_date >= CURDATE())";

    $couponResult = mysqli_query($conn, $sql);

    if (mysqli_num_rows($couponResult) > 0) {
        $coupon = mysqli_fetch_assoc($couponResult);

        if ($subtotal >= $coupon['min_order_amount']) {
            $discount = ($subtotal * $coupon['discount_percent']) / 100;
            $coupon_id = $coupon['id'];
        } else {
            unset($_SESSION['coupon_code']);
        }
    } else {
        unset($_SESSION['coupon_code']);
    }
}

$total = $subtotal - $discount;

// PLACE ORDER
if (isset($_POST['placeOrder'])) {
    $customer_name = $_POST['customer_name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $state = $_POST['state'];
    $pincode = $_POST['pincode'];
    $payment_method = $_POST['payment_method'];
    $upi_id = $_POST['upi_id'] ?? "";
    $card_name = $_POST['card_name'] ?? "";
    $card_number = $_POST['card_number'] ?? "";
    $expiry = $_POST['expiry'] ?? "";
    $cvv = $_POST['cvv'] ?? "";

    $fullAddress = $address . ", " . $city . ", " . $state . " - " . $pincode;

    if (empty($cartItems)) {
        $message = "Your cart is empty!";
    } elseif (strlen($phone) != 10) {
        $message = "Please enter a valid 10-digit mobile number!";
    } elseif (!in_array($payment_method, array("COD", "UPI", "Card"))) {
        $message = "Please select a valid payment method!";
    } elseif ($payment_method == "UPI" && !preg_match("/^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+$/", $upi_id)) {
        $message = "Please enter a valid UPI ID!";
    } elseif ($payment_method == "Card" && (empty($card_name) || !preg_match("/^[0-9]{16}$/", str_replace(" ", "", $card_number)) || !preg_match("/^(0[1-9]|1[0-2])\/[0-9]{2}$/", $expiry) || !preg_match("/^[0-9]{3,4}$/", $cvv))) {
        $message = "Please enter valid card details!";
    } else {
        // CHECK STOCK
        $stockAvailable = true;

        foreach ($cartItems as $item) {
            if ($item['quantity'] > $item['stock']) {
                $stockAvailable = false;
                break;
            }
        }

        if (!$stockAvailable) {
            $message = "Some products have insufficient stock. Please update your cart.";
        } else {
            mysqli_begin_transaction($conn);

            $sql = "INSERT INTO orders
                    (user_id, coupon_id, customer_name, phone, address,
                     subtotal, discount, total, payment_method,
                     payment_status, order_status)
                    VALUES
                    ('$user_id', $coupon_id, '$customer_name', '$phone',
                     '$fullAddress', '$subtotal', '$discount', '$total',
                     '$payment_method', 'Pending', 'Placed')";

            if (mysqli_query($conn, $sql)) {
                $order_id = mysqli_insert_id($conn);
                $orderSuccess = true;

                // INSERT ORDER ITEMS AND UPDATE STOCK
                foreach ($cartItems as $item) {
                    $product_id = $item['product_id'];
                    $product_name = $item['productName'];
                    $price = $item['price'];
                    $quantity = $item['quantity'];

                    // INSERT PRODUCT INTO ORDER ITEMS
                    $sql = "INSERT INTO order_items
                            (order_id, product_id, product_name, price, quantity)
                            VALUES
                            ('$order_id', '$product_id', '$product_name',
                             '$price', '$quantity')";

                    if (!mysqli_query($conn, $sql)) {
                        $orderSuccess = false;
                        break;
                    }

                    // UPDATE PRODUCT STOCK
                    $sql = "UPDATE product
                            SET stock = stock - '$quantity'
                            WHERE id = '$product_id'
                            AND stock >= '$quantity'";

                    if (!mysqli_query($conn, $sql) || mysqli_affected_rows($conn) == 0) {
                        $orderSuccess = false;
                        break;
                    }
                }

                if ($orderSuccess) {
                    // CLEAR CUSTOMER CART
                    $sql = "DELETE FROM cart_items
                            WHERE user_id = '$user_id'";

                    if (mysqli_query($conn, $sql)) {
                        mysqli_commit($conn);

                        unset($_SESSION['coupon_code']);

                        header("Location: orders.php?success=1");
                        exit();
                    } else {
                        mysqli_rollback($conn);
                        $message = "Unable to clear cart. Please try again.";
                    }
                } else {
                    mysqli_rollback($conn);
                    $message = "Unable to place order. Please try again.";
                }
            } else {
                mysqli_rollback($conn);
                $message = "Order Error: " . mysqli_error($conn);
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
    <title>TrendWear | Checkout</title>
    <link rel="stylesheet" href="checkout.css">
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
                <a href="profile.php">
                    <i class="fa-regular fa-user"></i>
                    My Profile
                </a>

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
            <a href="cart.php">Shopping Cart</a>
            <span>></span>
            <span>Checkout</span>
        </div>

        <section class="checkout-banner">
            <div class="banner-content">
                <h1>Checkout</h1>
                <p>Complete your order by providing your delivery and payment details.</p>
            </div>
        </section>

        <?php
        if ($message != "") {
            echo "<p class='checkout-message'>" . ($message) . "</p>";
        }
        ?>

        <form method="POST" action="">

            <section class="checkout-container">

                <div class="checkout-left">

                    <div class="checkout-box">

                        <h2>
                            <i class="fa-solid fa-location-dot"></i>
                            Delivery Address
                        </h2>

                        <div class="form-row">

                            <div class="form-group">
                                <label>Full Name</label>

                                <input type="text" name="customer_name" id="fullName" placeholder="Enter your full name"
                                    required>
                            </div>

                            <div class="form-group">
                                <label>Mobile Number</label>

                                <input type="tel" name="phone" id="mobile" placeholder="Enter mobile number"
                                    maxlength="10" required>
                            </div>

                        </div>

                        <div class="form-group">
                            <label>Address</label>

                            <textarea name="address" id="address" placeholder="House No., Street, Area"
                                required></textarea>
                        </div>

                        <div class="form-row">

                            <div class="form-group">
                                <label>City</label>

                                <input type="text" name="city" id="city" placeholder="Enter city" required>
                            </div>

                            <div class="form-group">
                                <label>State</label>

                                <input type="text" name="state" id="state" placeholder="Enter state" required>
                            </div>

                            <div class="form-group">
                                <label>PIN Code</label>

                                <input type="text" name="pincode" id="pincode" placeholder="PIN Code" maxlength="6"
                                    pattern="[0-9]{6}" required>
                            </div>

                        </div>

                    </div>

                    <div class="checkout-box">

                        <h2>
                            <i class="fa-solid fa-credit-card"></i>
                            Payment Method
                        </h2>

                        <label class="payment-option">

                            <input type="radio" name="payment_method" value="COD" checked>

                            <span>
                                <i class="fa-solid fa-money-bill-wave"></i>
                                Cash on Delivery
                            </span>

                        </label>

                        <label class="payment-option">

                            <input type="radio" name="payment_method" value="UPI">

                            <span>
                                <i class="fa-brands fa-google-pay"></i>
                                UPI
                            </span>

                        </label>
                        <div class="payment-details" id="upi-details" style="display:none;">

                            <label>UPI ID</label>
                            <input type="text" name="upi_id" id="upi_id" placeholder="example@upi">

                        </div>
                        <label class="payment-option">

                            <input type="radio" name="payment_method" value="Card">

                            <span>
                                <i class="fa-solid fa-credit-card"></i>
                                Credit / Debit Card
                            </span>

                        </label>
                        <div class="payment-details" id="card-details" style="display:none;">

                            <div class="form-group">
                                <label>Cardholder Name</label>
                                <input type="text" name="card_name" id="card_name" placeholder="Enter cardholder name">
                            </div>

                            <div class="form-group">
                                <label>Card Number</label>
                                <input type="text" name="card_number" id="card_number"
                                    placeholder="16-digit card number" maxlength="19">
                            </div>

                            <div class="form-row">

                                <div class="form-group">
                                    <label>Expiry Date</label>
                                    <input type="text" name="expiry" id="expiry" placeholder="MM/YY" maxlength="5">
                                </div>

                                <div class="form-group">
                                    <label>CVV</label>
                                    <input type="password" name="cvv" id="cvv" placeholder="CVV" maxlength="4">
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                <div class="checkout-right">

                    <div class="order-box">

                        <h2>Order Summary</h2>

                        <hr>

                        <div class="checkout-items">

                            <?php
                            if (count($cartItems) > 0) {
                                foreach ($cartItems as $item) {
                                    $itemTotal = $item['price'] * $item['quantity'];
                                    ?>

                                    <div class="checkout-item">

                                        <span>
                                            <?php echo htmlspecialchars($item['productName']); ?>
                                            (<?php echo $item['quantity']; ?>)
                                        </span>

                                        <span>
                                            ₹<?php echo number_format($itemTotal, 2); ?>
                                        </span>

                                    </div>

                                    <?php
                                }
                            } else {
                                echo "<p>Your cart is empty!</p>";
                            }
                            ?>

                        </div>

                        <hr>

                        <div class="summary-row">
                            <span>Subtotal</span>

                            <span>
                                ₹<?php echo number_format($subtotal, 2); ?>
                            </span>
                        </div>

                        <div class="summary-row">
                            <span>Discount</span>

                            <span>
                                - ₹<?php echo number_format($discount, 2); ?>
                            </span>
                        </div>

                        <div class="summary-row">
                            <span>Shipping</span>
                            <span>FREE</span>
                        </div>

                        <hr>

                        <div class="summary-row total">
                            <span>Total</span>

                            <span>
                                ₹<?php echo number_format($total, 2); ?>
                            </span>
                        </div>

                        <button type="submit" class="place-order-btn" name="placeOrder" <?php if (count($cartItems) == 0)
                            echo "disabled"; ?>>

                            <i class="fa-solid fa-check"></i>
                            Place Order

                        </button>

                    </div>

                </div>

            </section>

        </form>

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

        <p>&copy; 2026 TrendWear. All Rights Reserved.</p>

    </footer>
    <script>

        let paymentOptions = document.querySelectorAll('input[name="payment_method"]');

        function showPaymentDetails() {
            let selected = document.querySelector('input[name="payment_method"]:checked').value;

            document.getElementById("upi-details").style.display = "none";
            document.getElementById("card-details").style.display = "none";

            document.getElementById("upi_id").required = false;

            document.getElementById("card_name").required = false;
            document.getElementById("card_number").required = false;
            document.getElementById("expiry").required = false;
            document.getElementById("cvv").required = false;

            if (selected == "UPI") {
                document.getElementById("upi-details").style.display = "block";
                document.getElementById("upi_id").required = true;
            }
            else if (selected == "Card") {
                document.getElementById("card-details").style.display = "block";

                document.getElementById("card_name").required = true;
                document.getElementById("card_number").required = true;
                document.getElementById("expiry").required = true;
                document.getElementById("cvv").required = true;
            }
        }

        paymentOptions.forEach(function (option) {
            option.addEventListener("change", showPaymentDetails);
        });

    </script>
</body>

</html>