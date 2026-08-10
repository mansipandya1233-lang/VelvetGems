<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Pendants - Velvet Gems</title>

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
<p>Elegant Pendant Collection</p>
</header>


<div class="container">

<div class="products">


<div class="card">

<img src="images/pendant1.jpg">

<h3>Heart Diamond Pendant</h3>

<p class="price">₹2,499</p>

<div class="buttons">

<a class="btn cart"
href="add_to_cart.php?name=Heart%20Diamond%20Pendant&price=2499&image=pendant1.jpg">
Add to Cart
</a>

<a class="btn wishlist"
href="add_to_wishlist.php?name=Heart%20Diamond%20Pendant&price=2499&image=pendant1.jpg">
Wishlist
</a>

</div>

</div>



<div class="card">

<img src="images/pendant2.jpg">

<h3>Gold Floral Pendant</h3>

<p class="price">₹2,999</p>

<div class="buttons">

<a class="btn cart"
href="add_to_cart.php?name=Gold%20Floral%20Pendant&price=2999&image=pendant2.jpg">
Add to Cart
</a>

<a class="btn wishlist"
href="add_to_wishlist.php?name=Gold%20Floral%20Pendant&price=2999&image=pendant2.jpg">
Wishlist
</a>

</div>

</div>



<div class="card">

<img src="images/pendant3.jpg">

<h3>Pearl Pendant</h3>

<p class="price">₹1,999</p>

<div class="buttons">

<a class="btn cart"
href="add_to_cart.php?name=Pearl%20Pendant&price=1999&image=pendant3.jpg">
Add to Cart
</a>

<a class="btn wishlist"
href="add_to_wishlist.php?name=Pearl%20Pendant&price=1999&image=pendant3.jpg">
Wishlist
</a>

</div>

</div>



<div class="card">

<img src="images/pendant4.jpg">

<h3>Butterfly Pendant</h3>

<p class="price">₹2,799</p>

<div class="buttons">

<a class="btn cart"
href="add_to_cart.php?name=Butterfly%20Pendant&price=2799&image=pendant4.jpg">
Add to Cart
</a>

<a class="btn wishlist"
href="add_to_wishlist.php?name=Butterfly%20Pendant&price=2799&image=pendant4.jpg">
Wishlist
</a>

</div>

</div>



<div class="card">

<img src="images/pendant5.jpg">

<h3>Infinity Pendant</h3>

<p class="price">₹1,299</p>

<div class="buttons">

<a class="btn cart"
href="add_to_cart.php?name=Infinity%20Pendant&price=3299&image=pendant5.jpg">
Add to Cart
</a>

<a class="btn wishlist"
href="add_to_wishlist.php?name=Infinity%20Pendant&price=3299&image=pendant5.jpg">
Wishlist
</a>

</div>

</div>



<div class="card">

<img src="images/pendant6.jpg">

<h3>Luxury Stone Pendant</h3>

<p class="price">₹3,799</p>

<div class="buttons">

<a class="btn cart"
href="add_to_cart.php?name=Luxury%20Stone%20Pendant&price=3799&image=pendant6.jpg">
Add to Cart
</a>

<a class="btn wishlist"
href="add_to_wishlist.php?name=Luxury%20Stone%20Pendant&price=3799&image=pendant6.jpg">
Wishlist
</a>

</div>

</div>


</div>

</div>

</body>
</html>