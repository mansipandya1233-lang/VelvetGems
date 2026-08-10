<?php

if(isset($_POST['send']))
{
    echo "<script>
    alert('Thank you for contacting Velvet Gems! We will get back to you soon.');
    window.location='contact.php';
    </script>";
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Contact Us - Velvet Gems</title>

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
    max-width:1000px;
    margin:40px auto;
    display:flex;
    gap:30px;
    flex-wrap:wrap;
}

.contact-info,
.contact-form{
    flex:1;
    min-width:300px;
    background:white;
    padding:25px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}

h2{
    color:#d4af37;
    margin-bottom:20px;
}

p{
    margin-bottom:15px;
    line-height:1.7;
}

label{
    display:block;
    margin-top:15px;
    margin-bottom:5px;
    font-weight:bold;
}

input,
textarea{
    width:100%;
    padding:10px;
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
    margin-top:20px;
    background:#d4af37;
    color:white;
    border:none;
    border-radius:5px;
    cursor:pointer;
    font-size:16px;
}

button:hover{
    background:#b9962d;
}

.home-btn{
    display:inline-block;
    margin-top:20px;
    padding:10px 18px;
    background:#111;
    color:white;
    text-decoration:none;
    border-radius:5px;
}

footer{
    background:#111;
    color:white;
    text-align:center;
    padding:15px;
    margin-top:40px;
}

</style>

</head>

<body>

<header>

<h1>Velvet Gems</h1>
<p>Contact Us</p>

</header>

<div class="container">

<div class="contact-info">

<h2>Get In Touch</h2>

<p><strong>Address:</strong><br>
Ahmedabad, Gujarat, India</p>

<p><strong>Phone:</strong><br>
+91 98765 43210</p>

<p><strong>Email:</strong><br>
support@velvetgems.com</p>

<p><strong>Business Hours:</strong><br>
Monday - Saturday<br>
10:00 AM - 7:00 PM</p>

<a href="index.php" class="home-btn">
← Back to Home
</a>

</div>

<div class="contact-form">

<h2>Send Us a Message</h2>

<form method="post">

<label>Full Name</label>
<input type="text" name="name" required>

<label>Email Address</label>
<input type="email" name="email" required>

<label>Subject</label>
<input type="text" name="subject" required>

<label>Message</label>
<textarea name="message" rows="5" required></textarea>

<button type="submit" name="send">
Send Message
</button>

</form>

</div>

</div>

<footer>

<p>&copy; 2026 Velvet Gems. All Rights Reserved.</p>

</footer>

</body>

</html>