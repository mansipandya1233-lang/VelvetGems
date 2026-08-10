<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Earrings - Velvet Gems</title>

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
<p>Beautiful Earring Collection</p>
</header>


<div class="container">

<div class="products">


<div class="card">

<img src="images/earring1.jpg">

<h3>Diamond Stud Earrings</h3>

<p class="price">₹2,499</p>

<div class="buttons">

<a class="btn cart"
href="add_to_cart.php?name=Diamond%20Stud%20Earrings&price=2499&image=earring1.jpg">
Add to Cart
</a>

<a class="btn wishlist"
href="add_to_wishlist.php?name=Diamond%20Stud%20Earrings&price=2499&image=earring1.jpg">
Wishlist
</a>

</div>

</div>



<div class="card">

<img src="images/earring2.jpg">

<h3>Golden Hoop Earrings</h3>

<p class="price">₹2,999</p>

<div class="buttons">

<a class="btn cart"
href="add_to_cart.php?name=Golden%20Hoop%20Earrings&price=2999&image=earring2.jpg">
Add to Cart
</a>

<a class="btn wishlist"
href="add_to_wishlist.php?name=Golden%20Hoop%20Earrings&price=2999&image=earring2.jpg">
Wishlist
</a>

</div>

</div>



<div class="card">

<img src="images/earring3.jpg">

<h3>Pearl Drop Earrings</h3>

<p class="price">₹1,899</p>

<div class="buttons">

<a class="btn cart"
href="add_to_cart.php?name=Pearl%20Drop%20Earrings&price=1899&image=earring3.jpg">
Add to Cart
</a>

<a class="btn wishlist"
href="add_to_wishlist.php?name=Pearl%20Drop%20Earrings&price=1899&image=earring3.jpg">
Wishlist
</a>

</div>

</div>



<div class="card">

<img src="images/earring4.jpg">

<h3>Floral Design Earrings</h3>

<p class="price">₹2,799</p>

<div class="buttons">

<a class="btn cart"
href="add_to_cart.php?name=Floral%20Design%20Earrings&price=2799&image=earring4.jpg">
Add to Cart
</a>

<a class="btn wishlist"
href="add_to_wishlist.php?name=Floral%20Design%20Earrings&price=2799&image=earring4.jpg">
Wishlist
</a>

</div>

</div>



<div class="card">

<img src="images/earring5.jpg">

<h3>Luxury Stone Earrings</h3>

<p class="price">₹3,499</p>

<div class="buttons">

<a class="btn cart"
href="add_to_cart.php?name=Luxury%20Stone%20Earrings&price=3499&image=earring5.jpg">
Add to Cart
</a>

<a class="btn wishlist"
href="add_to_wishlist.php?name=Luxury%20Stone%20Earrings&price=3499&image=earring5.jpg">
Wishlist
</a>

</div>

</div>



<div class="card">

<img src="images/earring6.jpg">

<h3>Elegant Silver Earrings</h3>

<p class="price">₹2,199</p>

<div class="buttons">

<a class="btn cart"
href="add_to_cart.php?name=Elegant%20Silver%20Earrings&price=2199&image=earring6.jpg">
Add to Cart
</a>

<a class="btn wishlist"
href="add_to_wishlist.php?name=Elegant%20Silver%20Earrings&price=2199&image=earring6.jpg">
Wishlist
</a>

</div>

</div>


</div>

</div>

</body>
</html>