<?php
session_start();

// Remove item
if(isset($_GET['remove'])){
    $id = $_GET['remove'];
    unset($_SESSION['wishlist'][$id]);
    $_SESSION['wishlist'] = array_values($_SESSION['wishlist']);
}

// Move to Cart
if(isset($_GET['move'])){
    $id = $_GET['move'];

    if(isset($_SESSION['wishlist'][$id])){

        $_SESSION['cart'][] = $_SESSION['wishlist'][$id];

        unset($_SESSION['wishlist'][$id]);

        $_SESSION['wishlist'] = array_values($_SESSION['wishlist']);
    }

    header("Location: wishlist.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Wishlist - Velvet Gems</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial,sans-serif;
}

body{
    background:#f5f5f5;
}

header{
    background:#111;
    color:white;
    text-align:center;
    padding:20px;
}

.container{
    width:90%;
    max-width:1100px;
    margin:30px auto;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}

th,td{
    padding:15px;
    text-align:center;
    border-bottom:1px solid #ddd;
}

th{
    background:#d4af37;
    color:white;
}

img{
    width:80px;
    height:80px;
    object-fit:cover;
    border-radius:8px;
}

.btn{
    text-decoration:none;
    color:white;
    padding:8px 15px;
    border-radius:5px;
}

.move{
    background:#d4af37;
}

.remove{
    background:red;
}

.shop{
    background:#111;
    display:inline-block;
    margin-top:20px;
    padding:12px 20px;
}

.empty{
    background:white;
    text-align:center;
    padding:50px;
    font-size:22px;
}

</style>

</head>

<body>

<header>
<h1>Velvet Gems Wishlist</h1>
</header>

<div class="container">

<?php

if(!empty($_SESSION['wishlist'])){

?>

<table>

<tr>
<th>Image</th>
<th>Product</th>
<th>Price</th>
<th>Move to Cart</th>
<th>Remove</th>
</tr>

<?php

foreach($_SESSION['wishlist'] as $key=>$product){

?>

<tr>

<td>
<img src="images/<?php echo $product['image']; ?>">
</td>

<td>
<?php echo $product['name']; ?>
</td>

<td>
$<?php echo $product['price']; ?>
</td>

<td>
<a class="btn move" href="wishlist.php?move=<?php echo $key; ?>">
Move to Cart
</a>
</td>

<td>
<a class="btn remove" href="wishlist.php?remove=<?php echo $key; ?>">
Remove
</a>
</td>

</tr>

<?php

}

?>

</table>

<a href="index.php" class="btn shop">
Continue Shopping
</a>

<?php

}else{

?>

<div class="empty">

<h2>Your Wishlist is Empty</h2>

<br>

<a href="index.php" class="btn shop">
Continue Shopping
</a>

</div>

<?php

}

?>

</div>

</body>
</html>