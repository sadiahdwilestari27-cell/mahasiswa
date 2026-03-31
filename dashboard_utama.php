<?php
// dashboard_utama.php - Versi Hijau Gelap Keren
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pendaftaran Mahasiswa Baru - Universitas Mitra Pendidikan Nusantara</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes fadeInLeft {
            from { opacity: 0; transform: translateX(-40px); }
            to { opacity: 1; transform: translateX(0); }
        }
        
        @keyframes fadeInRight {
            from { opacity: 0; transform: translateX(40px); }
            to { opacity: 1; transform: translateX(0); }
        }
        
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
            100% { transform: translateY(0px); }
        }
        
        @keyframes pulse {
            0% { transform: scale(1); box-shadow: 0 5px 15px rgba(34,197,94,0.2); }
            50% { transform: scale(1.05); box-shadow: 0 8px 25px rgba(34,197,94,0.4); }
            100% { transform: scale(1); box-shadow: 0 5px 15px rgba(34,197,94,0.2); }
        }
        
        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        @keyframes shine {
            0% { background-position: -100% 0; }
            100% { background-position: 200% 0; }
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0a0c15 0%, #0f172a 50%, #1a1e2f 100%);
            min-height: 100vh;
            overflow-x: hidden;
            color: #f1f5f9;
            position: relative;
        }
        
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 20% 50%, rgba(34,197,94,0.05) 0%, transparent 50%),
                        radial-gradient(circle at 80% 80%, rgba(16,185,129,0.05) 0%, transparent 50%);
            pointer-events: none;
            z-index: 0;
        }
        
        /* ===== SCROLLBAR ===== */
        ::-webkit-scrollbar { width: 10px; }
        ::-webkit-scrollbar-track { background: #0f172a; border-radius: 10px; }
        ::-webkit-scrollbar-thumb { background: linear-gradient(135deg, #22c55e, #10b981); border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: linear-gradient(135deg, #10b981, #059669); }
        
        /* ===== NAVBAR ===== */
        .navbar {
            background: linear-gradient(135deg, rgba(10,12,21,0.95), rgba(15,23,42,0.95));
            backdrop-filter: blur(15px);
            padding: 1rem 0;
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid rgba(34,197,94,0.2);
            transition: all 0.3s ease;
        }
        
        .navbar.scrolled { padding: 0.7rem 0; background: linear-gradient(135deg, rgba(10,12,21,0.98), rgba(15,23,42,0.98)); }
        
        /* LOGO LINGKARAN SEMPURNA */
        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .navbar-brand:hover {
            transform: scale(1.02);
        }
        
        .logo-wrapper {
            width: 55px;
            height: 55px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            transition: all 0.3s ease;
            border: 2px solid rgba(34,197,94,0.5);
        }
        
        .logo-wrapper:hover {
            transform: rotate(5deg) scale(1.05);
            box-shadow: 0 6px 20px rgba(34,197,94,0.4);
            border-color: #22c55e;
        }
        
        .logo-img {
            width: 45px;
            height: 45px;
            object-fit: contain;
            border-radius: 50%;
        }
        
        .brand-text {
            font-weight: 800;
            font-size: 1.3rem;
            background: linear-gradient(135deg, #22c55e, #10b981);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        
        .nav-link {
            color: #94a3b8 !important;
            font-weight: 500;
            transition: all 0.3s ease;
            position: relative;
            margin: 0 5px;
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 50%;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #22c55e, #10b981);
            transition: all 0.3s ease;
            transform: translateX(-50%);
            border-radius: 2px;
        }
        
        .nav-link:hover::after { width: 70%; }
        .nav-link:hover { color: #22c55e !important; transform: translateY(-2px); }
        
        .btn-register {
            background: linear-gradient(135deg, #22c55e, #10b981);
            color: white;
            font-weight: 700;
            padding: 0.6rem 1.8rem;
            border-radius: 40px;
            transition: all 0.3s ease;
            border: none;
            position: relative;
            overflow: hidden;
        }
        
        .btn-register::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s ease;
        }
        
        .btn-register:hover::before { left: 100%; }
        .btn-register:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(34,197,94,0.5); color: white; }
        
        /* ===== DROPDOWN LOGIN ===== */
        .dropdown-login { position: relative; }
        .dropdown-toggle-login {
            background: rgba(34,197,94,0.15);
            border: 1px solid rgba(34,197,94,0.3);
            color: #22c55e;
            padding: 0.6rem 1.5rem;
            border-radius: 40px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .dropdown-toggle-login:hover { background: rgba(34,197,94,0.25); transform: translateY(-2px); color: #4ade80; border-color: #22c55e; }
        
        .dropdown-menu-login {
            position: absolute;
            top: 100%;
            right: 0;
            background: linear-gradient(135deg, #0f172a, #1a1e2f);
            border: 1px solid rgba(34,197,94,0.3);
            border-radius: 16px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.5);
            min-width: 280px;
            display: none;
            z-index: 1001;
            animation: fadeInUp 0.3s ease;
            backdrop-filter: blur(10px);
        }
        .dropdown-menu-login.show { display: block; }
        
        .dropdown-item-login {
            padding: 1rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 12px;
            color: #cbd5e1;
            text-decoration: none;
            transition: all 0.2s ease;
            border-bottom: 1px solid rgba(34,197,94,0.2);
        }
        .dropdown-item-login:last-child { border-bottom: none; }
        .dropdown-item-login:hover { background: rgba(34,197,94,0.1); color: #22c55e; padding-left: 2rem; }
        
        .login-badge {
            background: linear-gradient(135deg, #22c55e, #10b981);
            color: white;
            padding: 0.2rem 0.6rem;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 700;
            margin-left: auto;
        }
        
        /* ===== HERO SECTION ===== */
        .hero-section {
            padding: 6rem 0;
            position: relative;
            min-height: 90vh;
            display: flex;
            align-items: center;
            z-index: 1;
            overflow: hidden;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: -30%;
            right: -10%;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(34,197,94,0.1), transparent);
            border-radius: 50%;
            animation: float 8s ease-in-out infinite;
        }
        
        .hero-title {
            font-weight: 900;
            font-size: 3.5rem;
            margin-bottom: 1.5rem;
            line-height: 1.2;
            animation: fadeInLeft 0.8s ease;
        }
        
        .hero-title span {
            background: linear-gradient(135deg, #22c55e, #10b981);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        
        .hero-subtitle {
            font-size: 1.2rem;
            color: #94a3b8;
            margin-bottom: 2rem;
            animation: fadeInLeft 0.8s ease 0.2s both;
        }
        
        /* ===== STATISTIK ===== */
        .hero-stats {
            display: flex;
            gap: 1.5rem;
            margin-top: 2rem;
            margin-bottom: 2rem;
            animation: fadeInLeft 0.8s ease 0.4s both;
            flex-wrap: wrap;
        }
        
        .stat-card {
            background: linear-gradient(135deg, rgba(15,23,42,0.6), rgba(26,30,47,0.6));
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 1rem 1.8rem;
            text-align: center;
            border: 1px solid rgba(34,197,94,0.3);
            transition: all 0.3s ease;
            min-width: 120px;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            border-color: rgba(34,197,94,0.6);
            box-shadow: 0 10px 25px rgba(34,197,94,0.2);
        }
        
        .stat-number {
            font-size: 2.2rem;
            font-weight: 800;
            background: linear-gradient(135deg, #22c55e, #10b981);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            line-height: 1;
            margin-bottom: 0.3rem;
        }
        
        .stat-label {
            font-size: 0.75rem;
            color: #94a3b8;
            font-weight: 500;
        }
        
        .btn-hero {
            background: linear-gradient(135deg, #22c55e, #10b981);
            color: white;
            font-weight: 700;
            padding: 1rem 2.5rem;
            border-radius: 50px;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            position: relative;
            overflow: hidden;
            animation: fadeInLeft 0.8s ease 0.3s both;
            border: none;
        }
        
        .btn-hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s ease;
        }
        
        .btn-hero:hover::before { left: 100%; }
        .btn-hero:hover { transform: translateY(-3px); box-shadow: 0 10px 25px rgba(34,197,94,0.4); color: white; }
        
        /* ===== FOTO GRID 5 FOTO ===== */
        .photo-grid-side {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
        }
        
        .photo-item-side {
            background: linear-gradient(135deg, rgba(15,23,42,0.6), rgba(26,30,47,0.6));
            backdrop-filter: blur(10px);
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid rgba(34,197,94,0.3);
            transition: all 0.3s ease;
        }
        
        .photo-item-side:hover {
            transform: translateY(-5px);
            border-color: rgba(34,197,94,0.6);
        }
        
        .photo-item-side img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            transition: all 0.5s ease;
        }
        
        .photo-item-side:hover img { transform: scale(1.05); }
        
        .photo-caption-side {
            padding: 0.6rem;
            text-align: center;
            font-size: 0.7rem;
            font-weight: 500;
            color: #f1f5f9;
            background: rgba(34,197,94,0.1);
        }
        
        .hero-image-container {
            animation: float 5s ease-in-out infinite;
            background: linear-gradient(135deg, rgba(15,23,42,0.4), rgba(26,30,47,0.4));
            border-radius: 28px;
            padding: 0.8rem;
            border: 1px solid rgba(34,197,94,0.3);
        }
        
        /* ===== FEATURES SECTION ===== */
        .features-section {
            padding: 6rem 0;
            position: relative;
            z-index: 1;
        }
        
        .section-title {
            font-weight: 800;
            text-align: center;
            margin-bottom: 3rem;
            font-size: 2.5rem;
            background: linear-gradient(135deg, #22c55e, #10b981);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            position: relative;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: linear-gradient(90deg, #22c55e, #10b981);
            border-radius: 3px;
        }
        
        .section-subtitle {
            text-align: center;
            color: #94a3b8;
            max-width: 700px;
            margin: 0 auto 3rem;
        }
        
        /* ===== PROGRAM STUDI CARD ===== */
        .program-card {
            background: linear-gradient(135deg, rgba(15,23,42,0.85), rgba(26,30,47,0.85));
            backdrop-filter: blur(10px);
            border-radius: 24px;
            padding: 2rem;
            transition: all 0.4s ease;
            height: 100%;
            border: 1px solid rgba(34,197,94,0.2);
            position: relative;
            overflow: hidden;
            text-align: center;
        }
        
        .program-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, #22c55e, #10b981);
            transform: scaleX(0);
            transition: transform 0.4s ease;
        }
        
        .program-card:hover::before { transform: scaleX(1); }
        .program-card:hover { transform: translateY(-10px); border-color: rgba(34,197,94,0.4); box-shadow: 0 20px 40px rgba(34,197,94,0.1); }
        
        .program-icon {
            width: 70px;
            height: 70px;
            background: rgba(34,197,94,0.15);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 1.8rem;
            color: #22c55e;
            transition: all 0.3s ease;
        }
        
        .program-card:hover .program-icon { transform: rotate(10deg) scale(1.1); background: rgba(34,197,94,0.25); }
        
        .program-title {
            font-weight: 700;
            font-size: 1.3rem;
            margin-bottom: 0.5rem;
            color: #f1f5f9;
        }
        
        .program-desc {
            color: #94a3b8;
            font-size: 0.85rem;
            margin-bottom: 1rem;
        }
        
        .program-price {
            color: #22c55e;
            font-weight: 700;
            font-size: 1rem;
            margin-bottom: 1rem;
            padding: 0.5rem 0;
            border-top: 1px solid rgba(34,197,94,0.2);
            border-bottom: 1px solid rgba(34,197,94,0.2);
        }
        
        .btn-detail {
            background: rgba(34,197,94,0.15);
            border: 1px solid rgba(34,197,94,0.3);
            color: #22c55e;
            padding: 0.5rem 1rem;
            border-radius: 30px;
            font-size: 0.8rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            width: 100%;
            justify-content: center;
        }
        
        .btn-detail:hover {
            background: #22c55e;
            color: white;
            transform: translateY(-2px);
        }
        
        /* ===== STEPS SECTION ===== */
        .steps-section {
            padding: 6rem 0;
            background: linear-gradient(135deg, rgba(10,12,21,0.6), rgba(15,23,42,0.6));
            position: relative;
            z-index: 1;
        }
        
        .steps-container {
            max-width: 1000px;
            margin: 0 auto;
        }
        
        .steps-row {
            display: flex;
            justify-content: center;
            gap: 2rem;
            flex-wrap: wrap;
            margin-bottom: 2rem;
        }
        
        .steps-row:last-child {
            margin-bottom: 0;
        }
        
        .step-card {
            background: linear-gradient(135deg, rgba(15,23,42,0.85), rgba(26,30,47,0.85));
            backdrop-filter: blur(10px);
            border-radius: 24px;
            padding: 1.5rem;
            text-align: center;
            border: 1px solid rgba(34,197,94,0.2);
            transition: all 0.3s ease;
            width: 280px;
            position: relative;
            overflow: hidden;
        }
        
        .step-card:hover {
            transform: translateY(-5px);
            border-color: rgba(34,197,94,0.5);
            box-shadow: 0 15px 30px rgba(34,197,94,0.15);
        }
        
        .step-number {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #22c55e, #10b981);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 800;
            font-size: 1.3rem;
            margin: 0 auto 1rem;
            box-shadow: 0 5px 15px rgba(34,197,94,0.3);
        }
        
        .step-title {
            font-weight: 700;
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
            color: #f1f5f9;
        }
        
        .step-desc {
            color: #94a3b8;
            font-size: 0.75rem;
            line-height: 1.4;
        }
        
        .step-substeps {
            margin-top: 0.8rem;
            padding-top: 0.8rem;
            border-top: 1px dashed rgba(34,197,94,0.3);
            font-size: 0.7rem;
            color: #22c55e;
        }
        
        .btn-cta {
            background: linear-gradient(135deg, #22c55e, #10b981);
            color: white;
            font-weight: 700;
            padding: 1rem 2rem;
            border-radius: 50px;
            font-size: 1rem;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            border: none;
            animation: pulse 2s infinite;
        }
        
        .btn-cta:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(34,197,94,0.4);
            color: white;
        }
        
        .cta-quota {
            margin-top: 1.5rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(34,197,94,0.1);
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-size: 0.75rem;
            color: #94a3b8;
        }
        
        .cta-quota i {
            color: #22c55e;
        }
        
        /* ===== FOOTER ===== */
        .footer {
            background: linear-gradient(135deg, #0a0c15, #0f172a);
            color: #f1f5f9;
            padding: 4rem 0 2rem;
            position: relative;
            z-index: 1;
            border-top: 1px solid rgba(34,197,94,0.2);
            margin-top: 2rem;
        }
        
        .footer h4 {
            background: linear-gradient(135deg, #22c55e, #10b981);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            font-weight: 800;
            margin-bottom: 1.5rem;
        }
        
        .footer h5 {
            color: #22c55e;
            font-weight: 700;
            margin-bottom: 1.5rem;
            font-size: 1.1rem;
        }
        
        .footer-links {
            list-style: none;
            padding: 0;
        }
        
        .footer-links li {
            margin-bottom: 0.8rem;
        }
        
        .footer-links a {
            color: #94a3b8;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .footer-links a:hover {
            color: #22c55e;
            transform: translateX(5px);
        }
        
        .footer-links i {
            width: 20px;
            color: #22c55e;
        }
        
        .social-icons {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
        }
        
        .social-icon {
            width: 40px;
            height: 40px;
            background: rgba(34,197,94,0.15);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #22c55e;
            transition: all 0.3s ease;
            border: 1px solid rgba(34,197,94,0.3);
        }
        
        .social-icon:hover {
            background: #22c55e;
            color: white;
            transform: translateY(-3px);
        }
        
        .footer-bottom {
            text-align: center;
            padding-top: 2rem;
            margin-top: 2rem;
            border-top: 1px solid rgba(34,197,94,0.2);
            color: #64748b;
            font-size: 0.85rem;
        }
        
        /* ===== RESPONSIVE ===== */
        @media (max-width: 992px) {
            .hero-title { font-size: 2.5rem; }
            .hero-section { text-align: center; padding: 4rem 0; }
            .hero-stats { justify-content: center; }
            .section-title { font-size: 2rem; }
            .photo-grid-side { margin-top: 2rem; }
            .step-card { width: 260px; }
            .cta-title { font-size: 2rem; }
            .cta-card { padding: 2rem; margin: 0 1rem; }
            .logo-wrapper { width: 48px; height: 48px; }
            .logo-img { width: 38px; height: 38px; }
        }
        
        @media (max-width: 768px) {
            .hero-title { font-size: 2rem; }
            .hero-subtitle { font-size: 1rem; }
            .stat-number { font-size: 1.5rem; }
            .stat-card { padding: 0.6rem 1rem; min-width: 90px; }
            .photo-item-side img { height: 100px; }
            .step-card { width: 100%; max-width: 280px; }
            .steps-row { gap: 1rem; }
            .footer { padding: 3rem 0 1.5rem; }
            .footer h4, .footer h5 { text-align: center; }
            .social-icons { justify-content: center; }
            .footer-links { text-align: center; }
            .logo-wrapper { width: 42px; height: 42px; }
            .logo-img { width: 34px; height: 34px; }
            .brand-text { font-size: 1rem; }
        }
    </style>
</head>
<body>

<!-- ===== NAVBAR ===== -->
<nav class="navbar navbar-expand-lg" id="navbar">
    <div class="container">
        <a class="navbar-brand" href="dashboard_utama.php">
            <div class="logo-wrapper">
                <img src="logo.png" alt="Logo UMPN" class="logo-img" onerror="this.src='https://placehold.co/45x45/22c55e/ffffff?text=U'">
            </div>
            <span class="brand-text">UMPN</span>
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center gap-2">
                <li class="nav-item"><a class="nav-link" href="#home">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="#features">Program Studi</a></li>
                <li class="nav-item"><a class="nav-link" href="#steps">Cara Daftar</a></li>
                <li class="nav-item"><a class="nav-link" href="#footer">Kontak</a></li>
                <li class="nav-item ms-lg-3">
                    <a href="Pendaftaran_User.php" class="btn btn-register">
                        <i class="bi bi-pencil-square"></i> Registrasi
                    </a>
                </li>
                <li class="nav-item dropdown-login ms-lg-2">
                    <button class="dropdown-toggle-login" id="loginDropdownBtn">
                        <i class="bi bi-box-arrow-in-right"></i> Login
                        <i class="bi bi-chevron-down"></i>
                    </button>
                    <div class="dropdown-menu-login" id="loginDropdownMenu">
                        <a href="login_maba.php" class="dropdown-item-login">
                            <i class="bi bi-person-fill"></i>
                            <div><div class="fw-bold">Login Mahasiswa</div><small class="text-secondary">Calon Mahasiswa Baru</small></div>
                            <span class="login-badge">USER</span>
                        </a>
                        <a href="login_admin.php" class="dropdown-item-login">
                            <i class="bi bi-shield-lock-fill"></i>
                            <div><div class="fw-bold">Login Admin</div><small class="text-secondary">Administrator Sistem</small></div>
                            <span class="login-badge">ADMIN</span>
                        </a>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- ===== HERO SECTION ===== -->
<section class="hero-section" id="home">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="hero-title">
                    Raih Masa Depan Gemilang<br>
                    <span>Bersama UMPN</span>
                </h1>
                <p class="hero-subtitle">
                    Universitas Mitra Pendidikan Nusantara membuka pendaftaran mahasiswa baru tahun akademik 2024/2025.
                    Bergabunglah dengan komunitas akademik yang inspiratif dan siapkan diri untuk menjadi pemimpin masa depan.
                </p>
                
                <div class="hero-stats">
                    <div class="stat-card">
                        <div class="stat-number">1.500+</div>
                        <div class="stat-label">Mahasiswa Aktif</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">85%</div>
                        <div class="stat-label">Tingkat Kelulusan</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">50+</div>
                        <div class="stat-label">Dosen Ahli</div>
                    </div>
                </div>
                
                <a href="Pendaftaran_User.php" class="btn-hero">
                    <i class="bi bi-pencil-square"></i> Registrasi
                </a>
            </div>
            
            <div class="col-lg-6">
                <div class="hero-image-container">
                    <div class="photo-grid-side">
                        <div class="photo-item-side">
                            <img src="https://images.unsplash.com/photo-1541339907198-e08756dedf3f?w=400&h=300&fit=crop" alt="Kegiatan Kampus">
                            <div class="photo-caption-side">Kegiatan Kampus</div>
                        </div>
                        <div class="photo-item-side">
                            <img src="https://images.unsplash.com/photo-1524178232363-1fb2b075b655?w=400&h=300&fit=crop" alt="Wisuda">
                            <div class="photo-caption-side">Wisuda</div>
                        </div>
                        <div class="photo-item-side">
                            <img src="https://images.unsplash.com/photo-1427504494785-3a9ca7044f45?w=400&h=300&fit=crop" alt="Laboratorium">
                            <div class="photo-caption-side">Laboratorium</div>
                        </div>
                        <div class="photo-item-side">
                            <img src="https://images.unsplash.com/photo-1562774053-701939374585?w=400&h=300&fit=crop" alt="Suasana Kampus">
                            <div class="photo-caption-side">Suasana Kampus</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== PROGRAM STUDI SECTION ===== -->
<section class="features-section" id="features">
    <div class="container">
        <h2 class="section-title">Program Studi Unggulan</h2>
        <p class="section-subtitle">Pilih program studi yang sesuai dengan passion dan bakat Anda. Kami menawarkan berbagai program studi dengan kurikulum terupdate.</p>
        
        <div class="row g-4">
            <!-- Teknik Informatika -->
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="0">
                <div class="program-card">
                    <div class="program-icon"><i class="bi bi-laptop"></i></div>
                    <h4 class="program-title">Teknik Informatika</h4>
                    <p class="program-desc">Pelajari pengembangan software, kecerdasan buatan, dan teknologi terkini.</p>
                    <div class="program-price">
                        <i class="bi bi-cash-stack me-1"></i> Rp 8.500.000/semester
                    </div>
                    <button class="btn-detail" onclick="showDetail('Teknik Informatika', 'Rp 8.500.000/semester', 'Sarjana Komputer (S.Kom)', '4 tahun', 'Lulusan siap kerja di bidang IT')">
                        <i class="bi bi-info-circle"></i> Selengkapnya
                    </button>
                </div>
            </div>
            
            <!-- Sistem Informasi -->
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
                <div class="program-card">
                    <div class="program-icon"><i class="bi bi-diagram-3"></i></div>
                    <h4 class="program-title">Sistem Informasi</h4>
                    <p class="program-desc">Kombinasi ilmu bisnis dan teknologi untuk mengelola sistem informasi perusahaan.</p>
                    <div class="program-price">
                        <i class="bi bi-cash-stack me-1"></i> Rp 8.000.000/semester
                    </div>
                    <button class="btn-detail" onclick="showDetail('Sistem Informasi', 'Rp 8.000.000/semester', 'Sarjana Komputer (S.Kom)', '4 tahun', 'Lulusan siap menjadi analis sistem dan konsultan IT')">
                        <i class="bi bi-info-circle"></i> Selengkapnya
                    </button>
                </div>
            </div>
            
            <!-- Manajemen -->
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="200">
                <div class="program-card">
                    <div class="program-icon"><i class="bi bi-briefcase"></i></div>
                    <h4 class="program-title">Manajemen</h4>
                    <p class="program-desc">Kembangkan skill leadership dan manajemen untuk menjadi manager sukses.</p>
                    <div class="program-price">
                        <i class="bi bi-cash-stack me-1"></i> Rp 7.500.000/semester
                    </div>
                    <button class="btn-detail" onclick="showDetail('Manajemen', 'Rp 7.500.000/semester', 'Sarjana Ekonomi (S.E)', '4 tahun', 'Lulusan siap menjadi entrepreneur dan manager profesional')">
                        <i class="bi bi-info-circle"></i> Selengkapnya
                    </button>
                </div>
            </div>
            
            <!-- Akuntansi -->
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="300">
                <div class="program-card">
                    <div class="program-icon"><i class="bi bi-calculator"></i></div>
                    <h4 class="program-title">Akuntansi</h4>
                    <p class="program-desc">Kuasai ilmu akuntansi modern dan siap berkarir di bidang keuangan.</p>
                    <div class="program-price">
                        <i class="bi bi-cash-stack me-1"></i> Rp 7.500.000/semester
                    </div>
                    <button class="btn-detail" onclick="showDetail('Akuntansi', 'Rp 7.500.000/semester', 'Sarjana Ekonomi (S.E)', '4 tahun', 'Lulusan siap menjadi akuntan profesional dan auditor')">
                        <i class="bi bi-info-circle"></i> Selengkapnya
                    </button>
                </div>
            </div>
            
            <!-- Farmasi -->
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="400">
                <div class="program-card">
                    <div class="program-icon"><i class="bi bi-capsule"></i></div>
                    <h4 class="program-title">Farmasi</h4>
                    <p class="program-desc">Pelajari ilmu kefarmasian, pengembangan obat, dan pelayanan kesehatan.</p>
                    <div class="program-price">
                        <i class="bi bi-cash-stack me-1"></i> Rp 10.000.000/semester
                    </div>
                    <button class="btn-detail" onclick="showDetail('Farmasi', 'Rp 10.000.000/semester', 'Sarjana Farmasi (S.Farm)', '4 tahun', 'Lulusan siap bekerja di apotek, industri farmasi, dan rumah sakit')">
                        <i class="bi bi-info-circle"></i> Selengkapnya
                    </button>
                </div>
            </div>
            
            <!-- Kedokteran -->
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="500">
                <div class="program-card">
                    <div class="program-icon"><i class="bi bi-heart-pulse"></i></div>
                    <h4 class="program-title">Kedokteran</h4>
                    <p class="program-desc">Menjadi dokter profesional dengan fasilitas laboratorium modern.</p>
                    <div class="program-price">
                        <i class="bi bi-cash-stack me-1"></i> Rp 15.000.000/semester
                    </div>
                    <button class="btn-detail" onclick="showDetail('Kedokteran', 'Rp 15.000.000/semester', 'Sarjana Kedokteran (S.Ked)', '5 tahun', 'Lulusan siap menjadi dokter umum yang kompeten')">
                        <i class="bi bi-info-circle"></i> Selengkapnya
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== STEPS SECTION ===== -->
<section class="steps-section" id="steps">
    <div class="container">
        <div class="steps-container">
            <h2 class="section-title">Cara Pendaftaran</h2>
            <p class="section-subtitle">Ikuti langkah-langkah mudah berikut untuk menjadi mahasiswa UMPN.</p>
            
            <div class="steps-row">
                <div class="step-card" data-aos="fade-up" data-aos-delay="0">
                    <div class="step-number">1</div>
                    <div class="step-title">Registrasi & Login</div>
                    <div class="step-desc">Daftar akun baru dan login ke sistem PMB</div>
                    <div class="step-substeps">Daftar → Login</div>
                </div>
                
                <div class="step-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="step-number">2</div>
                    <div class="step-title">Ganti Password & Isi Data</div>
                    <div class="step-desc">Ganti password sementara dan lengkapi data diri</div>
                    <div class="step-substeps">Ganti Password → Isi Data</div>
                </div>
                
                <div class="step-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="step-number">3</div>
                    <div class="step-title">Verifikasi & Tes</div>
                    <div class="step-desc">Verifikasi data oleh admin dan ikuti tes online</div>
                    <div class="step-substeps">Verifikasi → Tes Online</div>
                </div>
            </div>
            
            <div class="steps-row">
                <div class="step-card" data-aos="fade-up" data-aos-delay="300">
                    <div class="step-number">4</div>
                    <div class="step-title">Pengumuman & Pembayaran</div>
                    <div class="step-desc">Lihat hasil tes dan lakukan pembayaran</div>
                    <div class="step-substeps">Pengumuman → Pembayaran</div>
                </div>
                
                <div class="step-card" data-aos="fade-up" data-aos-delay="400">
                    <div class="step-number">5</div>
                    <div class="step-title">Daftar Ulang</div>
                    <div class="step-desc">Lakukan daftar ulang setelah pembayaran</div>
                    <div class="step-substeps">Verifikasi Bukti → Konfirmasi</div>
                </div>
                
                <div class="step-card" data-aos="fade-up" data-aos-delay="500">
                    <div class="step-number">6</div>
                    <div class="step-title">Cetak Bukti</div>
                    <div class="step-desc">Cetak bukti pendaftaran untuk arsip</div>
                    <div class="step-substeps">Cetak Bukti → Selesai</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== FOOTER ===== -->
<footer class="footer" id="footer">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 col-md-12 mb-4 mb-lg-0">
                <h4 class="fw-bold mb-3">UMPN</h4>
                <p class="text-secondary mb-3">Universitas Mitra Pendidikan Nusantara</p>
                <div class="social-icons">
                    <a href="#" class="social-icon"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="social-icon"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="social-icon"><i class="bi bi-youtube"></i></a>
                    <a href="#" class="social-icon"><i class="bi bi-twitter-x"></i></a>
                </div>
            </div>
            <div class="col-lg-2 col-md-4 mb-4 mb-md-0">
                <h5>Tautan</h5>
                <ul class="footer-links">
                    <li><a href="#home"><i class="bi bi-chevron-right"></i> Beranda</a></li>
                    <li><a href="#features"><i class="bi bi-chevron-right"></i> Program Studi</a></li>
                    <li><a href="#steps"><i class="bi bi-chevron-right"></i> Cara Pendaftaran</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-4 mb-4 mb-md-0">
                <h5>Kontak</h5>
                <ul class="footer-links">
                    <li><i class="bi bi-geo-alt"></i> Jl. Pendidikan No. 123, Jakarta</li>
                    <li><i class="bi bi-telephone"></i> (021) 1234-5678</li>
                    <li><i class="bi bi-envelope"></i> info@umpn.ac.id</li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-4">
                <h5>Jam Operasional</h5>
                <ul class="footer-links">
                    <li><i class="bi bi-clock"></i> Senin - Jumat: 08.00 - 16.00</li>
                    <li><i class="bi bi-clock"></i> Sabtu - Minggu: Tutup</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            &copy; <?= date('Y') ?> Universitas Mitra Pendidikan Nusantara. Hak Cipta Dilindungi.
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Initialize AOS
    AOS.init({ duration: 800, once: true, offset: 100 });
    
    // Navbar scroll effect
    window.addEventListener('scroll', function() {
        const navbar = document.getElementById('navbar');
        if (window.scrollY > 50) navbar.classList.add('scrolled');
        else navbar.classList.remove('scrolled');
    });
    
    // Dropdown Login Toggle
    document.getElementById('loginDropdownBtn').addEventListener('click', function(e) {
        e.stopPropagation();
        document.getElementById('loginDropdownMenu').classList.toggle('show');
    });
    
    document.addEventListener('click', function(e) {
        const dropdown = document.getElementById('loginDropdownMenu');
        const btn = document.getElementById('loginDropdownBtn');
        if (!btn.contains(e.target) && !dropdown.contains(e.target)) dropdown.classList.remove('show');
    });
    
    // Smooth scrolling
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth' });
                const navbarCollapse = document.querySelector('.navbar-collapse.show');
                if (navbarCollapse) navbarCollapse.classList.remove('show');
                const dropdown = document.getElementById('loginDropdownMenu');
                if (dropdown.classList.contains('show')) dropdown.classList.remove('show');
            }
        });
    });
    
    // Counter animation
    const counters = document.querySelectorAll('.stat-number');
    const observerOptions = { threshold: 0.5, rootMargin: "0px" };
    
    const animateCounter = (counter) => {
        const target = parseInt(counter.innerText);
        let count = 0;
        const increment = target / 50;
        const updateCount = () => {
            if (count < target) {
                count += increment;
                counter.innerText = Math.ceil(count);
                setTimeout(updateCount, 30);
            } else counter.innerText = target;
        };
        updateCount();
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCounter(entry.target);
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    
    counters.forEach(counter => observer.observe(counter));
    
    // Show detail program
    function showDetail(program, biaya, gelar, durasi, prospek) {
        Swal.fire({
            title: `<span style="color: #22c55e;">${program}</span>`,
            html: `
                <div style="text-align: left; color: #cbd5e1;">
                    <p><i class="bi bi-cash-stack me-2" style="color: #22c55e;"></i> <strong>Biaya Pendidikan:</strong> ${biaya}</p>
                    <p><i class="bi bi-award me-2" style="color: #22c55e;"></i> <strong>Gelar:</strong> ${gelar}</p>
                    <p><i class="bi bi-calendar me-2" style="color: #22c55e;"></i> <strong>Durasi Studi:</strong> ${durasi}</p>
                    <p><i class="bi bi-briefcase me-2" style="color: #22c55e;"></i> <strong>Prospek Karir:</strong> ${prospek}</p>
                    <hr style="border-color: rgba(34,197,94,0.3);">
                    <p><i class="bi bi-info-circle me-2" style="color: #22c55e;"></i> Pendaftaran dibuka hingga 30 Agustus 2024. Segera daftar!</p>
                </div>
            `,
            background: 'linear-gradient(135deg, #0f172a, #1a1e2f)',
            color: '#f1f5f9',
            confirmButtonColor: '#22c55e',
            confirmButtonText: 'Tutup',
            iconHtml: '<i class="bi bi-mortarboard" style="font-size: 2rem; color: #22c55e;"></i>'
        });
    }
</script>
</body>
</html>