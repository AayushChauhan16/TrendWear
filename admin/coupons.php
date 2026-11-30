<?php
include("../conn.php");

if (isset($_POST['save_coupon'])) {
    $code = mysqli_real_escape_string($conn, strtoupper(trim($_POST['code'])));
    $discount = $_POST['discount_percent'];
    $minimum = $_POST['min_order_amount'];
    $expiry = $_POST['expiry_date'];
    $status = $_POST['is_active'];

    if ($_POST['coupon_id'] != "") {
        $id = $_POST['coupon_id'];

        $sql = "UPDATE coupons SET
                code='$code',
                discount_percent='$discount',
                min_order_amount='$minimum',
                expiry_date='$expiry',
                is_active='$status'
                WHERE id='$id'";
    } else {
        $sql = "INSERT INTO coupons
                (code, discount_percent, min_order_amount, expiry_date, is_active)
                VALUES
                ('$code', '$discount', '$minimum', '$expiry', '$status')";
    }

    if (mysqli_query($conn, $sql)) {
        header("Location: coupons.php");
        exit();
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

if (isset($_POST['delete_coupon'])) {
    $id = $_POST['coupon_id'];

    $sql = "DELETE FROM coupons WHERE id='$id'";

    if (mysqli_query($conn, $sql)) {
        header("Location: coupons.php");
        exit();
    } else {
        $error = "Error deleting coupon: " . mysqli_error($conn);
    }
}

$edit_id = "";
$code = "";
$discount = "";
$minimum = "";
$expiry = "";
$status = 1;

if (isset($_GET['edit'])) {
    $edit_id = $_GET['edit'];

    $sql = "SELECT * FROM coupons WHERE id='$edit_id'";
    $edit_result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($edit_result) > 0) {
        $coupon = mysqli_fetch_assoc($edit_result);

        $code = $coupon['code'];
        $discount = $coupon['discount_percent'];
        $minimum = $coupon['min_order_amount'];
        $expiry = $coupon['expiry_date'];
        $status = $coupon['is_active'];
    }
}

$result = mysqli_query($conn, "SELECT * FROM coupons ORDER BY id DESC");

$total_result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM coupons");
$total_coupons = mysqli_fetch_assoc($total_result)['total'];

$active_result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM coupons WHERE is_active=1 AND (expiry_date IS NULL OR expiry_date >= CURDATE())");
$active_coupons = mysqli_fetch_assoc($active_result)['total'];

$inactive_coupons = $total_coupons - $active_coupons;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TrendWear | Coupons</title>
    <link rel="stylesheet" href="coupons.css">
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
                        <a href="coupons.php" class="active">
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

            <section class="page-header">
                <div>
                    <h1>Coupons</h1>
                    <p>Create and manage discount coupons</p>
                </div>

                <a href="#add-coupon" class="add-coupon-btn">
                    <i class="fa-solid fa-plus"></i>
                    Add Coupon
                </a>
            </section>

            <?php
            if (isset($error)) {
                echo "<p>" . htmlspecialchars($error) . "</p>";
            }
            ?>

            <section class="coupon-summary">

                <div class="summary-card">
                    <i class="fa-solid fa-ticket"></i>
                    <div>
                        <p>Total Coupons</p>
                        <h2><?php echo $total_coupons; ?></h2>
                    </div>
                </div>

                <div class="summary-card">
                    <i class="fa-solid fa-circle-check"></i>
                    <div>
                        <p>Active Coupons</p>
                        <h2><?php echo $active_coupons; ?></h2>
                    </div>
                </div>

                <div class="summary-card">
                    <i class="fa-solid fa-circle-xmark"></i>
                    <div>
                        <p>Inactive Coupons</p>
                        <h2><?php echo $inactive_coupons; ?></h2>
                    </div>
                </div>

            </section>

            <section class="coupon-section">

                <div class="section-header">
                    <h2>Coupon List</h2>
                </div>

                <div class="table-container">

                    <table class="coupon-table">

                        <thead>
                            <tr>
                                <th>Coupon Code</th>
                                <th>Discount</th>
                                <th>Minimum Order</th>
                                <th>Expiry Date</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php
                            while ($row = mysqli_fetch_assoc($result)) {
                                if ($row['expiry_date'] != NULL && $row['expiry_date'] < date("Y-m-d")) {
                                    $display_status = "Expired";
                                    $status_class = "expired-status";
                                } elseif ($row['is_active'] == 1) {
                                    $display_status = "Active";
                                    $status_class = "active-status";
                                } else {
                                    $display_status = "Inactive";
                                    $status_class = "expired-status";
                                }
                                ?>

                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($row['code']); ?></strong>
                                    </td>

                                    <td>
                                        <?php echo $row['discount_percent']; ?>%
                                    </td>

                                    <td>
                                        ₹<?php echo number_format($row['min_order_amount']); ?>
                                    </td>

                                    <td>
                                        <?php
                                        if ($row['expiry_date'] != NULL) {
                                            echo date("d/m/Y", strtotime($row['expiry_date']));
                                        } else {
                                            echo "-";
                                        }
                                        ?>
                                    </td>

                                    <td>
                                        <span class="status <?php echo $status_class; ?>">
                                            <?php echo $display_status; ?>
                                        </span>
                                    </td>

                                    <td>
                                        <a href="coupons.php?edit=<?php echo $row['id']; ?>#add-coupon" class="edit-btn">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>

                                        <form method="POST" action="coupons.php" style="display:inline;"
                                            onsubmit="return confirm('Are you sure you want to delete this coupon?');">

                                            <input type="hidden" name="coupon_id" value="<?php echo $row['id']; ?>">

                                            <button type="submit" name="delete_coupon" class="delete-btn">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>

                                        </form>
                                    </td>
                                </tr>

                                <?php
                            }
                            ?>

                        </tbody>

                    </table>

                </div>

            </section>

            <section class="add-coupon-section" id="add-coupon">

                <div class="section-header">
                    <div>
                        <h2><?php echo ($edit_id != "") ? "Edit Coupon" : "Add New Coupon"; ?></h2>
                        <p>Create a new discount coupon for customers</p>
                    </div>
                </div>

                <form class="coupon-form" method="POST" action="coupons.php#add-coupon">

                    <input type="hidden" name="coupon_id" value="<?php echo $edit_id; ?>">

                    <div class="form-group">
                        <label for="coupon-code">Coupon Code</label>
                        <input type="text" id="coupon-code" name="code" placeholder="Example: SAVE20"
                            value="<?php echo htmlspecialchars($code); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="discount">Discount (%)</label>
                        <input type="number" id="discount" name="discount_percent"
                            placeholder="Enter discount percentage" min="1" max="100" step="0.01"
                            value="<?php echo htmlspecialchars((string) $discount); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="minimum-order">Minimum Order Amount</label>
                        <input type="number" id="minimum-order" name="min_order_amount" placeholder="Example: 500"
                            min="0" step="0.01" value="<?php echo htmlspecialchars((string) $minimum); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="expiry-date">Expiry Date</label>
                        <input type="date" id="expiry-date" name="expiry_date"
                            value="<?php echo htmlspecialchars((string) $expiry); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="coupon-status">Status</label>

                        <select id="coupon-status" name="is_active">
                            <option value="1" <?php if ($status == 1)
                                echo "selected"; ?>>
                                Active
                            </option>

                            <option value="0" <?php if ($status == 0)
                                echo "selected"; ?>>
                                Inactive
                            </option>
                        </select>
                    </div>

                    <div class="form-buttons">

                        <a href="coupons.php#add-coupon" class="cancel-btn">
                            Cancel
                        </a>

                        <button type="submit" name="save_coupon" class="save-btn">
                            <i class="fa-solid fa-plus"></i>
                            <?php echo ($edit_id != "") ? "Update Coupon" : "Create Coupon"; ?>
                        </button>

                    </div>

                </form>

            </section>

            <footer class="admin-footer">
                <p>© 2026 TrendWear. All Rights Reserved.</p>
            </footer>

        </main>

    </div>

</body>

</html>