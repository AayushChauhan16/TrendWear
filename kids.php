<?php
include("conn.php");
session_start();

$category = "kids";

// ADD OR REMOVE FROM WISHLIST
if (isset($_POST['toggle_wishlist'])) {
    if (!isset($_SESSION['userid'])) {
        header("Location: login.php");
        exit();
    }

    $user_id = (int) $_SESSION['userid'];
    $product_id = (int) $_POST['product_id'];

    // CHECK WHETHER PRODUCT EXISTS IN THIS CATEGORY
    $check_product = "SELECT id FROM product
                      WHERE id = '$product_id'
                      AND category = '$category'";

    $product_result = mysqli_query($conn, $check_product);

    if (mysqli_num_rows($product_result) > 0) {
        // CHECK WHETHER PRODUCT IS ALREADY IN WISHLIST
        $check_wishlist = "SELECT * FROM wishlist
                           WHERE user_id = '$user_id'
                           AND product_id = '$product_id'";

        $wishlist_result = mysqli_query($conn, $check_wishlist);

        if (mysqli_num_rows($wishlist_result) > 0) {
            // REMOVE FROM WISHLIST
            $delete_sql = "DELETE FROM wishlist
                           WHERE user_id = '$user_id'
                           AND product_id = '$product_id'";

            if (mysqli_query($conn, $delete_sql)) {
                $_SESSION['wishlist_message'] = "Product removed from your wishlist!";
            }
        } else {
            // ADD TO WISHLIST
            $insert_sql = "INSERT INTO wishlist(user_id, product_id)
                           VALUES('$user_id', '$product_id')";

            if (mysqli_query($conn, $insert_sql)) {
                $_SESSION['wishlist_message'] = "Product added to your wishlist!";
            }
        }
    }

    header("Location: " . basename($_SERVER['PHP_SELF']));
    exit();
}

// ADD TO CART
if (isset($_POST['add_to_cart'])) {
    if (!isset($_SESSION['userid'])) {
        header("Location: login.php");
        exit();
    }

    $user_id = (int) $_SESSION['userid'];
    $product_id = (int) $_POST['product_id'];

    // CHECK PRODUCT
    $sql = "SELECT * FROM product
            WHERE id = '$product_id'
            AND category = 'kids'";

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $product = mysqli_fetch_assoc($result);

        if ($product['stock'] > 0) {
            // CHECK WHETHER PRODUCT IS ALREADY IN CART
            $sql = "SELECT * FROM cart_items
                    WHERE user_id = '$user_id'
                    AND product_id = '$product_id'";

            $cartResult = mysqli_query($conn, $sql);

            if (mysqli_num_rows($cartResult) > 0) {
                $cart = mysqli_fetch_assoc($cartResult);
                $newQuantity = $cart['quantity'] + 1;

                if ($newQuantity <= $product['stock']) {
                    $sql = "UPDATE cart_items
                            SET quantity = '$newQuantity'
                            WHERE user_id = '$user_id'
                            AND product_id = '$product_id'";

                    mysqli_query($conn, $sql);

                    echo "<script>alert('Product quantity updated in cart!');</script>";
                } else {
                    echo "<script>alert('Sorry! Available stock limit reached.');</script>";
                }
            } else {
                $sql = "INSERT INTO cart_items(user_id, product_id, quantity)
                        VALUES('$user_id', '$product_id', 1)";

                mysqli_query($conn, $sql);

                echo "<script>alert('Product added to cart successfully!');</script>";
            }
        } else {
            echo "<script>alert('Sorry! This product is out of stock.');</script>";
        }
    }
}

include("search.php");

$wishlistProducts = array();

if (isset($_SESSION['userid'])) {
    $wishlist_user_id = (int) $_SESSION['userid'];

    $wishlist_sql = "SELECT product_id FROM wishlist
                     WHERE user_id = '$wishlist_user_id'";

    $wishlist_result = mysqli_query($conn, $wishlist_sql);

    while ($wishlist_row = mysqli_fetch_assoc($wishlist_result)) {
        $wishlistProducts[] = (int) $wishlist_row['product_id'];
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TrendWear | Kids Collection</title>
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
            <form class="search-box" method="GET" action="">
                <?php
                if (isset($_GET['filter']) && $_GET['filter'] != "") {
                    ?>
                    <input type="hidden" name="filter" value="<?php echo htmlspecialchars($_GET['filter']); ?>">
                    <?php
                }
                ?>

                <input type="text" name="search" placeholder="Search for products, brands and more">
                <button type="submit">
                    <i class="fa-solid fa-search"></i>
                </button>
            </form>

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
            <a href="kids.php" class="active">Kids</a>
            <a href="shoes.php">Shoes</a>
            <a href="#contact">Contact</a>
        </div>
    </header>

    <main class="main">
        <?php
        if (isset($_SESSION['wishlist_message'])) {
            echo '<div class="wishlist-message">';
            echo $_SESSION['wishlist_message'];
            echo '</div>';

            unset($_SESSION['wishlist_message']);
        }
        ?>

        <div class="breadcrumb">
            <a href="index.php">Home</a>
            <span>></span>
            <span>Kids Collection</span>
        </div>

        <section class="women-banner">
            <div class="banner-content">
                <h1>Kids Collection</h1>
                <p>
                    Discover comfortable and stylish clothing for boys and girls.
                    From playful outfits to everyday essentials, find the perfect
                    fashion for every little star.
                </p>
                <a href="#products" class="btn">
                    Shop Now
                </a>
            </div>

            <div class="banner-image">
                <img src="images/kidsbanner.png" alt="Kids Collection">
            </div>
        </section>

        <div class="heading">
            <h2>Latest Kids Collection</h2>
        </div>

        <form method="GET" action="#products">
            <input type="hidden" name="search"
                value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">

            <div class="category-buttons">
                <button type="submit" name="filter" value="">All</button>
                <button type="submit" name="filter" value="T-Shirts">T-Shirts</button>
                <button type="submit" name="filter" value="Dresses">Dresses</button>
                <button type="submit" name="filter" value="Hoodies">Hoodies</button>
                <button type="submit" name="filter" value="Jeans">Jeans</button>
                <button type="submit" name="filter" value="Tops">Tops</button>
                <button type="submit" name="filter" value="Shoes">Shoes</button>
                <button type="submit" name="filter" value="Jackets">Jackets</button>
                <button type="submit" name="filter" value="Shorts">Shorts</button>
            </div>
        </form>

        <section class="products" id="products">
            <div class="product-grid">
                <?php
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                        <div class="product-card">
                            <form method="POST" action="">
                                <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">

                                <button type="submit" name="toggle_wishlist" class="heart">
                                    <i
                                        class="<?php echo in_array((int) $row['id'], $wishlistProducts) ? 'fa-solid' : 'fa-regular'; ?> fa-heart"></i>
                                </button>
                            </form>
                            <img src="<?php echo $row['image']; ?>" alt="<?php echo $row['productName']; ?>">
                            <h3><?php echo $row['productName']; ?></h3>
                            <p class="rating">★★★★☆</p>
                            <p>₹<?php echo $row['price']; ?></p>
                            <form method="POST" action="">
                                <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">

                                <button type="submit" name="add_to_cart" class="add-to-cart">
                                    Add to Cart
                                </button>
                            </form>
                        </div>
                        <?php
                    }
                } else {
                    ?>
                    <div class="no-products">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <h3>No Products Found!</h3>
                        <p>Sorry, we couldn't find any products matching your search.</p>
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