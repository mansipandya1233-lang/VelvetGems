<?php
session_start();

$name = $_GET['name'];
$price = $_GET['price'];
$image = $_GET['image'];

$product = array(
    "name" => $name,
    "price" => $price,
    "image" => $image
);

$_SESSION['wishlist'][] = $product;

header("Location: wishlist.php");
exit();

?>