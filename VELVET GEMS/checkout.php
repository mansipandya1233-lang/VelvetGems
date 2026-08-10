<?php
session_start();

if(isset($_POST['place_order']))
{
    unset($_SESSION['cart']);

    echo "<script>
    alert('🎉 Thank You! Your order has been placed successfully.');
    window.location='index.php';
    </script>";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Checkout - Velvet Gems</title>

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
    width:450px;
    background:white;
    margin:40px auto;
    padding:30px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.2);
}

h2{
    text-align:center;
    margin-bottom:25px;
}

label{
    display:block;
    margin-top:15px;
    font-weight:bold;
}

input,
textarea,
select{
    width:100%;
    padding:10px;
    margin-top:6px;
    border:1px solid #ccc;
    border-radius:5px;
    font-size:15px;
}

textarea{
    resize:none;
}

button{
    width:100%;
    padding:12px;
    margin-top:25px;
    background:#d4af37;
    color:white;
    border:none;
    border-radius:5px;
    font-size:17px;
    cursor:pointer;
}

button:hover{
    background:#b9972d;
}

.back{
    display:block;
    text-align:center;
    margin-top:20px;
    text-decoration:none;
    color:#111;
    font-weight:bold;
}

</style>

</head>

<body>

<header>

<h1>Velvet Gems</h1>

</header>

<div class="container">

<h2>Checkout</h2>

<form method="post">

<label>Full Name</label>
<input type="text" name="name" required>

<label>Mobile Number</label>
<input type="tel" name="mobile" pattern="[0-9]{10}" required>

<label>Email Address</label>
<input type="email" name="email" required>

<label>Delivery Address</label>
<textarea name="address" rows="4" required></textarea>

<label>City</label>
<input type="text" name="city" required>

<label>State</label>
<input type="text" name="state" required>

<label>PIN Code</label>
<input type="text" name="pincode" pattern="[0-9]{6}" required>

<label>Payment Method</label>

<select name="payment" required>
<option value="">Select Payment Method</option>
<option>Cash on Delivery</option>
<option>UPI</option>
<option>Credit / Debit Card</option>
</select>

<button type="submit" name="place_order">
Place Order
</button>

</form>

<a href="cart.php" class="back">
← Back to Cart
</a>

</div>

</body>

</html>