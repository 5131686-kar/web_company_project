<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Apply UI/UX Designer | SkillConnect</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:"Segoe UI", sans-serif;
}

/* BODY WITH DESIGNER BACKGROUND */
body{
    min-height:100vh;
    background:
        linear-gradient(rgba(0,0,0,0.55), rgba(0,0,0,0.55)),
        url("https://images.unsplash.com/photo-1587614382346-ac1c1b4b7c1b");
    background-size:cover;
    background-position:center;
    background-attachment:fixed;
}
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

/* GLASS CARD (JOB + FORM) */
.job-card,
.form-card{
    background:rgba(255,255,255,0.25);
    backdrop-filter:blur(15px);
    -webkit-backdrop-filter:blur(15px);
    border-radius:22px;
    padding:30px;
    box-shadow:0 15px 40px rgba(0,0,0,0.25);
    margin-bottom:30px;
    color:#000;
}

/* HEADER */
.job-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
}

.job-title{
    font-size:28px;
    font-weight:bold;
    color:#4a3aff;
}

/* STATUS */
.status{
    padding:8px 18px;
    border-radius:25px;
    font-size:14px;
    font-weight:600;
}

.pending{
    background:#fff4d6;
    color:#9a6b00;
}

.applied{
    background:#e6f7f0;
    color:#0f6d4f;
}

/* JOB INFO */
.job-info{
    margin-top:20px;
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:15px;
}

.job-info div{
    background:rgba(255,255,255,0.6);
    padding:14px;
    border-radius:12px;
    font-size:14px;
}

/* FORM */
.form-card h2{
    color:#4a3aff;
    margin-bottom:20px;
}

.form-group{
    margin-bottom:16px;
}

.form-group label{
    display:block;
    margin-bottom:6px;
    font-weight:600;
}

.form-group input,
.form-group textarea{
    width:100%;
    padding:12px;
    border-radius:12px;
    border:1px solid #ccc;
    background:rgba(255,255,255,0.85);
    outline:none;
}

/* BUTTON */
.apply-btn{
    width:100%;
    padding:14px;
    border:none;
    border-radius:30px;
    background:linear-gradient(135deg,#4a3aff,#6f42c1);
    color:#fff;
    font-size:16px;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}

.apply-btn:hover{
    transform:scale(1.05);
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
    text-align:center;
    width:320px;
    animation:zoom 0.4s ease;
}

.popup-box h3{
    color:#28a745;
    margin-bottom:10px;
}

.popup-box button{
    margin-top:15px;
    padding:10px 25px;
    border:none;
    border-radius:20px;
    background:#4a3aff;
    color:#fff;
    cursor:pointer;
}

/* ANIMATION */
@keyframes zoom{
    from{transform:scale(0.6);}
    to{transform:scale(1);}
}

/* RESPONSIVE */
@media(max-width:600px){
    .job-header{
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
<div class="job-card">
    <div class="job-header">
        <div class="job-title">UI / UX Designer</div>
        <div id="status" class="status pending">Pending</div>
    </div>

    <div class="job-info">
        <div>🎨 Role: UI / UX Designer</div>
        <div>💼 Experience: 0–2 Years</div>
        <div>💰 Stipend: ₹30,000 / month</div>
        <div>📍 Mode: Remote</div>
        <div>🛠 Tools: Figma, Adobe XD</div>
    </div>
</div>

<!-- APPLY FORM -->
<div class="form-card">
    <h2>Apply for UI/UX Designer</h2>

    <form onsubmit="applyJob(event)">
        <div class="form-group">
            <label>Full Name</label>
            <input type="text" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" required>
        </div>

        <div class="form-group">
            <label>Portfolio Link</label>
            <input type="url">
        </div>

        <div class="form-group">
            <label>Why should we hire you?</label>
            <textarea rows="4"></textarea>
        </div>

        <button class="apply-btn">Apply Now</button>
    </form>
</div>

</div>

<!-- POPUP -->
<div class="popup" id="popup">
    <div class="popup-box">
        <h3>✅  Your application sent successfully....</h3>
     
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
