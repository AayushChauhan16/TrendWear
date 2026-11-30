<?php
include("../conn.php");
session_start();

if (!isset($_SESSION['userid']) || $_SESSION['role'] != "admin") {
    header("Location: ../login.php");
    exit();
}

// Update Order Status
if (isset($_POST['update_status'])) {
    $order_id = (int) $_POST['order_id'];
    $new_status = $_POST['order_status'];

    $allowed_statuses = array("Processing", "Shipped", "Out for Delivery", "Delivered");

    if (in_array($new_status, $allowed_statuses)) {
        $check_order = mysqli_query($conn, "SELECT * FROM orders WHERE id = '$order_id'");
        $order = mysqli_fetch_assoc($check_order);

        if ($order && $order['order_status'] != "Cancelled") {
            mysqli_query($conn, "UPDATE orders SET order_status = '$new_status' WHERE id = '$order_id'");
        }
    }

    header("Location: orders.php?order_id=" . $order_id . "#order-details");
    exit();
}

// Order Summary
$total_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders"))['total'];

$processing_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders WHERE order_status = 'Processing'"))['total'];

$shipped_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders WHERE order_status = 'Shipped'"))['total'];

$delivered_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders WHERE order_status = 'Delivered'"))['total'];

$cancelled_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders WHERE order_status = 'Cancelled'"))['total'];

// Search Orders
$search = "";

if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $search = str_ireplace("TW", "", $search);
}

$order_query = "SELECT * FROM orders";

if ($search != "") {
    $order_query .= " WHERE customer_name LIKE '%$search%' OR id LIKE '%$search%'";
}

$order_query .= " ORDER BY order_date DESC";

$all_orders = mysqli_query($conn, $order_query);

// Selected Order Details
$selected_order_id = 0;
$selected_order = null;
$order_items = null;

