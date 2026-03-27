<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Apply Frontend Developer</title>

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Segoe UI,sans-serif;}
body{background:linear-gradient(135deg,#f8f9ff,#eef1ff);}
.container{max-width:900px;margin:50px auto;padding:20px;}

.card{
    background:#fff;
    padding:30px;
    border-radius:20px;
    box-shadow:0 15px 40px rgba(0,0,0,0.1);
    margin-bottom:30px;
}

.header{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;}
.title{font-size:28px;font-weight:bold;color:#0a58ca;}

.status{padding:8px 18px;border-radius:25px;font-weight:600;font-size:14px;}
.pending{background:#fff4d6;color:#9a6b00;}
.applied{background:#e6f7f0;color:#0f6d4f;}

.info{margin-top:20px;display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:15px;}
.info div{background:#f6f7ff;padding:14px;border-radius:12px;}

h2{color:#0a58ca;margin-bottom:20px;}

.group{margin-bottom:15px;}
label{display:block;margin-bottom:6px;font-weight:600;}
input,textarea{
    width:100%;padding:12px;border-radius:12px;border:1px solid #ccc;
}

button{
    width:100%;padding:14px;border:none;border-radius:30px;
    background:linear-gradient(135deg,#0a58ca,#6f42c1);
    color:#fff;font-size:16px;font-weight:bold;cursor:pointer;
}

.popup{
    position:fixed;top:0;left:0;width:100%;height:100%;
    background:rgba(0,0,0,0.5);display:none;align-items:center;justify-content:center;
}
.popup-box{
    background:#fff;padding:30px;border-radius:20px;text-align:center;width:300px;
}
.popup-box h3{color:#28a745;}
.popup-box button{margin-top:15px;padding:10px 20px;border:none;border-radius:20px;background:#0a58ca;color:#fff;}
</style>
</head>

<body>
<div class="container">

<div class="card">
    <div class="header">
        <div class="title">Frontend Developer</div>
        <div id="status" class="status pending">Pending</div>
    </div>

    <div class="info">
        <div>🛠 Skills: HTML, CSS, JavaScript</div>
        <div>💼 Experience: 1–3 Years</div>
        <div>💰 Salary: ₹40,000 / month</div>
        <div>📍 Mode: Remote</div>
    </div>
</div>

<div class="card">
<h2>Apply for Frontend Developer</h2>
<form onsubmit="applyJob(event)">
    <div class="group">
        <label>Name</label>
        <input required>
    </div>
    <div class="group">
        <label>Email</label>
        <input type="email" required>
    </div>
    <div class="group">
        <label>Portfolio / GitHub</label>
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

<div class="popup" id="popup">
<div class="popup-box">
    <h3>✅ Application Submitted</h3>
    <p>Your application was successfully applied.</p>
    <button onclick="closePopup()">OK</button>
</div>
</div>

<script>
function applyJob(e){
    e.preventDefault();
    let s=document.getElementById("status");
    s.classList.remove("pending");
    s.classList.add("applied");
    s.innerText="Applied";
    document.getElementById("popup").style.display="flex";
}
function closePopup(){
    document.getElementById("popup").style.display="none";
}
</script>
</body>
</html>
