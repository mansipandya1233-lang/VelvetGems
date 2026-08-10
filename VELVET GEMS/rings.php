<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Rings - Velvet Gems</title>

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
<p>Premium Ring Collection</p>
</header>


<div class="container">

<div class="products">


<!-- Ring 1 -->

<div class="card">

<img src="images/ring1.jpg">

<h3>Minimal Diamond Ring</h3>

<p class="price">₹1,499</p>

<div class="buttons">

<a class="btn cart" 
href="add_to_cart.php?name=Diamond%20Ring&price=2499&image=ring1.jpg">
Add to Cart
</a>

<a class="btn wishlist"
href="add_to_wishlist.php?name=Diamond%20Ring&price=2499&image=ring1.jpg">
Wishlist
</a>

</div>

</div>



<!-- Ring 2 -->

<div class="card">

<img src="images/ring2.jpg">

<h3>Floral Gold Ring</h3>

<p class="price">₹1,299</p>

<div class="buttons">

<a class="btn cart"
href="add_to_cart.php?name=Gold%20Ring&price=3299&image=ring2.jpg">
Add to Cart
</a>

<a class="btn wishlist"
href="add_to_wishlist.php?name=Gold%20Ring&price=3299&image=ring2.jpg">
Wishlist
</a>

</div>

</div>



<!-- Ring 3 -->

<div class="card">

<img src="images/ring3.jpg">

<h3>heart shape rose gold Ring</h3>

<p class="price">₹1,899</p>

<div class="buttons">

<a class="btn cart"
href="add_to_cart.php?name=Rose%20Gold%20Ring&price=2899&image=ring3.jpg">
Add to Cart
</a>

<a class="btn wishlist"
href="add_to_wishlist.php?name=Rose%20Gold%20Ring&price=2899&image=ring3.jpg">
Wishlist
</a>

</div>

</div>



<!-- Ring 4 -->

<div class="card">

<img src="images/ring4.jpg">

<h3>pearl diamond Ring</h3>

<p class="price">₹1,599</p>

<div class="buttons">

<a class="btn cart"
href="add_to_cart.php?name=Stone%20Ring&price=3599&image=ring4.jpg">
Add to Cart
</a>

<a class="btn wishlist"
href="add_to_wishlist.php?name=Stone%20Ring&price=3599&image=ring4.jpg">
Wishlist
</a>

</div>

</div>



<!-- Ring 5 -->

<div class="card">

<img src="images/ring5.jpg">

<h3>infinity Ring</h3>

<p class="price">₹1,199</p>

<div class="buttons">

<a class="btn cart"
href="add_to_cart.php?name=Luxury%20Ring&price=4199&image=ring5.jpg">
Add to Cart
</a>

<a class="btn wishlist"
href="add_to_wishlist.php?name=Luxury%20Ring&price=4199&image=ring5.jpg">
Wishlist
</a>

</div>

</div>



<!-- Ring 6 -->

<div class="card">

<img src="images/ring6.jpg">

<h3>Silver floral Ring</h3>

<p class="price">₹1,199</p>

<div class="buttons">

<a class="btn cart"
href="add_to_cart.php?name=Silver%20Ring&price=2199&image=ring6.jpg">
Add to Cart
</a>

<a class="btn wishlist"
href="add_to_wishlist.php?name=Silver%20Ring&price=2199&image=ring6.jpg">
Wishlist
</a>

</div>

</div>


</div>

</div>


</body>
</html>