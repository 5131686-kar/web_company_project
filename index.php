<?php
$company = "Technova Solution";
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo $company; ?></title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family: 'Segoe UI', sans-serif;
            scroll-behavior:smooth;
        }

        body{
            background:#f4f6f9;
        }

        /* NAVBAR */
        nav{
            background:#0a1f44;
            padding:15px 60px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            position:sticky;
            top:0;
            z-index:1000;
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
            transition:0.3s;
        }

        nav ul li a:hover{
            color:#00d4ff;
        }

        section{
            padding:80px 40px;
            text-align:center;
        }

        h1,h2{
            margin-bottom:20px;
        }

        .hero{
    height:100vh;
    color:white;
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
    text-align:center;
    position:relative;
    overflow:hidden;
}

/* Background Slider */
.hero::before{
    content:"";
    position:absolute;
    width:100%;
    height:100%;
    background-size:cover;
    background-position:center;
    animation:slider 18s infinite;
    z-index:-1;
    filter:brightness(60%);
}

@keyframes slider{
    0%{background-image:url('https://images.unsplash.com/photo-1498050108023-c5249f4df085');}
    33%{background-image:url('https://images.unsplash.com/photo-1518770660439-4636190af475');}
    66%{background-image:url('https://images.unsplash.com/photo-1550751827-4bd374c3f58b');}
    100%{background-image:url('https://images.unsplash.com/photo-1498050108023-c5249f4df085');}
}

/* Highlights */
.highlights{
    display:flex;
    gap:60px;
    margin-top:50px;
}

.highlight-box{
    text-align:center;
}

.highlight-box h2{
    font-size:36px;
    color:#00d4ff;
}

.highlight-box p{
    font-size:14px;
    margin-top:5px;
}

/* Background Zoom Animation */
@keyframes slider{
    0%{background-image:url('https://images.unsplash.com/photo-1498050108023-c5249f4df085');}
    33%{background-image:url('https://images.unsplash.com/photo-1518770660439-4636190af475');}
    66%{background-image:url('https://images.unsplash.com/photo-1515879218367-8466d910aaa4');}
    100%{background-image:url('https://images.unsplash.com/photo-1498050108023-c5249f4df085');}
}
/* Highlights Section */
.highlights{
    display:flex;
    margin-top:40px;
    gap:50px;
}

.highlight-box{
    text-align:center;
}

.highlight-box h2{
    font-size:32px;
    color:#00d4ff;
}

.highlight-box p{
    font-size:14px;
}
        .hero h1{
            font-size:45px;
            animation:slideDown 1.5s ease-in-out;
        }

        .hero p{
            max-width:700px;
            margin:20px auto;
            animation:fadeIn 3s ease-in-out;
        }

        .btn{
            padding:12px 25px;
            border:none;
            border-radius:5px;
            background:#00d4ff;
            color:#0a1f44;
            font-weight:bold;
            cursor:pointer;
            transition:0.3s;
        }

        .btn:hover{
            background:white;
        }

        /* SERVICES */
        .container{
            display:flex;
            justify-content:center;
            flex-wrap:wrap;
        }

        .card{
            background:white;
            width:280px;
            margin:15px;
            padding:20px;
            border-radius:10px;
            box-shadow:0 6px 15px rgba(0,0,0,0.1);
            transition:0.4s;
            animation:fadeUp 1.5s ease;
        }

        .card:hover{
            transform:translateY(-10px);
        }

        .card img{
            width:60px;
            margin-bottom:15px;
        }

        /* PROJECT IMAGES */
        .project-img{
            width:100%;
            border-radius:8px;
            margin-bottom:15px;
        }

        /* CONTACT */
        form{
            max-width:400px;
            margin:auto;
        }

        input, textarea{
            width:100%;
            padding:10px;
            margin:10px 0;
            border-radius:5px;
            border:1px solid #ccc;
        }

        footer{
            background:#0a1f44;
            color:white;
            padding:20px;
        }

        /* ANIMATIONS */
        @keyframes fadeIn{
            from{opacity:0;}
            to{opacity:1;}
        }

        @keyframes slideDown{
            from{transform:translateY(-50px); opacity:0;}
            to{transform:translateY(0); opacity:1;}
        }

        @keyframes fadeUp{
            from{transform:translateY(50px); opacity:0;}
            to{transform:translateY(0); opacity:1;}
        }

    </style>
