<?php
session_start();

if (!isset($_SESSION['userid']) || $_SESSION['role'] != 'admin') {
    header("location:../login.php");
    exit();
}

include("../conn.php");

// TOTAL PRODUCTS
$productQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM product");
$productData = mysqli_fetch_assoc($productQuery);
$totalProducts = $productData['total'];

// TOTAL ORDERS
$orderQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders");
$orderData = mysqli_fetch_assoc($orderQuery);
$totalOrders = $orderData['total'];

// ACTIVE COUPONS
$couponQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM coupons WHERE is_active = 1 AND expiry_date >= CURDATE()");
$couponData = mysqli_fetch_assoc($couponQuery);
$totalCoupons = $couponData['total'];

// WISHLIST ITEMS
$wishlistQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM wishlist");
$wishlistData = mysqli_fetch_assoc($wishlistQuery);
$totalWishlist = $wishlistData['total'];

// RECENT ORDERS
$recentOrders = mysqli_query($conn, "SELECT * FROM orders ORDER BY order_date DESC LIMIT 4");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TrendWear | Admin Dashboard</title>
    <link rel="stylesheet" href="dashboard.css">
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
                        <a href="dashboard.php" class="active">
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
                        <a href="orders.php">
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

            <section class="dashboard-header">
                <h1>Dashboard</h1>
                <p>Welcome back, Admin </p>
            </section>

            <section class="dashboard-cards">

                <div class="card">
                    <i class="fa-solid fa-box"></i>
                    <h3>Total Products</h3>
                    <h2><?php echo $totalProducts; ?></h2>
                </div>

               <div class="card">
                    <i class="fa-solid fa-cart-shopping"></i>
                    <h3>Total Orders</h3>
                    <h2><?php echo $totalOrders; ?></h2>
                </div>

                <div class="card">
                    <i class="fa-solid fa-ticket"></i>
                    <h3>Active Coupons</h3>
                    <h2><?php echo $totalCoupons; ?></h2>
                </div>

                <div class="card">
                    <i class="fa-solid fa-heart"></i>
                    <h3>Wishlist Items</h3>
                    <h2><?php echo $totalWishlist; ?></h2>
                </div>
            </section>

            <div class="dashboard-lower">

                <section class="recent-orders">
                    <div class="section-header">
                        <h2>Recent Orders</h2>
                        <a href="orders.php" class="view-all">
                            View All
                        </a>
                    </div>

                    <div class="table-container">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Customer</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php while ($order = mysqli_fetch_assoc($recentOrders)) { ?>
                                    <tr>
                                        <td>#TW<?php echo $order['id']; ?></td>
                                        <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                                        <td>₹<?php echo number_format($order['total'], 2); ?></td>
                                        <td>
                                            <span
                                                class="status <?php echo strtolower(str_replace(' ', '-', $order['order_status'])); ?>">
                                                <?php echo htmlspecialchars($order['order_status']); ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </section>

                <section class="quick-actions">
                    <div class="section-header">
                        <h2>Quick Actions</h2>
                    </div>

                    <div class="action-cards">

                        <a href="products.php" class="action-card">
                            <i class="fa-solid fa-box"></i>
                            <h3>Manage Products</h3>
                            <p>
                                Add, edit or remove products
                            </p>
                        </a>

                        <a href="coupons.php" class="action-card">
                            <i class="fa-solid fa-ticket"></i>
                            <h3>Manage Coupons</h3>
                            <p>
                                Create and manage discount coupons
                            </p>
                        </a>

                        <a href="orders.php" class="action-card">
                            <i class="fa-solid fa-truck"></i>
                            <h3>Manage Orders</h3>
                            <p>
                                View and update customer orders
                            </p>
                        </a>
                    </div>
                </section>
            </div>

            <footer class="admin-footer">
                <p>
                    © 2026 TrendWear. All Rights Reserved.
                </p>
            </footer>
        </main>
    </div>
</body>

</html>