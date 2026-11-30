<?php
include("../conn.php");

// SEARCH USERS
$search = "";

if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
}

// SUMMARY CARDS
$totalQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role='user'");
$totalData = mysqli_fetch_assoc($totalQuery);
$totalUsers = $totalData['total'];

$adminQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role='admin'");
$adminData = mysqli_fetch_assoc($adminQuery);
$totalAdmins = $adminData['total'];

$orderQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders");
$orderData = mysqli_fetch_assoc($orderQuery);
$totalOrders = $orderData['total'];

$wishlistQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM wishlist");
$wishlistData = mysqli_fetch_assoc($wishlistQuery);
$totalWishlist = $wishlistData['total'];

// FETCH USERS
$sql = "SELECT * FROM users WHERE role='user'";

if ($search != "") {
    $sql .= " AND (name LIKE '%$search%' OR email LIKE '%$search%')";
}

$sql .= " ORDER BY id DESC";

$userQuery = mysqli_query($conn, $sql);

// SELECT USER DETAILS
$selectedUser = null;

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    $detailQuery = mysqli_query($conn, "SELECT * FROM users WHERE id='$id' AND role='user'");
    $selectedUser = mysqli_fetch_assoc($detailQuery);
} else {
    $firstUserQuery = mysqli_query($conn, "SELECT * FROM users WHERE role='user' ORDER BY id DESC LIMIT 1");
    $selectedUser = mysqli_fetch_assoc($firstUserQuery);
}

// USER ACTIVITY
$totalUserOrders = 0;
$totalUserWishlist = 0;
$totalSpent = 0;

if ($selectedUser) {
    $userId = $selectedUser['id'];

    $userOrderQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders WHERE user_id='$userId'");
    $userOrderData = mysqli_fetch_assoc($userOrderQuery);
    $totalUserOrders = $userOrderData['total'];

    $userWishlistQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM wishlist WHERE user_id='$userId'");
    $userWishlistData = mysqli_fetch_assoc($userWishlistQuery);
    $totalUserWishlist = $userWishlistData['total'];

    $spentQuery = mysqli_query($conn, "SELECT SUM(total) AS spent FROM orders WHERE user_id='$userId' AND order_status!='cancelled'");
    $spentData = mysqli_fetch_assoc($spentQuery);
    $totalSpent = $spentData['spent'] ?? 0;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TrendWear | Users</title>
    <link rel="stylesheet" href="users.css">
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
                        <a href="users.php" class="active">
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

            <section class="page-header">
                <div>
                    <h1>Users</h1>
                    <p>
                        Manage and view registered TrendWear customers
                    </p>
                </div>
            </section>

            <section class="user-summary">

                <div class="summary-card">
                    <i class="fa-solid fa-users"></i>
                    <div>
                        <p>Total Customers</p>
                        <h2><?php echo $totalUsers; ?></h2>
                    </div>
                </div>

                <div class="summary-card">
                    <i class="fa-solid fa-user-shield"></i>
                    <div>
                        <p>Admin Accounts</p>
                        <h2><?php echo $totalAdmins; ?></h2>
                    </div>
                </div>

                <div class="summary-card">
                    <i class="fa-solid fa-cart-shopping"></i>
                    <div>
                        <p>Total Orders</p>
                        <h2><?php echo $totalOrders; ?></h2>
                    </div>
                </div>

                <div class="summary-card">
                    <i class="fa-solid fa-heart"></i>
                    <div>
                        <p>Total Wishlist Items</p>
                        <h2><?php echo $totalWishlist; ?></h2>
                    </div>
                </div>

            </section>

            <section class="users-section">

                <div class="section-header">
                    <div>
                        <h2>User List</h2>
                        <p>
                            View registered customers and their account information
                        </p>
                    </div>

                    <form action="users.php" method="GET" class="user-search">
                        <i class="fa-solid fa-search"></i>
                        <input type="text" name="search" placeholder="Search user..."
                            value="<?php echo htmlspecialchars($search); ?>">
                    </form>
                </div>

                <div class="table-container">
                    <table class="user-table">

                        <thead>
                            <tr>
                                <th>User ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Role</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php
                            if (mysqli_num_rows($userQuery) > 0) {
                                while ($user = mysqli_fetch_assoc($userQuery)) {
                                    ?>

                                    <tr>
                                        <td>
                                            <strong>#U<?php echo $user['id']; ?></strong>
                                        </td>

                                        <td><?php echo htmlspecialchars($user['name']); ?></td>

                                        <td><?php echo htmlspecialchars($user['email']); ?></td>

                                        <td><?php echo htmlspecialchars($user['phone']); ?></td>

                                        <td>
                                            <span class="status active-status">
                                                <?php echo htmlspecialchars($user['role']); ?>
                                            </span>
                                        </td>

                                        <td>
                                            <a href="users.php?id=<?php echo $user['id']; ?><?php if ($search != "") {
                                                   echo '&search=' . urlencode($search);
                                               } ?>#user-details"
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
                                    <td colspan="6" style="text-align:center;">
                                        No users found.
                                    </td>
                                </tr>

                                <?php
                            }
                            ?>

                        </tbody>

                    </table>
                </div>

            </section>

            <section class="user-details-section" id="user-details">

                <div class="section-header">
                    <div>
                        <h2>User Details</h2>
                        <p>
                            View customer account information
                        </p>
                    </div>
                </div>

                <?php if ($selectedUser) { ?>

                    <div class="user-info">

                        <div class="info-box">
                            <span>User ID</span>
                            <strong>#U<?php echo $selectedUser['id']; ?></strong>
                        </div>

                        <div class="info-box">
                            <span>Name</span>
                            <strong><?php echo htmlspecialchars($selectedUser['name']); ?></strong>
                        </div>

                        <div class="info-box">
                            <span>Email</span>
                            <strong><?php echo htmlspecialchars($selectedUser['email']); ?></strong>
                        </div>

                        <div class="info-box">
                            <span>Phone</span>
                            <strong><?php echo htmlspecialchars($selectedUser['phone']); ?></strong>
                        </div>

                        <div class="info-box">
                            <span>Account Role</span>
                            <strong><?php echo htmlspecialchars($selectedUser['role']); ?></strong>
                        </div>

                    </div>

                    <div class="user-activity">

                        <h3>Account Activity</h3>

                        <div class="activity-grid">

                            <div class="activity-card">
                                <i class="fa-solid fa-cart-shopping"></i>
                                <div>
                                    <span>Total Orders</span>
                                    <strong><?php echo $totalUserOrders; ?></strong>
                                </div>
                            </div>

                            <div class="activity-card">
                                <i class="fa-solid fa-heart"></i>
                                <div>
                                    <span>Wishlist Items</span>
                                    <strong><?php echo $totalUserWishlist; ?></strong>
                                </div>
                            </div>

                            <div class="activity-card">
                                <i class="fa-solid fa-indian-rupee-sign"></i>
                                <div>
                                    <span>Total Spent</span>
                                    <strong>₹<?php echo number_format($totalSpent, 2); ?></strong>
                                </div>
                            </div>

                        </div>

                    </div>

                <?php } else { ?>

                    <p>No customer details available.</p>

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