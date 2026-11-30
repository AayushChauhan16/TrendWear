<?php
include("conn.php");
session_start();

if (!isset($_SESSION['userid'])) {
    header("Location: login.php");
    exit();
}

$user_id = (int) $_SESSION['userid'];
$order = null;
$orderItems = array();
$message = "";

// CANCEL ORDER
$cancelMessage = "";

if (isset($_POST['cancel_order'])) {
    $order_id = (int) $_POST['order_id'];

    mysqli_begin_transaction($conn);

    // CHECK ORDER
    $sql = "SELECT * FROM orders
            WHERE id = '$order_id'
            AND user_id = '$user_id'
            FOR UPDATE";

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $cancelOrder = mysqli_fetch_assoc($result);

        if (
            $cancelOrder['order_status'] == "Placed" ||
            $cancelOrder['order_status'] == "Processing"
        ) {
            // UPDATE ORDER STATUS
            $sql = "UPDATE orders
                    SET order_status = 'Cancelled'
                    WHERE id = '$order_id'
                    AND user_id = '$user_id'";

            if (mysqli_query($conn, $sql)) {
                // FETCH ORDER ITEMS
                $sql = "SELECT * FROM order_items
                        WHERE order_id = '$order_id'";

                $itemResult = mysqli_query($conn, $sql);

                while ($item = mysqli_fetch_assoc($itemResult)) {
                    $product_id = $item['product_id'];
                    $quantity = $item['quantity'];

                    // RESTORE PRODUCT STOCK
                    $stockSql = "UPDATE product
                                 SET stock = stock + '$quantity'
                                 WHERE id = '$product_id'";

                    mysqli_query($conn, $stockSql);
                }

                mysqli_commit($conn);

                $_SESSION['cancel_message'] = "Your order has been cancelled successfully.";
            } else {
                mysqli_rollback($conn);
                $_SESSION['cancel_message'] = "Unable to cancel your order. Please try again.";
            }
        } else {
            mysqli_rollback($conn);
            $_SESSION['cancel_message'] = "This order cannot be cancelled.";
        }
    } else {
        mysqli_rollback($conn);
        $_SESSION['cancel_message'] = "Order not found.";
    }

    header("Location: orders.php");
    exit();
}

// DISPLAY CANCELLATION MESSAGE
if (isset($_SESSION['cancel_message'])) {
    $cancelMessage = $_SESSION['cancel_message'];
    unset($_SESSION['cancel_message']);
}


// FETCH ALL ORDERS OF LOGGED-IN USER
$allOrders = array();

$orderListSql = "SELECT * FROM orders
                 WHERE user_id = '$user_id'
                 ORDER BY order_date DESC";

$orderListResult = mysqli_query($conn, $orderListSql);

while ($row = mysqli_fetch_assoc($orderListResult)) {
    $allOrders[] = $row;
}

// TRACK ORDER
if (isset($_GET['order_id'])) {
    $order_id = strtoupper(trim($_GET['order_id']));

    // Remove TW prefix if entered
    if (substr($order_id, 0, 2) == "TW") {
        $order_id = substr($order_id, 2);
    }

    $order_id = (int) $order_id;

    if ($order_id > 0) {
        // FETCH ORDER
        $sql = "SELECT * FROM orders
                WHERE id = '$order_id'
                AND user_id = '$user_id'";

        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
            $order = mysqli_fetch_assoc($result);

            // FETCH ORDER ITEMS
            $sql = "SELECT * FROM order_items
                    WHERE order_id = '$order_id'";

            $itemResult = mysqli_query($conn, $sql);

            while ($row = mysqli_fetch_assoc($itemResult)) {
                $orderItems[] = $row;
            }
        } else {
            $message = "Order not found! Please check your Order ID.";
        }
    } else {
        $message = "Please enter a valid Order ID!";
    }
}

