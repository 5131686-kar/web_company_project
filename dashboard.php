<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard - Technova</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', sans-serif;
}

body{
    height:100vh;
    color:white;
    background:linear-gradient(135deg, #0a1f44, #005bea, #00c6fb);
    background-size:400% 400%;
    animation:gradientMove 10s ease infinite;
}

/* Smooth Gradient Animation */
@keyframes gradientMove{
    0%{background-position:0% 50%;}
    50%{background-position:100% 50%;}
    100%{background-position:0% 50%;}
}

/* NAVBAR */
nav{
    background:rgba(10,31,68,0.9);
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

/* Welcome Section */
.welcome{
    margin-top:140px;
    margin-left:80px;
    animation:fadeIn 2s ease-in-out;
}

.welcome h2{
    font-size:36px;
    margin-bottom:10px;
}

.welcome p{
    font-size:18px;
    margin-bottom:25px;
    opacity:0.9;
}

/* Buttons */
.button-group{
    display:flex;
    gap:20px;
}

.btn{
    padding:10px 20px;
    background:#ffffff;
    color:#0a1f44;
    text-decoration:none;
    border-radius:5px;
    font-weight:bold;
    transition:0.3s;
}

.btn:hover{
    background:#00d4ff;
    color:#0a1f44;
}

/* Animation */
@keyframes fadeIn{
    from{opacity:0; transform:translateY(20px);}
    to{opacity:1; transform:translateY(0);}
}

/* Footer */
footer{
    position:fixed;
    bottom:0;
    width:100%;
    background:rgba(10,31,68,0.9);
    text-align:center;
    padding:15px;
}
</style>
</head>

<body>

<nav>
    <div class="logo">🔷 TECHNOVA</div>
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="index.php">Services</a></li>
        <li><a href="index.php">Projects</a></li>
        <li><a href="contact.php">Contact</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</nav>

<div class="welcome">
    <h2>Welcome, <?php echo $_SESSION['user']; ?> 👋</h2>
    <p>You’ve joined the Talent Community. Thank You.</p>

    <div class="button-group">
        <a href="job.php" class="btn">Back to Job Listings</a>
        <a href="profile.php" class="btn">View Profile</a>
    </div>
</div>

<footer>
    © 2026 Technova Software Company | All Rights Reserved
</footer>

</body>
</html>