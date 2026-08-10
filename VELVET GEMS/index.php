<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Velvet Gems</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!-- CSS File -->
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<!-- ================= NAVIGATION BAR ================= -->

<header>

    <nav class="navbar">

        <div class="logo">
            <a href="index.php">
                <img src="images/logo.png" alt="Velvet Gems Logo">
            </a>
        </div>

        <ul class="nav-links">

            <li><a href="index.php" class="active">Home</a></li>

            <li><a href="rings.php">Rings</a></li>

            <li><a href="pendants.php">Pendants</a></li>

            <li><a href="bracelets.php">Bracelets</a></li>
			
            <li><a href="earrings.php">Earrings</a></li>
			
        </ul>

        <div class="nav-right">

            <div class="search-box">
    <input type="text" id="searchInput" placeholder="Search Jewellery...">
    <button onclick="searchProduct()">Search</button>
</div>

            <a href="wishlist.php" class="icon-btn">
                ❤
            </a>

            <a href="cart.php" class="icon-btn">
                🛒
            </a>

            <a href="login.php" class="login-btn">
                Login
            </a>

        </div>

    </nav>

</header>

<!-- ================= HERO SECTION ================= -->

<section class="hero">

    <div class="hero-content">

        <h1>Elegance In Every Detail</h1>

        <p>
            Discover timeless jewellery crafted with beauty,
            elegance and modern luxury.
        </p>

        <a href="#featured" class="shop-btn">
            Shop Collection
        </a>

    </div>

</section>

<!-- ================= CATEGORIES ================= -->

<section class="categories">

    <h2>Shop By Category</h2>

    <div class="category-container">

        <a href="rings.php" class="category-card">

            <img src="images/category-ring.jpg" alt="Rings">

            <h3>Rings</h3>

        </a>

        <a href="pendants.php" class="category-card">

            <img src="images/category-pendant.jpg" alt="Pendants">

            <h3>Pendants</h3>

        </a>

        <a href="bracelets.php" class="category-card">

            <img src="images/category-bracelet.jpg" alt="Bracelets">

            <h3>Bracelets</h3>

        </a>

        <a href="earrings.php" class="category-card">

            <img src="images/category-earring.jpg" alt="Earrings">

            <h3>Earrings</h3>

        </a>

    </div>

</section>

<!-- ================= FEATURED PRODUCTS ================= -->

<section class="featured-products" id="featured">

<h2>Featured Collection</h2>

<div class="products">

<!-- Product 1 -->

<div class="product-card">

<img src="images/ring1.jpg" alt="Ring">

<h3>Minimal Gold Ring</h3>

<p>
Elegant adjustable gold plated ring
perfect for everyday wear.
</p>

<h4>₹1,299</h4>

<div class="buttons">

<a class="cart-btn"
href="add_to_cart.php?name=Minimal%20Gold%20Ring&price=1299&image=ring1.jpg">
Add to Cart
</a>

<a class="wish-btn"
href="add_to_wishlist.php?name=Minimal%20Gold%20Ring&price=1299&image=ring1.jpg">
❤ Wishlist
</a>

</div>

</div>

<!-- Product 2 -->

<div class="product-card">

<img src="images/pendant1.jpg" alt="Pendant">

<h3>Moon Pendant</h3>

<p>
Beautiful moon pendant with
sparkling zircon stone.
</p>

<h4>₹1,699</h4>

<div class="buttons">

<a class="cart-btn"
href="add_to_cart.php?name=Moon%20Pendant&price=1699&image=pendant1.jpg">
Add to Cart
</a>

<a class="wish-btn"
href="add_to_wishlist.php?name=Moon%20Pendant&price=1699&image=pendant1.jpg">
❤ Wishlist
</a>

</div>

</div>

<!-- Product 3 -->

<div class="product-card">

<img src="images/bracelet1.jpg" alt="Bracelet">

<h3>Infinity Bracelet</h3>

<p>
Minimal bracelet symbolising
endless love and elegance.
</p>

<h4>₹1,499</h4>

<div class="buttons">

<a class="cart-btn"
href="add_to_cart.php?name=Infinity%20Bracelet&price=1499&image=bracelet1.jpg">
Add to Cart
</a>

<a class="wish-btn"
href="add_to_wishlist.php?name=Infinity%20Bracelet&price=1499&image=bracelet1.jpg">
❤ Wishlist
</a>

</div>

</div>

<!-- Product 4 -->

<div class="product-card">

<img src="images/earring1.jpg" alt="Earrings">

<h3>Pearl Earrings</h3>

<p>
Classic pearl earrings suitable
for every occasion.
</p>

<h4>₹1,599</h4>

<div class="buttons">

