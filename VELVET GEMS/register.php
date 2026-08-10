<?php
include("db_connect.php");

if(isset($_POST['register']))
{
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if($password != $confirm_password)
    {
        echo "<script>alert('Passwords do not match!');</script>";
    }
    else
    {
        $check = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");

        if(mysqli_num_rows($check) > 0)
        {
            echo "<script>alert('Email already registered!');</script>";
        }
        else
        {
            $insert = mysqli_query($conn,"INSERT INTO users(fullname,email,password) VALUES('$fullname','$email','$password')");

            if($insert)
            {
                echo "<script>
                alert('Registration Successful!');
                window.location='login.php';
                </script>";
            }
            else
            {
                echo "<script>alert('Registration Failed!');</script>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Register - Velvet Gems</title>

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
padding:20px;
text-align:center;
}

.container{
display:flex;
justify-content:center;
align-items:center;
height:85vh;
}

.box{
background:white;
padding:30px;
width:400px;
border-radius:10px;
box-shadow:0 0 10px rgba(0,0,0,0.2);
}

.box h2{
text-align:center;
margin-bottom:20px;
}

input{
width:100%;
padding:10px;
margin:10px 0;
border:1px solid #ccc;
border-radius:5px;
}

button{
width:100%;
padding:10px;
background:#d4af37;
color:white;
border:none;
border-radius:5px;
cursor:pointer;
font-size:16px;
}

button:hover{
background:#b9972d;
}

a{
text-decoration:none;
}

</style>

</head>

<body>

<header>
<h1>Velvet Gems</h1>
</header>

<div class="container">

<div class="box">

<h2>Create Account</h2>

<form method="post">

<input type="text" name="fullname" placeholder="Full Name" required>

<input type="email" name="email" placeholder="Email Address" required>

<input type="password" name="password" placeholder="Password" required>

<input type="password" name="confirm_password" placeholder="Confirm Password" required>

<button type="submit" name="register">Register</button>

</form>

<br>

<p align="center">
Already have an account?
<a href="login.php">Login</a>
</p>

</div>

</div>

</body>
</html>