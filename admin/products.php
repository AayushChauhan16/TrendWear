<?php
include("../conn.php");

if (isset($_POST['upload'])) {
    $name = mysqli_real_escape_string($conn, $_POST['product-name']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $sub_category = mysqli_real_escape_string($conn, $_POST['sub_category']);
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $file_name = basename($_FILES['product-image']['name']);
    $file_temp = $_FILES['product-image']['tmp_name'];
    $folder = "../images/";

    if ($file_name != "") {
        if (move_uploaded_file($file_temp, $folder . $file_name)) {
            $image = "images/" . $file_name;

            $sql = "INSERT INTO product (productName, category, sub_category, price, stock, image)
        VALUES ('$name', '$category', '$sub_category', '$price', '$stock', '$image')";

            if (mysqli_query($conn, $sql)) {
                header("Location: products.php?added=1");
                exit();
            } else {
                echo "Error: " . mysqli_error($conn);
            }
        } else {
            echo "<script>alert('Image upload failed!');</script>";
        }
    } else {
        echo "<script>alert('Please select a product image!');</script>";
    }
}

if (isset($_POST['delete_product'])) {
    $id = (int) $_POST['product_id'];

    $sql = "DELETE FROM product WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        header("Location: products.php?deleted=1");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

if (isset($_GET['search']) && trim($_GET['search']) != "") {
    $search = mysqli_real_escape_string($conn, trim($_GET['search']));

    $result = mysqli_query($conn, "SELECT * FROM product
                    WHERE productName LIKE '%$search%'
                    OR category LIKE '%$search%'
                    OR price LIKE '%$search%'
                    OR stock LIKE '%$search%'
                    OR id LIKE '%$search%'
                    ORDER BY id");
} else {
    $result = mysqli_query($conn, "SELECT * FROM product ORDER BY id");
}

$total_result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM product");
$total_products = mysqli_fetch_assoc($total_result)['total'];

$men_result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM product WHERE category='men'");
$men_products = mysqli_fetch_assoc($men_result)['total'];

$women_result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM product WHERE category='women'");
$women_products = mysqli_fetch_assoc($women_result)['total'];

$kids_result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM product WHERE category='kids'");
$kids_products = mysqli_fetch_assoc($kids_result)['total'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TrendWear | Products</title>
    <link rel="stylesheet" href="products.css">
    <link rel="icon" type="image/png" href="../images/favicon.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

    <style>
        .product-search form {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #ffffff;
            border: 1px solid #dcdfe5;
            border-radius: 8px;
            padding: 5px 8px 5px 12px;
            width: 420px;
            max-width: 100%;
            box-sizing: border-box;
        }

        .product-search form>i {
            color: #777777;
            font-size: 15px;
        }

        .product-search input {
            flex: 1;
            min-width: 0;
            width: 100%;
            border: none;
            outline: none;
            background: transparent;
            padding: 10px 4px;
            font-size: 14px;
            color: #333333;
        }

        .product-search button {
            background: #0d47a1;
            color: #ffffff;
            border: none;
            border-radius: 6px;
            padding: 10px 15px;
            font-size: 14px;
            cursor: pointer;
        }

        .product-search button:hover {
            background: #083579;
        }

        .product-search .clear-search {
            color: #555555;
            text-decoration: none;
            font-size: 13px;
            padding: 5px;
        }

        .product-search .clear-search:hover {
            color: #0d47a1;
        }

        .no-products {
            text-align: center;
            padding: 25px;
            color: #666666;
        }

        @media (max-width: 600px) {
            .product-search form {
                width: 100%;
            }

            .section-header {
                flex-wrap: wrap;
                gap: 15px;
            }
        }
    </style>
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
                        <a href="products.php" class="active">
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

            <section class="page-header">
                <div>
                    <h1>Products</h1>
                    <p>Manage products available on TrendWear</p>
                </div>

                <a href="#add-product" class="add-product-btn">
                    <i class="fa-solid fa-plus"></i>
                    Add Product
                </a>
            </section>

            <?php
            if (isset($_GET['added'])) {
                echo "<p>Product added successfully!</p>";
            }

            if (isset($_GET['deleted'])) {
                echo "<p>Product deleted successfully!</p>";
            }

            if (isset($_GET['updated'])) {
                echo "<p>Product updated successfully!</p>";
            }
            ?>

            <section class="product-summary">

                <div class="summary-card">
                    <i class="fa-solid fa-box"></i>
                    <div>
                        <p>Total Products</p>
                        <h2><?php echo $total_products; ?></h2>
                    </div>
                </div>

                <div class="summary-card">
                    <i class="fa-solid fa-shirt"></i>
                    <div>
                        <p>Men</p>
                        <h2><?php echo $men_products; ?></h2>
                    </div>
                </div>

                <div class="summary-card">
                    <i class="fa-solid fa-person-dress"></i>
                    <div>
                        <p>Women</p>
                        <h2><?php echo $women_products; ?></h2>
                    </div>
                </div>

                <div class="summary-card">
                    <i class="fa-solid fa-child"></i>
                    <div>
                        <p>Kids</p>
                        <h2><?php echo $kids_products; ?></h2>
                    </div>
                </div>

            </section>

            <section class="products-section">

                <div class="section-header">
                    <h2>Product List</h2>

                    <div class="product-search">
                        <form method="GET" action="products.php">

                            <i class="fa-solid fa-magnifying-glass"></i>

                            <input type="text" name="search" placeholder="Search products..."
                                value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">

                            <button type="submit">Search</button>

                            <?php
                            if (isset($_GET['search']) && trim($_GET['search']) != "") {
                                ?>
                                <a href="products.php" class="clear-search">Clear</a>
                                <?php
                            }
                            ?>

                        </form>
                    </div>
                </div>

                <div class="table-container">

                    <table class="product-table">

                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Product</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php
                            if ($result && mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) {
                                    ?>

                                    <tr>
                                        <td>#P<?php echo str_pad($row['id'], 3, "0", STR_PAD_LEFT); ?></td>

                                        <td><?php echo htmlspecialchars($row['productName']); ?></td>

                                        <td><?php echo ucfirst(htmlspecialchars($row['category'])); ?></td>

                                        <td>₹<?php echo number_format($row['price']); ?></td>

                                        <td><?php echo htmlspecialchars($row['stock']); ?></td>

                                        <td>
                                            <a href="edit-product.php?id=<?php echo $row['id']; ?>" class="edit-btn">
                                                <i class="fa-solid fa-pen"></i>
                                            </a>

                                            <form method="POST" action="products.php" style="display:inline;"
                                                onsubmit="return confirm('Are you sure you want to delete this product?');">

                                                <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">

                                                <button type="submit" name="delete_product" class="delete-btn">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>

                                            </form>
                                        </td>
                                    </tr>

                                    <?php
                                }
                            } else {
                                ?>

                                <tr>
                                    <td colspan="6" class="no-products">
                                        <?php
                                        if (isset($_GET['search']) && trim($_GET['search']) != "") {
                                            echo "No products found matching your search.";
                                        } else {
                                            echo "No products available.";
                                        }
                                        ?>
                                    </td>
                                </tr>

                                <?php
                            }
                            ?>

                        </tbody>

                    </table>

                </div>

            </section>

            <section class="add-product-section" id="add-product">

                <div class="section-header">
                    <div>
                        <h2>Add New Product</h2>
                        <p>Add a new product to the TrendWear collection</p>
                    </div>
                </div>

                <form class="product-form" action="products.php" method="POST" enctype="multipart/form-data">

                    <div class="form-group">
                        <label for="product-name">Product Name</label>
                        <input type="text" id="product-name" name="product-name" placeholder="Enter product name"
                            required>
                    </div>

                    <div class="form-group">
                        <label for="category">Category</label>
                        <select id="category" name="category" required>
                            <option value="">Select Category</option>
                            <option value="men">Men</option>
                            <option value="women">Women</option>
                            <option value="kids">Kids</option>
                            <option value="shoes">Shoes</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="sub-category">Subcategory</label>
                        <select id="sub-category" name="sub_category" required>
                            <option value="">Select Subcategory</option>

                            <option value="T-Shirts">T-Shirts</option>
                            <option value="Shirts">Shirts</option>
                            <option value="Jeans">Jeans</option>
                            <option value="Hoodies">Hoodies</option>
                            <option value="Jackets">Jackets</option>
                            <option value="Tops">Tops</option>
                            <option value="Dresses">Dresses</option>
                            <option value="Kurtas">Kurtas</option>
                            <option value="Bags">Bags</option>
                            <option value="Footwear">Footwear</option>
                            <option value="Casual Wear">Casual Wear</option>
                            <option value="Shorts">Shorts</option>
                            <option value="Sneakers">Sneakers</option>
                            <option value="Running">Running</option>
                            <option value="Sports">Sports</option>
                            <option value="Casual">Casual</option>
                            <option value="Training">Training</option>
                            <option value="Walking">Walking</option>
                            <option value="Formal">Formal</option>
                            <option value="Shoes">Shoes</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="price">Price</label>
                        <input type="number" id="price" name="price" placeholder="Enter price" min="1" required>
                    </div>

                    <div class="form-group">
                        <label for="stock">Stock</label>
                        <input type="number" id="stock" name="stock" placeholder="Enter stock quantity" min="0"
                            required>
                    </div>

                    <div class="form-group">
                        <label for="product-image">Product Image</label>
                        <input type="file" id="product-image" name="product-image" accept="image/*" required>
                    </div>

                    <div class="form-group full-width">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" rows="4"
                            placeholder="Enter product description"></textarea>
                    </div>

                    <div class="form-buttons">
                        <button type="reset" class="cancel-btn">Cancel</button>

                        <button type="submit" class="save-btn" name="upload">
                            <i class="fa-solid fa-plus"></i>
                            Add Product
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