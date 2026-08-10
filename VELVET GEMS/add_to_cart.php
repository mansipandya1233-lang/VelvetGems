<?php

session_start();

if(isset($_GET['name']) && isset($_GET['price']) && isset($_GET['image']))
{

    $product = array(
        "name" => $_GET['name'],
        "price" => $_GET['price'],
        "image" => $_GET['image']
    );


    $_SESSION['cart'][] = $product;

    header("location:cart.php");

}

?>