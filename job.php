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
<title>Browse Jobs - Technova</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Segoe UI',sans-serif;
}

body{
color:white;
background:
linear-gradient(rgba(0,0,0,0.65),rgba(0,0,0,0.65)),
url("https://images.unsplash.com/photo-1521737604893-d14cc237f11d");
background-size:cover;
background-position:center;
min-height:100vh;
}

/* HEADER (Same as Dashboard) */

nav{
background:#0a2c54;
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

/* HERO */

.hero{
text-align:center;
margin-top:80px;
}

.hero h1{
font-size:48px;
font-weight:700;
}

.hero span{
color:#f4c542;
}

.hero p{
margin-top:10px;
opacity:0.9;
}

/* SEARCH BAR */

.search-box{
display:flex;
justify-content:center;
margin-top:30px;
}

.search-box input{
width:600px;
padding:15px;
border-radius:30px;
border:none;
outline:none;
font-size:16px;
}

/* JOB CARDS */

.jobs{
margin-top:60px;
display:flex;
justify-content:center;
gap:30px;
flex-wrap:wrap;
padding-bottom:80px;
}

.card{
width:270px;
padding:25px;
border-radius:15px;
background:rgba(255,255,255,0.15);
backdrop-filter:blur(12px);
box-shadow:0 8px 25px rgba(0,0,0,0.4);
transition:0.3s;
}

.card:hover{
transform:translateY(-10px);
}

.tag{
display:inline-block;
background:#f4c542;
color:black;
font-size:12px;
padding:4px 10px;
border-radius:15px;
margin-bottom:10px;
}

.open{
float:right;
background:#2ecc71;
padding:3px 10px;
border-radius:10px;
font-size:12px;
}

.card h3{
margin-top:10px;
}

.card p{
font-size:14px;
margin:10px 0;
opacity:0.9;
}

.apply{
margin-top:15px;
padding:10px 20px;
border:none;
background:#f4c542;
color:black;
border-radius:20px;
cursor:pointer;
font-weight:bold;
}

/* FOOTER (Same as Dashboard) */

footer{
background:#0a2c54;
text-align:center;
padding:15px;
color:white;
}

</style>
</head>

<body>

<!-- HEADER -->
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


<!-- TITLE -->
<div class="hero">

<h1>Find <span>your job</span></h1>
<p>Find projects that match your skills</p>

<div class="search-box">
<input type="text" placeholder="Search by job or skill...">
</div>

</div>


<!-- JOB CARDS -->
<div class="jobs">

<div class="card">
<span class="tag">Frontend</span>
<span class="open">Open</span>

<h3>Frontend Developer</h3>
<p>TechWave Solutions</p>
<p>Build modern UI using HTML, CSS, JavaScript.</p>

<a href="front.php" class="apply">Apply Now</a>
    </div>




<div class="card">
<span class="tag">Design</span>
<span class="open">Open</span>

<h3>UI / UX Designer</h3>
<p>Creative Studio</p>
<p>Design engaging interfaces for web & mobile apps.</p>

<a href="uiux.php" class="apply">Apply Now</a>
</div>


<div class="card">
<span class="tag">Backend</span>
<span class="open">Open</span>

<h3>PHP Developer</h3>
<p>WebCore Pvt Ltd</p>
<p>Develop backend APIs and manage databases.</p>

<a href="phdev.php" class="apply">Apply Now</a>
</div>


<div class="card">
<span class="tag">Mobile</span>
<span class="open">Open</span>

<h3>Android Developer</h3>
<p>AppWorks</p>
<p>Build Android applications with smooth UI.</p>

<a href="andro.php" class="apply">Apply Now</a>
</div>




<!-- FOOTER -->
<footer>
© 2026 Technova Software Company | All Rights Reserved
</footer>

</body>
</html>