</head>

<body>

<!-- NAVBAR -->
<nav>
    <div class="logo">🔷 TECHNOVA</div>
    <ul>
        <li><a href="#home">Home</a></li>
        <li><a href="#services">Services</a></li>
        <li><a href="#projects">Projects</a></li>
        <li><a href="contact.php">Contact</a></li>
        <li><a href="login.php">login</a></li>
        <li><a href="reg.php">Registration</a></li>


    </ul>
</nav>

<!-- HERO -->
<section class="hero" id="home">
    <h1>Innovative IT Solutions for Digital Growth</h1>
    <p><?php echo $company; ?> delivers modern web, mobile, and cloud-based software solutions to empower businesses worldwide.</p>
   

    <!-- Highlights -->
    <div class="highlights">
        <div class="highlight-box">
            <h2><span class="counter" data-target="5">0</span>+</h2>
            <p>Years of Experience</p>
        </div>

        <div class="highlight-box">
            <h2><span class="counter" data-target="100">0</span>+</h2>
            <p>Projects Completed</p>
        </div>

        <div class="highlight-box">
            <h2><span class="counter" data-target="50">0</span>+</h2>
            <p>Happy Clients</p>
        </div>
    </div>
</section>

<!-- SERVICES -->
<section id="services">
    <h2>Our IT Services</h2>
    <div class="container">
        <div class="card">
            <img src="https://cdn-icons-png.flaticon.com/512/2721/2721291.png">
            <h3>Web Development</h3>
            <p>Modern and responsive website development.</p>
        </div>
        <div class="card">
            <img src="https://cdn-icons-png.flaticon.com/512/888/888857.png">
            <h3>Mobile Apps</h3>
            <p>Android & iOS application solutions.</p>
        </div>
        <div class="card">
            <img src="https://cdn-icons-png.flaticon.com/512/4144/4144729.png">
            <h3>Cloud Solutions</h3>
            <p>Secure and scalable cloud infrastructure.</p>
        </div>
    </div>
</section>

<!-- PROJECTS -->
<section id="projects">
    <h2>Our Projects</h2>
    <div class="container">
        <div class="card">
            <img class="project-img" src="https://images.unsplash.com/photo-1498050108023-c5249f4df085">
            <h3>E-Commerce Platform</h3>
            <p>Online shopping system with payment integration.</p>
        </div>
        <div class="card">
            <img class="project-img" src="https://images.unsplash.com/photo-1551288049-bebda4e38f71">
            <h3>Hospital Management</h3>
            <p>Healthcare system with patient tracking.</p>
        </div>
    </div>
</section>
<script>
const counters = document.querySelectorAll('.counter');

counters.forEach(counter => {
    counter.innerText = '0';

    const updateCounter = () => {
        const target = +counter.getAttribute('data-target');
        const current = +counter.innerText;

        const increment = target / 100;

        if(current < target){
            counter.innerText = Math.ceil(current + increment);
            setTimeout(updateCounter, 20);
        } else {
            counter.innerText = target;
        }
    };

    updateCounter();
});
</script>


    <?php
    if($_SERVER["REQUEST_METHOD"]=="POST"){
        echo "<p style='color:green;margin-top:20px;'>Thank you! We will contact you soon.</p>";
    }
    ?>
</section>

<footer>
    © <?php echo date("Y"); ?> <?php echo $company; ?> | All Rights Reserved
</footer>

</body>
</html> in home page add 3 highlights- years of experiance,100+project+,50+happy clients.this is home page code add animation in background images