if (isset($_GET['order_id'])) {
    $selected_order_id = (int) $_GET['order_id'];

    $selected_result = mysqli_query($conn, "SELECT * FROM orders WHERE id = '$selected_order_id'");
    $selected_order = mysqli_fetch_assoc($selected_result);

    if ($selected_order) {
        $order_items = mysqli_query($conn, "SELECT * FROM order_items WHERE order_id = '$selected_order_id'");
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TrendWear | Orders</title>
    <link rel="stylesheet" href="orders.css">
    <link rel="icon" type="image/png" href="../images/favicon.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
</head>

<body>

    <div class="admin-container">

        <aside class="sidebar">
            <div class="logo">
                <h2>Trend<span>Wear</span></h2>
                <p>Admin Panel</p>
            </div>

            <nav>
                <ul>
                    <li>
                        <a href="dashboard.php">
                            <i class="fa-solid fa-chart-line"></i>
                            Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="products.php">
                            <i class="fa-solid fa-box"></i>
                            Products
                        </a>
                    </li>
                    <li>
                        <a href="coupons.php">
                            <i class="fa-solid fa-ticket"></i>
                            Coupons
                        </a>
                    </li>
                    <li>
                        <a href="users.php">
                            <i class="fa-solid fa-user"></i>
                            Users
                        </a>
                    </li>
                    <li>
                        <a href="orders.php" class="active">
                            <i class="fa-solid fa-truck"></i>
                            Orders
                        </a>
                    </li>
                    <li>
                        <a href="../index.php">
                            <i class="fa-solid fa-globe"></i>
                            View Website
                        </a>
                    </li>
                    <li>
                        <a href="../logout.php">
                            <i class="fa-solid fa-right-from-bracket"></i>
                            Logout
                        </a>
                    </li>
                </ul>
            </nav>
        </aside>

        <main class="content">

            <section class="page-header">
                <div>
                    <h1>Orders</h1>
                    <p>
                        Manage and track customer orders
                    </p>
                </div>
            </section>

            <section class="order-summary">
                <div class="summary-card">
                    <i class="fa-solid fa-cart-shopping"></i>
                    <div>
                        <p>Total Orders</p>
                        <h2><?php echo $total_orders; ?></h2>
                    </div>
                </div>

                <div class="summary-card">
                    <i class="fa-solid fa-box"></i>
                    <div>
                        <p>Processing</p>
                        <h2><?php echo $processing_orders; ?></h2>
                    </div>
                </div>

                <div class="summary-card">
                    <i class="fa-solid fa-truck-fast"></i>
                    <div>
                        <p>Shipped</p>
                        <h2><?php echo $shipped_orders; ?></h2>
                    </div>
                </div>

                <div class="summary-card">
                    <i class="fa-solid fa-circle-check"></i>
                    <div>
                        <p>Delivered</p>
                        <h2><?php echo $delivered_orders; ?></h2>
                    </div>
                </div>

                <div class="summary-card">
                    <i class="fa-solid fa-circle-xmark"></i>
                    <div>
                        <p>Cancelled</p>
                        <h2><?php echo $cancelled_orders; ?></h2>
                    </div>
                </div>
            </section>

            <section class="orders-section">
                <div class="section-header">
                    <div>
                        <h2>Order List</h2>
                        <p>
                            View current customer orders and their status
                        </p>
                    </div>

                    <form method="GET" action="orders.php" class="order-search">
                        <i class="fa-solid fa-search"></i>
                        <input type="text" name="search" placeholder="Search order ID or customer..."
                            value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
                    </form>

                </div>

                <div class="table-container">
                    <table class="order-table">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Date</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php
                            if (mysqli_num_rows($all_orders) > 0) {
                                while ($row = mysqli_fetch_assoc($all_orders)) {
                                    $status_class = strtolower(str_replace(" ", "-", $row['order_status']));
                                    ?>
                                    <tr>
                                        <td><strong>#TW<?php echo $row['id']; ?></strong></td>
                                        <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
                                        <td><?php echo date("d/m/Y", strtotime($row['order_date'])); ?></td>
                                        <td>₹<?php echo number_format($row['total'], 2); ?></td>
                                        <td>
                                            <span class="status <?php echo $status_class; ?>-status">
                                                <?php echo htmlspecialchars($row['order_status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="orders.php?order_id=<?php echo $row['id']; ?>#order-details"
                                                class="view-btn">
                                                <i class="fa-solid fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                ?>
                                <tr>
                                    <td colspan="6" style="text-align:center;">No orders found.</td>
                                </tr>
                                <?php
                            }
                            ?>
                        </tbody>

                    </table>
                </div>
            </section>

            <section class="order-details-section" id="order-details">

                <div class="section-header">
                    <div>
                        <h2>Order Details</h2>
                        <p>View order information and update delivery status</p>
                    </div>
                </div>

                <?php if ($selected_order) { ?>

                    <div class="order-info">

                        <div class="info-box">
                            <span>Order ID</span>
                            <strong>#TW<?php echo $selected_order['id']; ?></strong>
                        </div>

                        <div class="info-box">
                            <span>Customer</span>
                            <strong><?php echo htmlspecialchars($selected_order['customer_name']); ?></strong>
                        </div>

                        <div class="info-box">
                            <span>Phone</span>
                            <strong><?php echo htmlspecialchars($selected_order['phone']); ?></strong>
                        </div>

                        <div class="info-box">
                            <span>Order Date</span>
                            <strong><?php echo date("d/m/Y", strtotime($selected_order['order_date'])); ?></strong>
                        </div>

                        <div class="info-box">
                            <span>Subtotal</span>
                            <strong>₹<?php echo number_format($selected_order['subtotal'], 2); ?></strong>
                        </div>

                        <div class="info-box">
                            <span>Discount</span>
                            <strong>₹<?php echo number_format($selected_order['discount'], 2); ?></strong>
                        </div>

                        <div class="info-box">
                            <span>Final Amount</span>
                            <strong>₹<?php echo number_format($selected_order['total'], 2); ?></strong>
                        </div>

                        <div class="info-box">
                            <span>Payment Method</span>
                            <strong><?php echo htmlspecialchars($selected_order['payment_method']); ?></strong>
                        </div>

                        <div class="info-box">
                            <span>Payment Status</span>
                            <strong><?php echo htmlspecialchars($selected_order['payment_status']); ?></strong>
                        </div>

                        <div class="info-box">
                            <span>Order Status</span>
                            <strong><?php echo htmlspecialchars($selected_order['order_status']); ?></strong>
                        </div>

                        <div class="info-box">
                            <span>Delivery Address</span>
                            <strong><?php echo htmlspecialchars($selected_order['address']); ?></strong>
                        </div>

                    </div>

                    <div class="order-items">
                        <h3>Order Items</h3>

                        <?php
                        if (mysqli_num_rows($order_items) > 0) {
                            while ($item = mysqli_fetch_assoc($order_items)) {
                                ?>

                                <div class="order-item">

                                    <div class="item-image">
                                        <i class="fa-solid fa-shirt"></i>
                                    </div>

                                    <div class="item-details">
                                        <h4><?php echo htmlspecialchars($item['product_name']); ?></h4>
                                        <p>
                                            Quantity: <?php echo $item['quantity']; ?>
                                            &nbsp; | &nbsp;
                                            Price: ₹<?php echo number_format($item['price'], 2); ?>
                                        </p>
                                    </div>

                                    <strong>
                                        ₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?>
                                    </strong>

                                </div>

                                <?php
                            }
                        }
                        ?>

                    </div>

                    <div class="tracking-section">

                        <h3>Update Order Status</h3>

                        <?php if ($selected_order['order_status'] == "Cancelled") { ?>

                            <p class="cancelled-message">
                                This order has been cancelled by the customer.
                            </p>

                        <?php } else { ?>

                            <form method="POST" action="orders.php">

                                <input type="hidden" name="order_id" value="<?php echo $selected_order['id']; ?>">

                                <div class="status-update">

                                    <select name="order_status" required>
                                        <option value="Processing" <?php if ($selected_order['order_status'] == "Processing")
                                            echo "selected"; ?>>
                                            Processing
                                        </option>

                                        <option value="Shipped" <?php if ($selected_order['order_status'] == "Shipped")
                                            echo "selected"; ?>>
                                            Shipped
                                        </option>

                                        <option value="Out for Delivery" <?php if ($selected_order['order_status'] == "Out for Delivery")
                                            echo "selected"; ?>>
                                            Out for Delivery
                                        </option>

                                        <option value="Delivered" <?php if ($selected_order['order_status'] == "Delivered")
                                            echo "selected"; ?>>
                                            Delivered
                                        </option>
                                    </select>

                                    <button type="submit" name="update_status" class="update-status-btn">
                                        <i class="fa-solid fa-rotate"></i>
                                        Update Status
                                    </button>

                                </div>

                            </form>

                        <?php } ?>

                    </div>

                <?php } else { ?>

                    <p class="no-order-message">
                        Select an order from the Order List to view its details.
                    </p>

                <?php } ?>

            </section>

            <footer class="admin-footer">
                <p>
                    © 2026 TrendWear. All Rights Reserved.
                </p>
            </footer>
        </main>
    </div>
</body>

</html>