<?php
include("../conn.php");

if (!isset($_GET['id']) && !isset($_POST['product-id'])) {
    header("Location: products.php");
    exit();
}

if (isset($_POST['update'])) {
    $id = $_POST['product-id'];
    $name = mysqli_real_escape_string($conn, $_POST['product-name']);
    $category = $_POST['category'];
    $sub_category = mysqli_real_escape_string($conn, $_POST['sub_category']);
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    if ($_FILES['product-image']['name'] != "") {
        $file_name = basename($_FILES['product-image']['name']);
        $file_temp = $_FILES['product-image']['tmp_name'];
        $folder = "../images/";

        if (move_uploaded_file($file_temp, $folder . $file_name)) {
            $image = "images/" . $file_name;

            $sql = "UPDATE product SET productName='$name', category='$category',
            sub_category='$sub_category', price='$price', stock='$stock', image='$image' WHERE id='$id'";

        } else {
            echo "<script>alert('Image upload failed!');</script>";
            $sql = "";
        }
    } else {
        $sql = "UPDATE product SET productName='$name', category='$category',
        sub_category='$sub_category', price='$price', stock='$stock' WHERE id='$id'";
    }

    if ($sql != "") {
        if (mysqli_query($conn, $sql)) {
            header("Location: products.php?updated=1");
            exit();
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}

$id = isset($_POST['product-id']) ? $_POST['product-id'] : $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM product WHERE id='$id'");

if (mysqli_num_rows($result) == 0) {
    echo "Product not found.";
    exit();
}

$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TrendWear | Edit Product</title>
    <link rel="stylesheet" href="products.css">
    <link rel="stylesheet" href="edit-product.css">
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
                    <li><a href="dashboard.php"><i class="fa-solid fa-chart-line"></i>Dashboard</a></li>
                    <li><a href="products.php" class="active"><i class="fa-solid fa-box"></i>Products</a></li>
                    <li><a href="coupons.php"><i class="fa-solid fa-ticket"></i>Coupons</a></li>
                    <li><a href="orders.php"><i class="fa-solid fa-truck"></i>Orders</a></li>
                    <li><a href="users.php"><i class="fa-solid fa-users"></i>Users</a></li>
                    <li><a href="../index.php"><i class="fa-solid fa-globe"></i>View Website</a></li>
                    <li><a href="../logout.php"><i class="fa-solid fa-right-from-bracket"></i>Logout</a></li>
                </ul>
            </nav>
        </aside>

        <main class="content">

            <section class="page-header">
                <div>
                    <h1>Edit Product</h1>
                    <p>Update product information</p>
                </div>
            </section>

            <section class="edit-product-section">

                <div class="edit-product-image">
                    <img src="../<?php echo htmlspecialchars($row['image']); ?>" alt="Current product image">
                    <p>Current image</p>
                </div>

                <form class="product-form" method="POST" action="edit-product.php" enctype="multipart/form-data">

                    <input type="hidden" name="product-id" value="<?php echo $row['id']; ?>">

                    <div class="form-group">
                        <label for="product-name">Product Name</label>
                        <input id="product-name" name="product-name" type="text"
                            value="<?php echo htmlspecialchars($row['productName']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="category">Category</label>
                        <select id="category" name="category" required>
                            <option value="">Select Category</option>
                            <option value="men" <?php if ($row['category'] == "men")
                                echo "selected"; ?>>Men</option>
                            <option value="women" <?php if ($row['category'] == "women")
                                echo "selected"; ?>>Women</option>
                            <option value="kids" <?php if ($row['category'] == "kids")
                                echo "selected"; ?>>Kids</option>
                            <option value="shoes" <?php if ($row['category'] == "shoes")
                                echo "selected"; ?>>Shoes</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="sub-category">Subcategory</label>
                        <select id="sub-category" name="sub_category" required>
                            <option value="">Select Subcategory</option>
                            <option value="T-Shirts" <?php if ($row['sub_category'] == "T-Shirts")
                                echo "selected"; ?>>
                                T-Shirts</option>
                            <option value="Shirts" <?php if ($row['sub_category'] == "Shirts")
                                echo "selected"; ?>>Shirts
                            </option>
                            <option value="Jeans" <?php if ($row['sub_category'] == "Jeans")
                                echo "selected"; ?>>Jeans
                            </option>
                            <option value="Hoodies" <?php if ($row['sub_category'] == "Hoodies")
                                echo "selected"; ?>>
                                Hoodies</option>
                            <option value="Jackets" <?php if ($row['sub_category'] == "Jackets")
                                echo "selected"; ?>>
                                Jackets</option>
                            <option value="Tops" <?php if ($row['sub_category'] == "Tops")
                                echo "selected"; ?>>Tops
                            </option>
                            <option value="Dresses" <?php if ($row['sub_category'] == "Dresses")
                                echo "selected"; ?>>
                                Dresses</option>
                            <option value="Kurtas" <?php if ($row['sub_category'] == "Kurtas")
                                echo "selected"; ?>>Kurtas
                            </option>
                            <option value="Bags" <?php if ($row['sub_category'] == "Bags")
                                echo "selected"; ?>>Bags
                            </option>
                            <option value="Footwear" <?php if ($row['sub_category'] == "Footwear")
                                echo "selected"; ?>>
                                Footwear</option>
                            <option value="Casual Wear" <?php if ($row['sub_category'] == "Casual Wear")
                                echo "selected"; ?>>Casual Wear</option>
                            <option value="Shorts" <?php if ($row['sub_category'] == "Shorts")
                                echo "selected"; ?>>Shorts
                            </option>
                            <option value="Sneakers" <?php if ($row['sub_category'] == "Sneakers")
                                echo "selected"; ?>>
                                Sneakers</option>
                            <option value="Running" <?php if ($row['sub_category'] == "Running")
                                echo "selected"; ?>>
                                Running</option>
                            <option value="Sports" <?php if ($row['sub_category'] == "Sports")
                                echo "selected"; ?>>Sports
                            </option>
                            <option value="Casual" <?php if ($row['sub_category'] == "Casual")
                                echo "selected"; ?>>Casual
                            </option>
                            <option value="Training" <?php if ($row['sub_category'] == "Training")
                                echo "selected"; ?>>
                                Training</option>
                            <option value="Walking" <?php if ($row['sub_category'] == "Walking")
                                echo "selected"; ?>>
                                Walking</option>
                            <option value="Formal" <?php if ($row['sub_category'] == "Formal")
                                echo "selected"; ?>>Formal
                            </option>
                            <option value="Shoes" <?php if ($row['sub_category'] == "Shoes")
                                echo "selected"; ?>>Shoes
                            </option>
                            <option value="Other" <?php if ($row['sub_category'] == "Other")
                                echo "selected"; ?>>Other
                            </option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="price">Price</label>
                        <input id="price" name="price" type="number" min="1" value="<?php echo $row['price']; ?>"
                            required>
                    </div>

                    <div class="form-group">
                        <label for="stock">Stock</label>
                        <input id="stock" name="stock" type="number" min="0" value="<?php echo $row['stock']; ?>"
                            required>
                    </div>

                    <div class="form-group">
                        <label for="product-image">Replace Image</label>
                        <input id="product-image" name="product-image" type="file" accept="image/*">
                    </div>

                    <div class="form-buttons">
                        <a class="cancel-btn" href="products.php">Back to Products</a>
                        <a class="cancel-btn" href="products.php">Cancel</a>
                        <button type="submit" name="update" class="save-btn">
                            <i class="fa-solid fa-save"></i> Update Product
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