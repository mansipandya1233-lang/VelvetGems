<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Bracelets - Velvet Gems</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, sans-serif;
}

body{
    background:#f8f8f8;
}

header{
    background:#111;
    color:white;
    text-align:center;
    padding:20px;
}

header h1{
    font-size:32px;
}

.container{
    width:90%;
    margin:30px auto;
}

.products{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:25px;
}

.card{
    background:white;
    border-radius:10px;
    overflow:hidden;
    box-shadow:0 0 10px #ccc;
    padding-bottom:15px;
}

.card img{
    width:100%;
    height:280px;
    object-fit:cover;
}

.card h3{
    text-align:center;
    margin:15px 0;
}

.price{
    text-align:center;
    color:#d4af37;
    font-size:20px;
    font-weight:bold;
}

.buttons{
    display:flex;
    justify-content:center;
    gap:10px;
    margin-top:15px;
}

.btn{
    text-decoration:none;
    color:white;
    padding:10px 15px;
    border-radius:5px;
}

.cart{
    background:#d4af37;
}

.wishlist{
    background:#ff4081;
}

</style>

</head>

<body>

<header>
<h1>Velvet Gems</h1>
<p>Elegant Bracelet Collection</p>
</header>


<div class="container">

<div class="products">


<div class="card">

<img src="images/bracelet1.jpg">

<h3>Diamond Charm Bracelet</h3>

<p class="price">₹2,499</p>

<div class="buttons">

<a class="btn cart"
href="add_to_cart.php?name=Diamond%20Charm%20Bracelet&price=2499&image=bracelet1.jpg">
Add to Cart
</a>

<a class="btn wishlist"
href="add_to_wishlist.php?name=Diamond%20Charm%20Bracelet&price=2499&image=bracelet1.jpg">
Wishlist
</a>

</div>

</div>



<div class="card">

<img src="images/bracelet2.jpg">

<h3>Gold Chain Bracelet</h3>

<p class="price">₹3,299</p>

<div class="buttons">

<a class="btn cart"
href="add_to_cart.php?name=Gold%20Chain%20Bracelet&price=3299&image=bracelet2.jpg">
Add to Cart
</a>

<a class="btn wishlist"
href="add_to_wishlist.php?name=Gold%20Chain%20Bracelet&price=3299&image=bracelet2.jpg">
Wishlist
</a>

</div>

</div>



<div class="card">

<img src="images/bracelet3.jpg">

<h3>Pearl Bracelet</h3>

<p class="price">₹1,999</p>

<div class="buttons">

<a class="btn cart"
href="add_to_cart.php?name=Pearl%20Bracelet&price=1999&image=bracelet3.jpg">
Add to Cart
</a>

<a class="btn wishlist"
href="add_to_wishlist.php?name=Pearl%20Bracelet&price=1999&image=bracelet3.jpg">
Wishlist
</a>

</div>

</div>



<div class="card">

<img src="images/bracelet4.jpg">

<h3>Rose Gold Bracelet</h3>

<p class="price">₹2,899</p>

<div class="buttons">

<a class="btn cart"
href="add_to_cart.php?name=Rose%20Gold%20Bracelet&price=2899&image=bracelet4.jpg">
Add to Cart
</a>

<a class="btn wishlist"
href="add_to_wishlist.php?name=Rose%20Gold%20Bracelet&price=2899&image=bracelet4.jpg">
Wishlist
</a>

</div>

</div>



<div class="card">

<img src="images/bracelet5.jpg">

<h3>Luxury Stone Bracelet</h3>

<p class="price">₹3,799</p>

<div class="buttons">

<a class="btn cart"
href="add_to_cart.php?name=Luxury%20Stone%20Bracelet&price=3799&image=bracelet5.jpg">
Add to Cart
</a>

<a class="btn wishlist"
href="add_to_wishlist.php?name=Luxury%20Stone%20Bracelet&price=3799&image=bracelet5.jpg">
Wishlist
</a>

</div>

</div>



<div class="card">

<img src="images/bracelet6.jpg">

<h3>Elegant Silver Bracelet</h3>

<p class="price">₹2,299</p>

<div class="buttons">

<a class="btn cart"
href="add_to_cart.php?name=Elegant%20Silver%20Bracelet&price=2299&image=bracelet6.jpg">
Add to Cart
</a>

<a class="btn wishlist"
href="add_to_wishlist.php?name=Elegant%20Silver%20Bracelet&price=2299&image=bracelet6.jpg">
Wishlist
</a>

</div>

</div>


</div>

</div>

</body>
</html>