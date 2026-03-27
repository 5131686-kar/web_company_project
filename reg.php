<?php
session_start();
$conn = mysqli_connect("localhost","root","","con_db");

if(isset($_POST['register'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if($password != $confirm_password){
        echo "<script>alert('Passwords do not match!');</script>";
    }
    else{

        $check = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");

        if(mysqli_num_rows($check) > 0){
            echo "<script>alert('Email Already Registered!');</script>";
        } 
        else {

            $sql = "INSERT INTO users(name,email,password)
                    VALUES('$name','$email','$password')";

            if(mysqli_query($conn,$sql)){
                echo "<script>
                        alert('Registration Successful!');
                        window.location.href='index.php';
                      </script>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Registration - Technova</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', sans-serif;
}

body{
    background:#f4f6f9;
}

/* SAME NAVBAR */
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

/* REGISTRATION SECTION */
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
body{
    background:linear-gradient(rgba(0,0,0,0.8),rgba(0,0,0,0.8)),
    url('https://images.unsplash.com/photo-1519389950473-47ba0277781c');
    background-size:cover;
    background-position:center;
    background-attachment:fixed;
    min-height:100vh;
    display:flex;
    flex-direction:column;
}

/* SAME FOOTER */
footer{
    background:#0a1f44;
    color:white;
    text-align:center;
    padding:20px;
}
</style>
</head>

<body>

<!-- SAME HEADER -->
<nav>
    <div class="logo">🔷 TECHNOVA</div>
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="index.php#services">Services</a></li>
        <li><a href="index.php#projects">Projects</a></li>
        <li><a href="contact.php">Contact</a></li>
        <li><a href="login.php">Login</a></li>
        <li><a href="reg.php">Register</a></li>

    </ul>
</nav>

<section class="register-section">
    <div class="register-box">
        <h2>Create Account</h2>
        <form method="post">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="password" name="confirm_password" placeholder="Verify Password" required>
            <button type="submit" name="register">Register</button>
        </form>
    </div>
</section>

<footer>
    © <?php echo date("Y"); ?> Technova Solution | All Rights Reserved
</footer>

</body>
</html>