<a class="cart-btn"
href="add_to_cart.php?name=Pearl%20Earrings&price=1599&image=earring1.jpg">
Add to Cart
</a>

<a class="wish-btn"
href="add_to_wishlist.php?name=Pearl%20Earrings&price=1599&image=earring1.jpg">
❤ Wishlist
</a>

</div>

</div>
<!-- Product 5 -->

<div class="product-card">

    <img src="images/ring2.jpg" alt="Rose Gold Ring">

    <h3>Rose Gold Ring</h3>

    <p>
        Elegant rose gold ring with a sparkling crystal finish.
    </p>

    <h4>₹1,799</h4>

    <div class="buttons">

<a class="cart-btn"
href="add_to_cart.php?name=Rose%20Gold%20Ring&price=1799&image=ring2.jpg">
Add to Cart
</a>

<a class="wish-btn"
href="add_to_wishlist.php?name=Rose%20Gold%20Ring&price=1799&image=ring2.jpg">
❤ Wishlist
</a>

    </div>

</div>

<!-- Product 6 -->

<div class="product-card">

    <img src="images/pendant2.jpg" alt="Butterfly Pendant">

    <h3>Butterfly Pendant</h3>

    <p>
        Beautiful butterfly pendant with delicate zircon stones.
    </p>

    <h4>₹1,999</h4>

   <div class="buttons">

<a class="cart-btn"
href="add_to_cart.php?name=Butterfly%20Pendant&price=1999&image=pendant2.jpg">
Add to Cart
</a>

<a class="wish-btn"
href="add_to_wishlist.php?name=Butterfly%20Pendant&price=1999&image=pendant2.jpg">
❤ Wishlist
</a>

</div>

</div>

<!-- Product 7 -->

<div class="product-card">

    <img src="images/bracelet2.jpg" alt="Charm Bracelet">

    <h3>Charm Bracelet</h3>

    <p>
        Stylish charm bracelet designed for everyday elegance.
    </p>

    <h4>₹1,699</h4>

    <div class="buttons">

<a class="cart-btn"
href="add_to_cart.php?name=Charm%20Bracelet&price=1699&image=bracelet2.jpg">
Add to Cart
</a>

<a class="wish-btn"
href="add_to_wishlist.php?name=Charm%20Bracelet&price=1699&image=bracelet2.jpg">
❤ Wishlist
</a>

</div>

</div>

<!-- Product 8 -->

<div class="product-card">

    <img src="images/earring2.jpg" alt="Hoop Earrings">

    <h3>Gold Hoop Earrings</h3>

    <p>
        Modern lightweight hoop earrings with a premium finish.
    </p>

    <h4>₹1,499</h4>

    <div class="buttons">

<a class="cart-btn"
href="add_to_cart.php?name=Gold%20Hoop%20Earrings&price=1499&image=earring2.jpg">
Add to Cart
</a>

<a class="wish-btn"
href="add_to_wishlist.php?name=Gold%20Hoop%20Earrings&price=1499&image=earring2.jpg">
❤ Wishlist
</a>

</div>

</div>

</section>

<!-- ================= ABOUT SECTION ================= -->

<section class="about">

    <div class="about-content">

        <h2>About Velvet Gems</h2>

        <p>

            Velvet Gems is a luxury jewellery brand created to celebrate
            timeless elegance and modern fashion.

            Every jewellery piece is carefully selected to make every
            occasion memorable.

        </p>

    </div>

</section>

<!-- ================= NEWSLETTER ================= -->

<section class="newsletter">

    <h2>Stay Connected</h2>

    <p>
        Subscribe to receive updates on our latest collections and offers.
    </p>

    <form>

        <input type="email"
               placeholder="Enter your email">

        <button type="submit">
            Subscribe
        </button>

    </form>

</section>

<!-- ================= FOOTER ================= -->

<footer>

    <div class="footer-container">

        <div class="footer-box">

            <h3>Velvet Gems</h3>

            <p>
                Elegant jewellery crafted with love and luxury.
            </p>

        </div>

        <div class="footer-box">

            <h3>Quick Links</h3>

            <a href="index.php">Home</a><br>
            <a href="rings.php">Rings</a><br>
            <a href="pendants.php">Pendants</a><br>
            <a href="bracelets.php">Bracelets</a><br>
            <a href="earrings.php">Earrings</a>

        </div>

        <div class="footer-box">

            <h3>Contact</h3>

            <p>Email : info@velvetgems.com</p>

            <p>Phone : +91 98765 43210</p>

            <p>Ahmedabad, Gujarat</p>

        </div>

    </div>

    <hr>

    <p class="copyright">

        © 2026 Velvet Gems | All Rights Reserved

    </p>

</footer>

<!-- JavaScript -->

<script src="js/script.js"></script>

</body>
</html>