// ORDER STATUS TIMELINE
$statuses = array(
    "Placed" => "Order Confirmed",
    "Processing" => "Processing",
    "Shipped" => "Shipped",
    "Out for Delivery" => "Out for Delivery",
    "Delivered" => "Delivered"
);

$statusDescriptions = array(
    "Placed" => "Your order has been confirmed.",
    "Processing" => "Your order is being prepared.",
    "Shipped" => "Your order has been shipped.",
    "Out for Delivery" => "Your order is on the way.",
    "Delivered" => "Your order has been delivered successfully."
);

$statusOrder = array(
    "Placed",
    "Processing",
    "Shipped",
    "Out for Delivery",
    "Delivered"
);

$currentStatus = "";

if ($order != null) {
    $currentStatus = $order['order_status'];
    $currentIndex = array_search($currentStatus, $statusOrder);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TrendWear | Track Order</title>
    <link rel="stylesheet" href="orders.css">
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
            <span>Track Order</span>
        </div>

        <section class="order-banner">
            <div class="banner-content">
                <h1>Track Your Order</h1>
                <p>Enter your order ID to check your order status.</p>
            </div>
        </section>

        <?php
        if ($cancelMessage != "") {
            echo "<p class='cancel-message'>" . htmlspecialchars($cancelMessage) . "</p>";
        }
        ?>

        <section class="my-orders-section">

            <h2>My Orders</h2>
            <p class="my-orders-description">View all your previous orders here.</p>

            <?php
            if (count($allOrders) > 0) {
                foreach ($allOrders as $myOrder) {
                    ?>

                    <div class="my-order-card">

                        <div class="my-order-header">

                            <div>
                                <h3>Order #TW<?php echo $myOrder['id']; ?></h3>

                                <p>
                                    Placed on:
                                    <?php echo date("d M Y, h:i A", strtotime($myOrder['order_date'])); ?>
                                </p>
                            </div>

                            <span class="my-order-status">
                                <?php echo htmlspecialchars($myOrder['order_status']); ?>
                            </span>

                        </div>

                        <div class="my-order-details">

                            <div>
                                <span>Total Amount</span>
                                <strong>₹<?php echo number_format($myOrder['total'], 2); ?></strong>
                            </div>

                            <div>
                                <span>Payment Method</span>
                                <strong><?php echo htmlspecialchars($myOrder['payment_method']); ?></strong>
                            </div>

                            <div>
                                <span>Payment Status</span>
                                <strong><?php echo htmlspecialchars($myOrder['payment_status']); ?></strong>
                            </div>

                        </div>

                        <div class="my-order-buttons">

                            <a href="orders.php?order_id=TW<?php echo $myOrder['id']; ?>#order-result" class="track-order-link">
                                <i class="fa-solid fa-location-dot"></i>
                                Track Order
                            </a>

                            <?php
                            if (
                                $myOrder['order_status'] == "Placed" ||
                                $myOrder['order_status'] == "Processing"
                            ) {
                                ?>

                                <form method="POST" action="orders.php"
                                    onsubmit="return confirm('Are you sure you want to cancel this order?');">

                                    <input type="hidden" name="order_id" value="<?php echo $myOrder['id']; ?>">

                                    <button type="submit" name="cancel_order" class="cancel-order-btn">
                                        <i class="fa-solid fa-xmark"></i>
                                        Cancel Order
                                    </button>

                                </form>

                                <?php
                            }
                            ?>

                        </div>

                    </div>

                    <?php
                }
            } else {
                echo "<p class='no-orders'>You haven't placed any orders yet.</p>";
            }
            ?>

        </section>

        <section class="tracking-section">

            <div class="tracking-box">

                <h2>Track Your Order</h2>
                <p>Enter your Order ID below.</p>

                <form method="GET" action="">
                    <div class="tracking-input">

                        <input type="text" name="order_id" id="orderId" placeholder="Enter Order ID e.g. TW1001"
                            value="<?php echo isset($_GET['order_id']) ? htmlspecialchars($_GET['order_id']) : ''; ?>"
                            required>

                        <button type="submit" id="trackBtn">
                            <i class="fa-solid fa-location-dot"></i>
                            Track Order
                        </button>

                    </div>
                </form>

                <?php
                if ($message != "") {
                    echo "<p id='errorMessage'>$message</p>";
                }
                ?>

            </div>

            <?php
            if ($order != null) {
                ?>

                <div class="order-result" id="order-result">

                    <div class="order-header">

                        <div>
                            <h2>
                                Order #TW<?php echo $order['id']; ?>
                            </h2>

                            <p>
                                Customer:
                                <strong><?php echo htmlspecialchars($order['customer_name']); ?></strong>
                            </p>

                            <p>
                                Delivery Address:
                                <strong><?php echo htmlspecialchars($order['address']); ?></strong>
                            </p>
                        </div>

                        <span class="status-badge">
                            <?php echo htmlspecialchars($currentStatus); ?>
                        </span>

                    </div>

                    <div class="order-products">

                        <h3>Ordered Products</h3>

                        <?php
                        foreach ($orderItems as $item) {
                            ?>

                            <div class="order-product">

                                <span>
                                    <?php echo htmlspecialchars($item['product_name']); ?>
                                    (<?php echo $item['quantity']; ?>)
                                </span>

                                <span>
                                    ₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?>
                                </span>

                            </div>

                            <?php
                        }
                        ?>

                        <hr>

                        <div class="order-product">
                            <strong>Total Amount</strong>
                            <strong>₹<?php echo number_format($order['total'], 2); ?></strong>
                        </div>

                        <div class="order-product">
                            <span>Payment Method</span>
                            <span><?php echo htmlspecialchars($order['payment_method']); ?></span>
                        </div>

                        <div class="order-product">
                            <span>Payment Status</span>
                            <span><?php echo htmlspecialchars($order['payment_status']); ?></span>
                        </div>

                    </div>

                    <?php
                    if ($currentStatus == "Cancelled") {
                        ?>

                        <div class="cancelled-message">
                            <h3><i class="fa-solid fa-circle-xmark"></i> Order Cancelled</h3>
                            <p>This order has been cancelled.</p>
                        </div>

                        <?php
                    } else {
                        ?>

                        <div class="order-timeline">

                            <?php
                            foreach ($statusOrder as $index => $status) {
                                $class = "";

                                if ($currentIndex !== false && $index < $currentIndex) {
                                    $class = "completed";
                                } elseif ($currentIndex !== false && $index == $currentIndex) {
                                    $class = "active";
                                }
                                ?>

                                <div class="timeline-item <?php echo $class; ?>">

                                    <div class="timeline-icon">

                                        <?php
                                        if ($index < $currentIndex) {
                                            echo '<i class="fa-solid fa-check"></i>';
                                        } elseif ($index == 0) {
                                            echo '<i class="fa-solid fa-box"></i>';
                                        } elseif ($index == 1) {
                                            echo '<i class="fa-solid fa-gears"></i>';
                                        } elseif ($index == 2) {
                                            echo '<i class="fa-solid fa-box"></i>';
                                        } elseif ($index == 3) {
                                            echo '<i class="fa-solid fa-truck"></i>';
                                        } else {
                                            echo '<i class="fa-solid fa-house"></i>';
                                        }
                                        ?>

                                    </div>

                                    <div>
                                        <h3><?php echo $statuses[$status]; ?></h3>
                                        <p><?php echo $statusDescriptions[$status]; ?></p>
                                    </div>

                                </div>

                                <?php
                            }
                            ?>

                        </div>

                        <?php
                    }
                    ?>

                </div>

                <?php
            }
            ?>

        </section>

    </main>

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
        <p>&copy; 2026 TrendWear. All Rights Reserved.</p>

    </footer>

</body>

</html>