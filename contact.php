<?php
$company = "Technova Solution";

if(isset($_POST['submit'])){
    if(empty($_POST['name']) || empty($_POST['email']) || empty($_POST['phone']) || empty($_POST['message'])){
        echo "<script>alert('Please fill all details!');</script>";
    } else {
        echo "<script>alert('Message Sent Successfully!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Contact Us - <?php echo $company; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Segoe UI', sans-serif;
        }

        body{
            min-height:100vh;
            background:linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
            url('https://images.unsplash.com/photo-1521737604893-d14cc237f11d');
            background-size:cover;
            background-position:center;
            background-attachment:fixed;
        }

        /* HEADER */
        nav{
            background:#0a1f44;
            padding:15px 60px;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .logo{
            font-size:22px;
            font-weight:bold;
            color:#00d4ff;
        }

        nav ul{
            list-style:none;
            display:flex;
        }

        nav ul li{
            margin-left:25px;
        }

        nav ul li a{
            color:white;
            text-decoration:none;
        }

        nav ul li a:hover{
            color:#00d4ff;
        }

        /* CENTER CONTAINER */
        .contact-wrapper{
            display:flex;
            justify-content:center;
            align-items:center;
            min-height:80vh;
            padding:40px;
        }

        .contact-box{
            width:100%;
            max-width:500px;
            padding:40px;
            border-radius:15px;
            backdrop-filter:blur(15px);
            background:rgba(255,255,255,0.1);
            box-shadow:0 8px 30px rgba(0,0,0,0.4);
            color:white;
            text-align:center;
        }

        .contact-box h2{
            margin-bottom:20px;
        }

        input, textarea{
            width:100%;
            padding:12px;
            margin:10px 0;
            border:none;
            border-radius:8px;
            outline:none;
        }

        .btn{
            width:100%;
            padding:12px;
            border:none;
            border-radius:8px;
            background:#00d4ff;
            font-weight:bold;
            cursor:pointer;
            transition:0.3s;
        }

        .btn:hover{
            background:white;
        }

        footer{
            background:#0a1f44;
            color:white;
            text-align:center;
            padding:20px;
        }

    </style>
</head>

<body>

<!-- HEADER -->
<nav>
    <div class="logo">🔷 TECHNOVA</div>
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="index.php#services">Services</a></li>
        <li><a href="index.php#projects">Projects</a></li>
        <li><a href="contact.php">Contact</a></li>
        <li><a href="login.php">Login</a></li>
        <li><a href="reg.php">Registration</a></li>
    </ul>
</nav>

<!-- CONTACT FORM CENTER -->
<div class="contact-wrapper">
    <div class="contact-box">
        <h2>Contact Us</h2>
<form action="c.php" method="POST">

    <input type="text" name="name" placeholder="Your Name" required>

    <input type="email" name="email" placeholder="Your Email" required>

    <input type="tel" name="phone" placeholder="Phone Number" 
           pattern="[0-9]{10}" required>

    <textarea name="message" rows="4" placeholder="Your Message" required></textarea>

    <button type="submit" name="submit" class="btn">Submit</button>

</form>


    </div>
</div>

<!-- FOOTER -->
<footer>
    © <?php echo date("Y"); ?> <?php echo $company; ?> | All Rights Reserved
</footer>

</body>
</html>