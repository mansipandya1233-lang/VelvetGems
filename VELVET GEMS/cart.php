<?php
session_start();

// Remove item
if(isset($_GET['remove'])){
    $id = $_GET['remove'];
    unset($_SESSION['cart'][$id]);
    $_SESSION['cart'] = array_values($_SESSION['cart']);
}

$total = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Shopping Cart - Velvet Gems</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, sans-serif;
}

body{
    background:#f5f5f5;
}

header{
    background:#111;
    color:#fff;
    padding:20px;
    text-align:center;
}

.container{
    width:90%;
    max-width:1100px;
    margin:30px auto;
}

table{
    width:100%;
    border-collapse:collapse;
    background:#fff;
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

td img{
    width:80px;
    height:80px;
    object-fit:cover;
    border-radius:8px;
}

.total-box{
    margin-top:20px;
    text-align:right;
    font-size:22px;
    font-weight:bold;
}

.buttons{
    margin-top:30px;
    display:flex;
    justify-content:space-between;
}

.btn{
    text-decoration:none;
    color:white;
    padding:12px 22px;
    border-radius:5px;
}

.shop{
    background:#111;
}

.checkout{
    background:#d4af37;
}

.remove{
    background:red;
    color:white;
    padding:8px 12px;
    text-decoration:none;
    border-radius:5px;
}

.empty{
    text-align:center;
    background:white;
    padding:50px;
    font-size:22px;
}

</style>

</head>

<body>

<header>
<h1>Velvet Gems Shopping Cart</h1>
</header>

<div class="container">

<?php

if(!empty($_SESSION['cart'])){

?>

<table>

<tr>
<th>Image</th>
<th>Product</th>
<th>Price</th>
<th>Remove</th>
</tr>

<?php

foreach($_SESSION['cart'] as $key=>$product){

$total += $product['price'];

?>

<tr>

<td>
<img src="images/<?php echo $product['image']; ?>">
</td>

<td>
<?php echo $product['name']; ?>
</td>

<td>
₹<?php echo $product['price']; ?>
</td>

<td>
<a class="remove" href="cart.php?remove=<?php echo $key; ?>">
Remove
</a>
</td>

</tr>

<?php
}
?>

</table>

<div class="total-box">
Total : ₹<?php echo $total; ?>
</div>

<div class="buttons">

<a href="index.php" class="btn shop">
Continue Shopping
</a>

<a href="checkout.php" class="btn checkout">
Checkout
</a>

</div>

<?php

}else{

?>

<div class="empty">

<h2>Your Cart is Empty</h2>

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