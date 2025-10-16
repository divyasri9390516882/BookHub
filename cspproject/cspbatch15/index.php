<?php
session_start();
include 'includes/db.php'; // Include the database connection

// Fetch products from the database
$stmt = $conn->query("SELECT * FROM products");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Store</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <div class="header-container">
            <h1>Welcome to Our Store</h1>
            <nav>
                <a href="pages/login.php">Login</a>
                <a href="pages/register.php">Register</a>
                <a href="pages/cart.php" class="cart-link">
                    <!-- ✅ Fixed: removed double quotes -->
                    <img src="images/book1.jpg" alt="Cart" class="cart-icon">
                    <img src="images/book2.jpg" alt="Cart" class="cart-icon">
                    <img src="images/book3.jpg" alt="Cart" class="cart-icon">
                       <img src="images/book4.jpg" alt="Cart" class="cart-icon">
                    <img src="images/book6.jpg" alt="Cart" class="cart-icon">
                    <img src="images/book8.jpg" alt="Cart" class="cart-icon">
                       <img src="images/book10.jpg" alt="Cart" class="cart-icon">
                    <img src="images/book11.jpg" alt="Cart" class="cart-icon">
                    <img src="images/book12.jpg" alt="Cart" class="cart-icon">
                       <img src="images/book13.jpg" alt="Cart" class="cart-icon">
                    <img src="images/book14.jpg" alt="Cart" class="cart-icon">
                    <img src="images/book15.jpg" alt="Cart" class="cart-icon">
                    Cart
                </a>
                <form method="POST" style="display: inline;">
                    <button type="submit" name="logout" class="logout-button">Logout</button>
                </form>
            </nav>
        </div>
    </header>

    <div class="main-container">
        <main>
            <h2>Products</h2>
            <div class="product-list">
                <?php if (empty($products)) : ?>
                    <p>No products available.</p>
                <?php else : ?>
                    <?php foreach ($products as $product) : ?>
                        <div class="product">
                            <h3><?= htmlspecialchars($product['name']); ?></h3>
                             <p>Price:<?= number_format($product['price'], 2); ?>rupees</p>
                            <p><?= htmlspecialchars($product['description']); ?></p>

                            <?php if (!empty($product['image'])) : ?>
                                <!-- ✅ FIXED LINE: don't prepend 'images/' if it's already in DB -->
                                <img src="<?= htmlspecialchars($product['image']); ?>" alt="<?= htmlspecialchars($product['name']); ?>" class="product-image" style="max-width: 150px;">
                            <?php endif; ?>

                            <form method="POST" action="pages/cart.php">
                                <input type="hidden" name="product_id" value="<?= $product['id']; ?>">
                                <button type="submit" name="add_to_cart" class="add-to-cart-button"style="margin-bottom:5px">Add to Cart</button>
                                <!-- <button id="buybtn" name="buynow"class="buy" style="background-color:#2ecc71;border:2px solid #2ecc71;padding:13px 10px 15px 20px;color:white;font-size:20px;border-radius:5px;">Buy</button> -->
                            </form>
 <a href="payment.html"<button id="buybtn" name="buynow"class="buy" style="background-color:#2ecc71;border:2px solid #2ecc71;padding:2px 10px 10px 10px;color:white;font-size:20px;border-radius:5px;margin-top:20px; text-decoration:none">Buy</button></a>



<!-- <script>
  const bye=document.getElementById("buybtn");
  bye.addEventListener("click",()=>{
    alert("payment successfull");
  });
</script> -->

                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <footer>
        <p>&copy; <?= date('Y'); ?> Online Store. All rights reserved.</p>
    </footer>
</body>
</html>
