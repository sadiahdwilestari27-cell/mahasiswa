<?php
session_start();

if (isset($_GET['confirm']) && $_GET['confirm'] === 'yes') {
    session_destroy();
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Logout</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Inter',sans-serif;
}

body{
    height:100vh;
    overflow:hidden;
}

/* BACKGROUND */
.bg{
    position:fixed;
    inset:0;
    background:url('UNIVV.png') center/cover no-repeat;
    filter:blur(2.5px);
    transform:scale(1.00);
    z-index:-3;
}

.overlay{
    position:fixed;
    inset:0;
    background: linear-gradient(135deg, rgba(10,30,70,0.85), rgba(20,83,45,0.65));
    z-index:-2;
}

/* POPUP */
.popup{
    position:absolute;
    top:50%;
    left:50%;
    transform:translate(-50%,-50%) scale(.9);
    background: linear-gradient(135deg, #0f172a, #1a1e2f);
    backdrop-filter: blur(10px);
    color: #f1f5f9;
    padding:35px 40px;
    border-radius:28px;
    width:420px;
    text-align:center;
    box-shadow:0 30px 70px rgba(0,0,0,.45);
    opacity:0;
    border:1px solid rgba(34,197,94,0.3);
    animation:popup .45s ease forwards;
}

@keyframes popup{
    to{
        opacity:1;
        transform:translate(-50%,-50%) scale(1);
    }
}

.popup h2{
    margin-bottom:8px;
    font-weight:700;
    font-size:1.8rem;
    background: linear-gradient(135deg, #22c55e, #10b981);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}

.popup p{
    font-size:14px;
    opacity:.8;
    margin-bottom:25px;
    color: #94a3b8;
}

/* BUTTON */
.actions{
    display:flex;
    justify-content:center;
    gap:15px;
}

.btn{
    padding:12px 28px;
    border-radius:40px;
    border:none;
    font-size:14px;
    font-weight:600;
    cursor:pointer;
    transition:.3s;
}

/* LOGOUT */
.btn-logout{
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color:white;
    box-shadow:0 4px 12px rgba(239,68,68,0.3);
}

.btn-logout:hover{
    transform:translateY(-3px);
    box-shadow:0 8px 20px rgba(239,68,68,0.4);
}

/* BATAL */
.btn-cancel{
    background: linear-gradient(135deg, #334155, #1e293b);
    color:#f1f5f9;
    border:1px solid rgba(34,197,94,0.3);
}

.btn-cancel:hover{
    background: linear-gradient(135deg, #22c55e, #10b981);
    transform:translateY(-3px);
    box-shadow:0 5px 15px rgba(34,197,94,0.3);
}

/* TRANSISI */
#logoutTransition{
    position:fixed;
    inset:0;
    background: linear-gradient(135deg, #14532d, #1b5e20);
    z-index:9999;
    clip-path:circle(0% at 50% 100%);
    transition:.8s ease-in-out;
}

#logoutTransition.active{
    clip-path:circle(150% at 50% 100%);
}

/* ICON DECORATION */
.popup-icon {
    font-size: 3rem;
    margin-bottom: 15px;
    display: inline-block;
    background: linear-gradient(135deg, #22c55e, #10b981);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}

/* RESPONSIVE */
@media (max-width: 500px) {
    .popup {
        width: 90%;
        padding: 25px 20px;
    }
    
    .popup h2 {
        font-size: 1.5rem;
    }
    
    .btn {
        padding: 10px 20px;
        font-size: 13px;
    }
}
</style>
</head>

<body>

<div class="bg"></div>
<div class="overlay"></div>

<div class="popup">
    <div class="popup-icon">
        <i class="bi bi-box-arrow-right" style="font-size: 3rem;"></i>
    </div>
    <h2>Logout Akun</h2>
    <p>Apakah kamu yakin ingin keluar dari sistem admin?</p>

    <div class="actions">
        <button class="btn btn-cancel" onclick="logoutNo()">Batal</button>
        <button class="btn btn-logout" onclick="logoutYes()">Ya, Logout</button>
    </div>
</div>

<div id="logoutTransition"></div>

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<script>
function logoutYes(){
    document.getElementById('logoutTransition').classList.add('active');
    setTimeout(()=>{
        window.location.href = "login_admin.php";
    },800);
}

function logoutNo(){
    window.location.href = "dashboard_admin.php";
}
</script>

</body>
</html>