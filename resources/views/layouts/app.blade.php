<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content=" منصة دبلوم اللغة الانجليزية- المنصة الرقمية">
    <title>@yield('title', 'نظام سلمان التعليمي') | المنصة منصة دبلوم اللغة الانجليزية</title>

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('img/favicon.png') }}" type="image/png">

    <!-- Bootstrap RTL -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Google Font: Tajawal -->
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800;900&display=swap"
        rel="stylesheet">

    <!-- AOS Animation Library -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">

    <!-- Custom Styles -->
    <style>
        :root {
            --primary: #101c82;
            --primary-light: #2c3ea0;
            --primary-dark: #05114e;
            --secondary: #149dd6;
            --accent: #ff6b4a;
            --success: #06d6a0;
            --dark: #121212;
            --light: #f8f9fa;
            --gray-dark: #343a40;
            --gray: #6c757d;
            --gray-light: #e9ecef;
            --gradient-primary: linear-gradient(to right, var(--primary), var(--primary-light));
            --gradient-accent: linear-gradient(to right, var(--accent), #ffad4a);
            --box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            --box-shadow-hover: 0 15px 35px rgba(0, 0, 0, 0.12);
            --border-radius: 12px;
            --transition: all 0.4s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Tajawal', sans-serif;
            color: var(--dark);
            background-color: var(--light);
            overflow-x: hidden;
            line-height: 1.6;
        }

        .navbar {
            background-color: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            padding: 15px 0;
            box-shadow: 0 2px 28px rgba(0, 0, 0, 0.05);
            position: fixed;
            top: 0;
            right: 0;
            left: 0;
            z-index: 1000;
            transition: var(--transition);
        }

        .navbar.scrolled {
            padding: 10px 0;
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 1.6rem;
            color: var(--primary);
        }

        .navbar-brand img {
            height: 40px;
            transition: var(--transition);
        }

        .nav-link {
            font-weight: 600;
            color: var(--gray-dark);
            margin: 0 10px;
            position: relative;
            transition: var(--transition);
            font-size: 1.05rem;
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--primary);
        }

        .nav-link::after {
            content: "";
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--gradient-primary);
            transition: var(--transition);
            border-radius: 2px;
        }

        .nav-link:hover::after,
        .nav-link.active::after {
            width: 100%;
        }

        .btn {
            border-radius: 30px;
            padding: 10px 25px;
            font-weight: 700;
            transition: var(--transition);
            border: none;
            position: relative;
            overflow: hidden;
            z-index: 1;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 0;
            height: 100%;
            background: rgba(255, 255, 255, 0.1);
            transition: var(--transition);
            z-index: -1;
        }

        .btn:hover::before {
            width: 100%;
        }

        .btn-primary {
            background: var(--gradient-primary);
            box-shadow: 0 4px 15px rgba(58, 12, 163, 0.2);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(58, 12, 163, 0.25);
            background: var(--primary);
        }

        .btn-outline-primary {
            border: 2px solid var(--primary-light);
            color: var(--primary);
            background: transparent;
        }

        .btn-outline-primary:hover {
            background: var(--primary-light);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(58, 12, 163, 0.15);
        }

        /* Page Header */
        .page-header {
            padding: 120px 0 50px;
            background: var(--gradient-primary);
            color: white;
            position: relative;
            overflow: hidden;
        }

        .page-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('/img/grid-pattern.svg');
            background-size: cover;
            opacity: 0.05;
        }

        .page-title {
            font-weight: 800;
            font-size: 2.5rem;
            margin-bottom: 15px;
        }

        .page-subtitle {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        /* Content Area */
        .content-area {
            padding: 80px 0;
            min-height: 60vh;
        }

        /* Card Styles */
        .dashboard-card {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            padding: 25px;
            transition: var(--transition);
            border: 1px solid rgba(0, 0, 0, 0.03);
            height: 100%;
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--box-shadow-hover);
        }

        .card-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 20px;
            background: rgba(58, 12, 163, 0.1);
            color: var(--primary);
        }

        .card-title {
            font-weight: 700;
            font-size: 1.2rem;
            margin-bottom: 10px;
            color: var(--gray-dark);
        }

        /* Footer */
        .footer {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary));
            color: white;
            position: relative;
            overflow: hidden;
            padding: 80px 0 40px;
        }

        .footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('/img/grid-pattern.svg');
            background-size: cover;
            opacity: 0.05;
        }

        .footer-widget {
            position: relative;
            z-index: 2;
            margin-bottom: 40px;
        }

        .footer-title {
            font-size: 1.5rem;
            margin-bottom: 25px;
            font-weight: 700;
            position: relative;
            padding-bottom: 10px;
            display: inline-block;
        }

        .footer-title::after {
            content: '';
            position: absolute;
            right: 0;
            bottom: 0;
            width: 40px;
            height: 3px;
            background: var(--accent);
            border-radius: 2px;
        }

        .footer-text {
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 25px;
            line-height: 1.7;
        }

        .footer-links {
            padding-right: 0;
        }

        .footer-links ul {
            list-style: none;
            padding-right: 0;
        }

        .footer-links li {
            margin-bottom: 15px;
        }

        .footer-links a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
        }

        .footer-links a i {
            margin-left: 8px;
            font-size: 0.8rem;
            transition: var(--transition);
        }

        .footer-links a:hover {
            color: white;
            transform: translateX(-5px);
        }

        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .social-link {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            color: white;
            font-size: 1.1rem;
            transition: var(--transition);
        }

        .social-link:hover {
            background: white;
            color: var(--primary);
            transform: translateY(-5px);
        }

        .copyright {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 25px;
            margin-top: 60px;
            text-align: center;
            position: relative;
            z-index: 2;
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.95rem;
        }

        /* Animation Utilities */
        [data-aos] {
            opacity: 0;
            transition: all 0.8s ease;
        }

        [data-aos="fade-up"] {
            transform: translateY(50px);
        }

        [data-aos="fade-right"] {
            transform: translateX(-50px);
        }

        [data-aos="fade-left"] {
            transform: translateX(50px);
        }

        [data-aos="zoom-in"] {
            transform: scale(0.9);
        }

        [data-aos].aos-animate {
            opacity: 1;
            transform: translate(0) scale(1);
        }

        @yield('styles')
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light d-none">
        <div class="container">

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('/') ? 'active' : '' }}"
                            href="{{ url('/') }}">الرئيسية</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('attendance*') ? 'active' : '' }}"
                            href="{{ url('/attendance') }}">الحضور</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('materials*') ? 'active' : '' }}"
                            href="{{ url('/materials') }}">المواد العلمية</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('announcements*') ? 'active' : '' }}"
                            href="{{ url('/announcements') }}">الإعلانات</a>
                    </li>
                </ul>
                <div class="d-flex">

                    <a href="#" class="btn btn-primary">الدخول</a>
                </div>
            </div>
        </div>
    </nav>

    @yield('content')

    <!-- Footer -->
    <footer class="footer d-none">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="footer-widget">
                        <h5 class="footer-title">نظام سلمان التعليمي</h5>
                        <p class="footer-text">منصة تعليمية متكاملة تهدف لتسهيل العملية التعليمية وتحسين تجربة الطلاب
                            والمعلمين من خلال تقنيات حديثة ومبتكرة.</p>
                        <div class="social-links">
                            <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6">
                    <div class="footer-widget footer-links">
                        <h5 class="footer-title">روابط سريعة</h5>
                        <ul>
                            <li><a href="{{ url('/') }}"><i class="fas fa-chevron-left"></i> الرئيسية</a></li>
                            <li><a href="{{ url('/attendance') }}"><i class="fas fa-chevron-left"></i> الحضور</a></li>
                            <li><a href="{{ url('/materials') }}"><i class="fas fa-chevron-left"></i> المواد
                                    الدراسية</a></li>
                            <li><a href="{{ url('/announcements') }}"><i class="fas fa-chevron-left"></i> الإعلانات</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="footer-widget footer-links">
                        <h5 class="footer-title">الخدمات</h5>
                        <ul>
                            <li><a href="{{ url('/attendance') }}"><i class="fas fa-chevron-left"></i> تسجيل الحضور</a>
                            </li>
                            <li><a href="{{ url('/materials') }}"><i class="fas fa-chevron-left"></i> المواد
                                    الدراسية</a></li>
                            <li><a href="{{ url('/announcements') }}"><i class="fas fa-chevron-left"></i> الإعلانات</a>
                            </li>
                            <li><a href="{{ route('card.check') }}"><i class="fas fa-chevron-left"></i> فحص البطاقة
                                    الطلابية</a></li>
                            <li><a href="#"><i class="fas fa-chevron-left"></i> الدعم الفني</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="footer-widget">
                        <h5 class="footer-title">تواصل معنا</h5>
                        <ul class="footer-contact-info">
                            <li><i class="fas fa-map-marker-alt me-2"></i> ا لطائف المملكة العربية
                                السعودية</li>
                            <li><i class="fas fa-phone-alt me-2"></i> +966 55 924 0830</li>
                            <li><i class="fas fa-envelope me-2"></i> info@salman-edu.com</li>
                        </ul>
                        <div class="mt-4">
                            <a href="#" class="btn btn-outline-light btn-sm">تحدث معنا الآن</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="copyright">
                <p>جميع الحقوق محفوظة &copy; {{ date('Y') }} نظام سلمان التعليمي</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AOS Animation -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>

    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true,
            mirror: false
        });

        // Navbar Scroll Effect
        const navbar = document.querySelector('.navbar');
        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    </script>

    @yield('scripts')
</body>

</html>
