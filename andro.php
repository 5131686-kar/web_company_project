<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Apply Android Developer | SkillConnect</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Segoe UI, sans-serif;
}

/* BACKGROUND */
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

/* GLASS CARD */
.card{
    background:rgba(255,255,255,0.25);
    backdrop-filter:blur(15px);
    -webkit-backdrop-filter:blur(15px);
    padding:30px;
    border-radius:22px;
    box-shadow:0 15px 40px rgba(0,0,0,0.3);
    margin-bottom:30px;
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
    color:#198754;
}

/* STATUS */
.status{
    padding:8px 18px;
    border-radius:25px;
    font-size:14px;
    font-weight:600;
}

.pending{ background:#fff3cd; color:#856404; }
.applied{ background:#d1e7dd; color:#0f5132; }

/* JOB INFO */
.info{
    margin-top:20px;
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:15px;
}

.info div{
    background:rgba(255,255,255,0.6);
    padding:14px;
    border-radius:12px;
}

/* FORM */
h2{ color:#198754; margin-bottom:20px; }

.group{ margin-bottom:15px; }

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
}

input[type="file"]{
    background:#fff;
}

button{
    width:100%;
    padding:14px;
    border:none;
    border-radius:30px;
    background:linear-gradient(135deg,#198754,#20c997);
    color:#fff;
    font-size:16px;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    transform:translateY(-3px);
}

/* POPUP */
.popup{
    position:fixed;
    inset:0;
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
}
</style>
</head>

<body>

<div class="container">

    <!-- JOB DETAILS -->
    <div class="card">
        <div class="header">
            <div class="title">Android Developer</div>
            <div id="status" class="status pending">Pending</div>
        </div>

        <div class="info">
            <div>📱 Skills: Java, Kotlin, Android Studio</div>
            <div>💼 Experience: 0–3 Years</div>
            <div>💰 Salary: ₹50,000 / month</div>
            <div>📍 Work Mode: Remote</div>
            <div>🕒 Job Type: Freelance</div>
        </div>
    </div>

    <!-- APPLY FORM -->
    <div class="card">
        <h2>Apply for Android Developer</h2>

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
                <label>GitHub / Play Store Link</label>
                <input type="url">
            </div>

            <!-- 🔥 RESUME UPLOAD -->
            <div class="group">
                <label>Upload Resume (PDF only)</label>
                <input type="file" id="resume" accept=".pdf" required>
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
        <h3>✅ Application Submitted</h3>
        <p>Your resume has been uploaded successfully.</p>
        <button onclick="closePopup()">OK</button>
    </div>
</div>

<script>
function applyJob(e){
    e.preventDefault();

    const file = document.getElementById("resume").files[0];

    // File validation
    if(!file || file.type !== "application/pdf"){
        alert("Please upload a PDF resume only.");
        return;
    }

    if(file.size > 2 * 1024 * 1024){
        alert("Resume size must be under 2MB.");
        return;
    }

    // Status change
    const status = document.getElementById("status");
    status.classList.replace("pending","applied");
    status.innerText = "Applied";

    document.getElementById("popup").style.display="flex";
}

function closePopup(){
    document.getElementById("popup").style.display="none";
}
</script>

</body>
</html>
