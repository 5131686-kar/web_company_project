<?php
session_start();

$conn = mysqli_connect("localhost","root","","con_db");

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $check = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($check) > 0){

        $row = mysqli_fetch_assoc($check);

        if($password == $row['password']){

            $_SESSION['user'] = $row['name'];

            echo "<script>
                    alert('Login Successful!');
                    window.location.href='dashboard.php';
                  </script>";

        } else {
            echo "<script>alert('Invalid Password!');</script>";
        }

    } else {
        echo "<script>alert('Email Not Registered!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login - Technova</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
/* ✅ SAME CSS (NO CHANGES) */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', sans-serif;
}

body{
    background:linear-gradient(rgba(13,42,82,0.85),rgba(13,42,82,0.85)),
    url('https://images.unsplash.com/photo-1515879218367-8466d910aaa4');
    background-size:cover;
    background-position:center;
    background-attachment:fixed;
    min-height:100vh;
    display:flex;
    flex-direction:column;
}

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

.register-section{
    padding:100px 20px;
    text-align:center;
}

.register-box{
    background:white;
    width:380px;
    margin:auto;
    padding:40px;
    border-radius:10px;
    box-shadow:0 6px 15px rgba(0,0,0,0.1);
}

.register-box h2{
    margin-bottom:20px;
    color:#0a1f44;
}

input{
    width:100%;
    padding:10px;
    margin:10px 0;
    border-radius:5px;
    border:1px solid #ccc;
}

button{
    width:100%;
    padding:12px;
    background:#00d4ff;
    border:none;
    border-radius:5px;
    font-weight:bold;
    cursor:pointer;
}

button:hover{
    background:#0a1f44;
    color:white;
}

footer{
            background:#0a1f44;
            color:white;
            padding:20px;
            text-align: center;
        }
</style>
</head>

<body>

<!-- SAME HEADER -->
<nav>
    <div class="logo">🔷 TECHNOVA</div>
    <ul>
         <li><a href="index.php">Home</a></li>
        <li><a href="index.php">Services</a></li>
        <li><a href="index.php">Projects</a></li>
        <li><a href="contact.php">Contact</a></li>
        <li><a href="login.php">login</a></li>
        <li><a href="reg.php">Registration</a></li>
    </ul>
</nav>

<section class="register-section">
    <div class="register-box">
        <h2>Login Account</h2>
        <form method="POST">
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">Login</button>
        </form>
    </div>
</section>

<footer>
    © <?php echo date("Y"); ?> Technova Solution | All Rights Reserved
</footer>

</body>
</html>