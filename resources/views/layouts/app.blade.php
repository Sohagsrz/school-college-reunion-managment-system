<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'শতবর্ষ পুনর্মিলনী ২০২৬') | দক্ষিণ শ্রীপুর কুশুলিয়া উচ্চ মাধ্যমিক বিদ্যালয়</title>
    <meta name="description" content="@yield('meta_description', 'দক্ষিণ শ্রীপুর কুশুলিয়া উচ্চ মাধ্যমিক বিদ্যালয় শতবর্ষ পুনর্মিলনী ২০২৬। রেজিস্ট্রেশন ও পুনর্মিলনীর তথ্য।')">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&family=Noto+Sans+Bengali:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root {
            --primary: #0b5d3b;
            --primary-dark: #083d27;
            --primary-light: #16b36d;
            --accent: #f0a500;
            --accent-dark: #c98700;
            --bg: #f4f6f5;
            --bg-card: #ffffff;
            --text: #1a1a2e;
            --text-muted: #556b77;
            --border: #d4e0da;
            --shadow: 0 8px 32px rgba(11, 93, 59, 0.12);
            --radius: 16px;
            --radius-sm: 10px;
            --navbar-height: 70px;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', 'Hind Siliguri', 'Noto Sans Bengali', sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.6;
        }

        /* ===== MARQUEE NOTICE ===== */
        .notice-bar {
            background: #d32f2f;
            color: white;
            padding: 8px 0;
            font-size: 14px;
            font-weight: 500;
            overflow: hidden;
        }
        .notice-bar marquee { color: white; }

        /* ===== NAVBAR ===== */
        .navbar {
            background: white;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 20px rgba(0,0,0,0.08);
        }

        .navbar-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: var(--navbar-height);
            gap: 20px;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            flex-shrink: 0;
        }

        .navbar-logo {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--primary);
        }

        .navbar-title {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
        }

        .navbar-title .school { font-size: 13px; font-weight: 700; color: var(--primary); }
        .navbar-title .tagline { font-size: 11px; color: var(--text-muted); }

        .navbar-nav {
            display: flex;
            align-items: center;
            gap: 4px;
            list-style: none;
        }

        .navbar-nav a {
            display: block;
            padding: 8px 14px;
            text-decoration: none;
            color: var(--text);
            font-size: 14px;
            font-weight: 500;
            border-radius: var(--radius-sm);
            transition: all 0.2s ease;
            white-space: nowrap;
        }

        .navbar-nav a:hover,
        .navbar-nav a.active {
            background: rgba(11, 93, 59, 0.1);
            color: var(--primary);
        }

        .navbar-register-btn {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white !important;
            padding: 9px 20px !important;
            border-radius: 30px !important;
            font-weight: 600 !important;
            box-shadow: 0 4px 15px rgba(11, 93, 59, 0.3);
        }

        .navbar-register-btn:hover {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary)) !important;
            color: white !important;
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(11, 93, 59, 0.4) !important;
        }

        .navbar-toggle {
            display: none;
            flex-direction: column;
            gap: 4px;
            background: none;
            border: none;
            padding: 8px;
            cursor: pointer;
        }

        .navbar-toggle span {
            display: block;
            width: 24px;
            height: 2px;
            background: var(--text);
            border-radius: 2px;
            transition: all 0.3s;
        }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            min-height: calc(100vh - var(--navbar-height) - 150px);
        }

        /* ===== FOOTER ===== */
        footer {
            background: var(--primary-dark);
            color: rgba(255,255,255,0.85);
            text-align: center;
            padding: 30px 20px;
            font-size: 13px;
        }

        footer a { color: var(--accent); text-decoration: none; }
        footer a:hover { text-decoration: underline; }

        .footer-links {
            display: flex;
            justify-content: center;
            gap: 20px;
            list-style: none;
            padding: 0;
            margin: 0;
            flex-wrap: wrap;
        }

        .footer-links a {
            color: white;
            opacity: 0.8;
            font-size: 13px;
            text-decoration: none;
            transition: opacity 0.2s;
        }

        .footer-links a:hover {
            opacity: 1;
        }

        /* ===== CONTAINER ===== */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* ===== PAGE HEADER ===== */
        .page-header {
            background: linear-gradient(135deg, var(--primary) 0%, #1a8a55 100%);
            padding: 60px 20px;
            color: white;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .page-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.05) 0%, transparent 70%);
        }

        .page-header h1 {
            font-size: clamp(1.8rem, 4vw, 2.8rem);
            font-weight: 800;
            margin-bottom: 10px;
            position: relative;
        }

        .page-header p {
            font-size: 16px;
            opacity: 0.85;
            position: relative;
        }

        /* ===== CARDS ===== */
        .card {
            background: white;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        /* ===== BUTTONS ===== */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 28px;
            border-radius: 30px;
            font-weight: 600;
            font-size: 15px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
            box-shadow: 0 4px 15px rgba(11, 93, 59, 0.4);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(11, 93, 59, 0.5);
        }

        .btn-outline {
            background: transparent;
            color: var(--primary);
            border: 2px solid var(--primary);
        }

        .btn-outline:hover {
            background: var(--primary);
            color: white;
        }

        /* ===== FORM STYLES ===== */
        .form-group { margin-bottom: 20px; }
        .form-label {
            display: block;
            font-weight: 600;
            font-size: 14px;
            color: var(--text);
            margin-bottom: 6px;
        }
        .form-label .required { color: #e53935; margin-left: 2px; }

        .form-control {
            width: 100%;
            padding: 12px 16px;
            border: 1.5px solid var(--border);
            border-radius: var(--radius-sm);
            font-size: 15px;
            font-family: inherit;
            background: white;
            color: var(--text);
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(11, 93, 59, 0.12);
        }

        .form-control.is-invalid { border-color: #e53935; }
        .invalid-feedback {
            display: block;
            font-size: 12px;
            color: #e53935;
            margin-top: 4px;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .navbar-nav {
                display: none;
                position: absolute;
                top: var(--navbar-height);
                left: 0;
                right: 0;
                background: white;
                flex-direction: column;
                padding: 16px;
                box-shadow: 0 8px 20px rgba(0,0,0,0.1);
                gap: 4px;
                align-items: stretch;
            }
            .navbar-nav.open { display: flex; }
            .navbar-toggle { display: flex; }
            .navbar { position: relative; }
        }
    </style>

    @yield('styles')
</head>
<body>
    <!-- Notice Bar -->
    <div class="notice-bar">
        <marquee direction="left" scrollamount="10">
            জরুরি নোটিশ: শতবর্ষ রিইউনিয়ন রেজিস্ট্রেশন সংক্রান্ত তথ্যের জন্য আমাদের ওয়েবসাইট ভিজিট করুন। কোনো সমস্যার জন্য সরাসরি হেল্পলাইনে যোগাযোগ করুন।
        </marquee>
    </div>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="navbar-inner">
            <a href="{{ route('home') }}" class="navbar-brand">
                <img src="{{ asset('images/logo.jpg') }}" alt="স্কুল লোগো" class="navbar-logo">
                <div class="navbar-title">
                    <span class="school">দক্ষিণ শ্রীপুর কুশুলিয়া উ.মা.বি.</span>
                    <span class="tagline">শতবর্ষ পুনর্মিলনী ২০২৬</span>
                </div>
            </a>

            <button class="navbar-toggle" id="navToggle" aria-label="Toggle menu">
                <span></span><span></span><span></span>
            </button>

            <ul class="navbar-nav" id="navMenu">
                <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">হোম</a></li>
                <li><a href="{{ route('reunion') }}" class="{{ request()->routeIs('reunion') ? 'active' : '' }}">পুনর্মিলনী ২০২৬</a></li>
                <li><a href="{{ route('entries') }}" class="{{ request()->routeIs('entries') ? 'active' : '' }}">তালিকা</a></li>
                <li><a href="{{ route('memories') }}" class="{{ request()->routeIs('memories') ? 'active' : '' }}">স্মৃতি</a></li>
                <li><a href="{{ route('frame') }}" class="{{ request()->routeIs('frame') ? 'active' : '' }}">ফটো ফ্রেম</a></li>
                <li><a href="{{ route('helpline') }}" class="{{ request()->routeIs('helpline') ? 'active' : '' }}">হেল্পলাইন</a></li>
                <li><a href="{{ route('register.form') }}" class="navbar-register-btn">রেজিস্ট্রেশন করুন</a></li>
            </ul>
        </div>
    </nav>

    <!-- Main -->
    <main class="main-content">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div style="margin-bottom: 20px;">
                <ul class="footer-links">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('reunion') }}">Reunion 2026</a></li>
                    <li><a href="{{ route('entries') }}">Entries</a></li>
                    <li><a href="{{ route('memories') }}">Memories</a></li>
                    <li><a href="{{ route('helpline') }}">Helpline</a></li>
                </ul>
            </div>
            <p>© 2026 All rights Reserved. Developed by <a href="https://zilaseba.com/" target="_blank" style="color: white; text-decoration: underline;">ZIla Seba</a></p>
            <p style="margin-top:6px; opacity:0.6; font-size:12px;">দক্ষিণ শ্রীপুর কুশুলিয়া উচ্চ মাধ্যমিক বিদ্যালয় — শতবর্ষ পুনর্মিলনী কমিটি</p>
        </div>
    </footer>

    <script>
        document.getElementById('navToggle')?.addEventListener('click', function() {
            document.getElementById('navMenu').classList.toggle('open');
        });
    </script>

    @yield('scripts')
</body>
</html>
