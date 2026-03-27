<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Apply PHP Developer | SkillConnect</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Segoe UI, sans-serif;
}

/* BACKGROUND IMAGE */
body{
    min-height:100vh;
    background:
        linear-gradient(rgba(0,0,0,0.55), rgba(0,0,0,0.55)),
        url("https://images.unsplash.com/photo-1522202176988-66273c2fd55f");
    background-size:cover;
    background-position:center;
    background-attachment:fixed;
}

/* CONTAINER */
.container{
    max-width:900px;
    margin:50px auto;
    padding:20px;
}

/* 🔥 GLASS CARD (BLUR FIXED) */
.card{
    background:rgba(255,255,255,0.25);   /* IMPORTANT */
    backdrop-filter:blur(15px);           /* IMPORTANT */
    -webkit-backdrop-filter:blur(15px);   /* IMPORTANT */
    border-radius:22px;
    padding:30px;
    box-shadow:0 15px 40px rgba(0,0,0,0.3);
    margin-bottom:30px;
    color:#000;
}

/* HEADER */
.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
}

.title{
    font-size:28px;
    font-weight:bold;
    color:#6f42c1;
}

/* STATUS */
.status{
    padding:8px 18px;
    border-radius:25px;
    font-size:14px;
    font-weight:600;
}

.pending{
    background:#fff3cd;
    color:#856404;
}

.applied{
    background:#d1e7dd;
    color:#0f5132;
}

/* JOB INFO */
.info{
    margin-top:20px;
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:15px;
}

.info div{
    background:rgba(255,255,255,0.65);
    padding:14px;
    border-radius:12px;
    color:#333;
}

/* FORM */
h2{
    color:#6f42c1;
    margin-bottom:20px;
}

.group{
    margin-bottom:15px;
}

label{
    display:block;
    margin-bottom:6px;
    font-weight:600;
}

input, textarea{
    width:100%;
    padding:12px;
    border-radius:12px;
    border:1px solid #ccc;
    background:rgba(255,255,255,0.9);
    outline:none;
}

/* BUTTON */
button{
    width:100%;
    padding:14px;
    border:none;
    border-radius:30px;
    background:linear-gradient(135deg,#6f42c1,#0a58ca);
    color:#fff;
    font-size:16px;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    transform:translateY(-3px);
    box-shadow:0 10px 25px rgba(0,0,0,0.3);
}

/* POPUP */
.popup{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.6);
    display:none;
    align-items:center;
    justify-content:center;
}

.popup-box{
    background:#fff;
    padding:30px;
    border-radius:20px;
    width:320px;
    text-align:center;
    animation:zoom 0.4s ease;
}

.popup-box h3{
    color:#28a745;
    margin-bottom:10px;
}

.popup-box button{
    margin-top:15px;
    padding:10px 25px;
    width:auto;
}

@keyframes zoom{
    from{transform:scale(0.6);}
    to{transform:scale(1);}
}

/* RESPONSIVE */
@media(max-width:600px){
    .header{
        flex-direction:column;
        align-items:flex-start;
        gap:10px;
    }
}
</style>
</head>

<body>

<div class="container">

<!-- JOB DETAILS -->
<div class="card">
    <div class="header">
        <div class="title">PHP Developer</div>
        <div id="status" class="status pending">Pending</div>
    </div>

    <div class="info">
        <div>🛠 Skills: PHP, MySQL, Laravel</div>
        <div>💼 Experience: 1–4 Years</div>
        <div>💰 Salary: ₹45,000 / month</div>
        <div>📍 Work Mode: Hybrid</div>
        <div>🕒 Job Type: Freelance</div>
    </div>
</div>

<!-- APPLY FORM -->
<div class="card">
    <h2>Apply for PHP Developer</h2>

    <form onsubmit="applyJob(event)">
        <div class="group">
            <label>Full Name</label>
            <input type="text" required>
        </div>

        <div class="group">
            <label>Email Address</label>
            <input type="email" required>
        </div>

        <div class="group">
            <label>GitHub / Portfolio Link</label>
            <input type="url">
        </div>

        <div class="group">
            <label>Why should we hire you?</label>
            <textarea rows="4"></textarea>
        </div>

        <button>Apply Now</button>
    </form>
</div>

</div>

<!-- POPUP -->
<div class="popup" id="popup">
    <div class="popup-box">
        <h3>✅ Your application sent successfully....</h3>
       
        <button onclick="closePopup()">OK</button>
    </div>
</div>

<script>
function applyJob(event){
    event.preventDefault();

    const status = document.getElementById("status");
    status.classList.remove("pending");
    status.classList.add("applied");
    status.innerText = "Applied";

    document.getElementById("popup").style.display = "flex";
}

function closePopup(){
    document.getElementById("popup").style.display = "none";
}
</script>

</body>
</html>
