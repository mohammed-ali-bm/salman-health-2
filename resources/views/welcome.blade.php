<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content=" منصة دبلوم اللغة الانجليزية- منصة أكاديمية متكاملة للطلاب والمعلمين">
    <title> منصة دبلوم اللغة الانجليزية| المنصة منصة دبلوم اللغة الانجليزية</title>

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

        /* Hero Section */
        .hero-section {
            padding: 200px 0 120px;
            background: url('/img/bg-pattern.svg'), linear-gradient(135deg, var(--primary-dark), var(--primary));
            background-size: cover;
            background-position: center;
            position: relative;
            overflow: hidden;
            color: white;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .hero-section::before {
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

        .hero-section::after {
            content: '';
            position: absolute;
            top: -100px;
            right: -100px;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: var(--accent);
            filter: blur(60px);
            opacity: 0.25;
            z-index: 0;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-title {
            font-weight: 900;
            font-size: 3.5rem;
            margin-bottom: 30px;
            line-height: 1.2;
            background: linear-gradient(to right, white, rgba(255, 255, 255, 0.8));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            position: relative;
        }

        .hero-title::after {
            content: '';
            position: absolute;
            right: 0;
            bottom: -10px;
            width: 80px;
            height: 4px;
            background: var(--accent);
            border-radius: 2px;
        }

        .hero-text {
            color: rgba(255, 255, 255, 0.9);
            font-size: 1.2rem;
            margin-bottom: 40px;
            max-width: 700px;
            line-height: 1.8;
        }

        .hero-buttons {
            display: flex;
            gap: 15px;
        }

        .btn-light {
            background: rgba(255, 255, 255, 0.9);
            color: var(--primary);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .btn-light:hover {
            background: white;
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .btn-outline-light {
            border: 2px solid rgba(255, 255, 255, 0.5);
            color: white;
            background: transparent;
        }

        .btn-outline-light:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            transform: translateY(-3px);
        }

        .hero-image {
            position: relative;
            z-index: 2;
        }

        .hero-image img {
            max-width: 100%;
            border-radius: 10px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25);
            transform: perspective(1000px) rotateY(-5deg) rotateX(5deg);
            transition: var(--transition);
        }

        .hero-image:hover img {
            transform: perspective(1000px) rotateY(0deg) rotateX(0deg);
        }

        .floating {
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-20px);
            }

            100% {
                transform: translateY(0px);
            }
        }

        /* Features Section */
        .features-section {
            padding: 120px 0;
            position: relative;
            background-color: var(--light);
            overflow: hidden;
        }

        .features-section::before {
            content: '';
            position: absolute;
            top: -100px;
            left: -100px;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: var(--secondary);
            filter: blur(80px);
            opacity: 0.08;
            z-index: 0;
        }

        .section-title {
            text-align: center;
            margin-bottom: 70px;
            position: relative;
        }

        .section-subtitle {
            color: var(--accent);
            font-weight: 700;
            font-size: 1.1rem;
            margin-bottom: 15px;
            letter-spacing: 1px;
            display: block;
        }

        .section-heading {
            font-size: 2.8rem;
            font-weight: 800;
            color: var(--primary-dark);
            margin-bottom: 20px;
            position: relative;
            display: inline-block;
        }

        .section-heading::after {
            content: '';
            position: absolute;
            left: 50%;
            bottom: -15px;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: var(--gradient-primary);
            border-radius: 2px;
        }

        .section-description {
            max-width: 600px;
            margin: 0 auto;
            color: var(--gray);
            font-size: 1.1rem;
            line-height: 1.8;
        }

        .feature-card {
            background: white;
            border-radius: var(--border-radius);
            padding: 40px 30px;
            box-shadow: var(--box-shadow);
            transition: var(--transition);
            position: relative;
            z-index: 1;
            overflow: hidden;
            height: 100%;
            border: 1px solid rgba(0, 0, 0, 0.03);
        }

        .feature-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: var(--gradient-primary);
            transition: var(--transition);
        }

        .feature-card:hover {
            transform: translateY(-15px);
            box-shadow: var(--box-shadow-hover);
        }

        .feature-card:hover::before {
            width: 100%;
            opacity: 0.05;
        }

        .feature-icon {
            width: 70px;
            height: 70px;
            background: rgba(58, 12, 163, 0.05);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 25px;
            font-size: 28px;
            color: var(--primary);
            transition: var(--transition);
        }

        .feature-card:hover .feature-icon {
            background: var(--primary);
            color: white;
            transform: rotateY(360deg);
        }

        .feature-title {
            font-size: 1.5rem;
            margin-bottom: 15px;
            font-weight: 700;
            color: var(--primary-dark);
            transition: var(--transition);
        }

        .feature-card:hover .feature-title {
            color: var(--primary);
        }

        .feature-text {
            color: var(--gray);
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .feature-link {
            display: inline-flex;
            align-items: center;
            color: var(--primary);
            font-weight: 600;
            transition: var(--transition);
            text-decoration: none;
        }

        .feature-link i {
            margin-right: 5px;
            transition: var(--transition);
        }

        .feature-link:hover {
            color: var(--accent);
        }

        .feature-link:hover i {
            transform: translateX(-5px);
        }

        /* Footer Section */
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

        .footer::after {
            content: '';
            position: absolute;
            bottom: -100px;
            left: -100px;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: var(--accent);
            filter: blur(80px);
            opacity: 0.1;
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

        .footer-links a:hover i {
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
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            {{-- <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#">الرئيسية</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">عن النظام</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">كيف يعمل</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">المميزات</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">الأسئلة الشائعة</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('signatures.lookup') }}">توقيعات الطلاب</a>
                    </li>
                    @auth
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('students.search') }}">بحث عن طالب</a>
                        </li>
                    @endauth
                </ul>
                <div class="d-flex">
                    @auth
                        <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn btn-outline-primary">تسجيل الخروج</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary">تسجيل الدخول</a>
                    @endauth
                </div>
            </div> --}}
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="hero-content" data-aos="fade-right">
                        <h1 class="hero-title">المنظومة التعليمية <br>للمتلقى الصحي </h1>
                        <p class="hero-text">مبادرة مقدمة من مجموعة سلمان الإعلامية لطلاب وطالبات المجال الصحي بالطائف
                        </p>
                        <div class="hero-buttons">
                            <a href="#" class="btn btn-light">سجل دخولك إلى المنظومة <i
                                    class="fas fa-arrow-left me-2"></i></a>
                            {{-- <a href="#" class="btn btn-outline-light">تعرف أكثر</a> --}}
                        </div>

                        <div class="hero-stats d-flex mt-5">
                            <div class="hero-stat me-5">
                                <h3 class="mb-0">800+</h3>
                                <p class="mb-0 text-white-50">طالب مسجل</p>
                            </div>
                            <div class="hero-stat me-5">
                                <h3 class="mb-0">10+</h3>
                                <p class="mb-0 text-white-50">مادة علمية</p>
                            </div>
                            <div class="hero-stat">
                                <h3 class="mb-0">50</h3>
                                <p class="mb-0 text-white-50">ساعة تدريبية</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 d-none d-lg-block">
                    <div class="hero-image floating" data-aos="fade-left" data-aos-delay="200">

                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section">
        <div class="container">
            <div class="section-title" data-aos="fade-up">
                <span class="section-subtitle">خدماتنا</span>
                <h2 class="section-heading">مميزات النظام الأكاديمي</h2>
                <p class="section-description"> منصة دبلوم اللغة الانجليزيةيوفر مجموعة متكاملة من الأدوات والخدمات التي تساعد
                    الطلاب والمعلمين على تحقيق أعلى مستويات الأداء</p>
            </div>

            <div class="row">
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="feature-card" data-aos="fade-up" data-aos-delay="100">
                        <div class="feature-icon">
                            <i class="fas fa-user-check"></i>
                        </div>
                        <h3 class="feature-title">تسجيل الحضور</h3>
                        <p class="feature-text">تتبع حضورك بدقة وشفافية مع إشعارات فورية وتقارير مفصلة لمساعدتك على
                            الالتزام بالحضور</p>
                        <a href="#" class="feature-link">
                            <i class="fas fa-long-arrow-alt-left"></i>
                            اكتشف المزيد
                        </a>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="feature-card" data-aos="fade-up" data-aos-delay="200">
                        <div class="feature-icon">
                            <i class="fas fa-book-open"></i>
                        </div>
                        <h3 class="feature-title">المواد العلمية</h3>
                        <p class="feature-text">وصول سهل وسريع لجميع المواد العلمية والمصادر التعليمية في مكان واحد
                            ومنظم</p>
                        <a href="#" class="feature-link">
                            <i class="fas fa-long-arrow-alt-left"></i>
                            اكتشف المزيد
                        </a>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="feature-card" data-aos="fade-up" data-aos-delay="300">
                        <div class="feature-icon">
                            <i class="fas fa-bullhorn"></i>
                        </div>
                        <h3 class="feature-title">الإعلانات</h3>
                        <p class="feature-text">تلقي الإعلانات والتنبيهات المهمة فورًا من الإدارة والمدرسين لتبقى على
                            اطلاع دائم</p>
                        <a href="#" class="feature-link">
                            <i class="fas fa-long-arrow-alt-left"></i>
                            اكتشف المزيد
                        </a>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="feature-card" data-aos="fade-up" data-aos-delay="400">
                        <div class="feature-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h3 class="feature-title">متابعة التقدم</h3>
                        <p class="feature-text">رؤية شاملة لتقدمك الدراسي مع رسوم بيانية وإحصائيات تساعدك على تحسين
                            أدائك</p>
                        <a href="#" class="feature-link">
                            <i class="fas fa-long-arrow-alt-left"></i>
                            اكتشف المزيد
                        </a>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="feature-card" data-aos="fade-up" data-aos-delay="500">
                        <div class="feature-icon">
                            <i class="fas fa-id-card"></i>
                        </div>
                        <h3 class="feature-title">البطاقة الطلابية</h3>
                        <p class="feature-text">تحقق من حالة بطاقتك الطلابية وحمّلها بسهولة باستخدام رقم الجوال فقط</p>
                        <a href="{{ route('card.check') }}" class="feature-link">
                            <i class="fas fa-long-arrow-alt-left"></i>
                            فحص البطاقة
                        </a>
                    </div>
                </div>
            </div>

            <div class="text-center mt-5" data-aos="fade-up" data-aos-delay="500">
                <a href="#" class="btn btn-primary">استكشف جميع المميزات</a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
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
                            <li><a href="#"><i class="fas fa-chevron-left"></i> الرئيسية</a></li>
                            <li><a href="#"><i class="fas fa-chevron-left"></i> عن النظام</a></li>
                            <li><a href="#"><i class="fas fa-chevron-left"></i> المميزات</a></li>
                            <li><a href="#"><i class="fas fa-chevron-left"></i> تواصل معنا</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="footer-widget footer-links">
                        <h5 class="footer-title">الخدمات</h5>
                        <ul>
                            <li><a href="#"><i class="fas fa-chevron-left"></i> تسجيل الحضور</a></li>
                            <li><a href="#"><i class="fas fa-chevron-left"></i> المواد العلمية</a></li>
                            <li><a href="#"><i class="fas fa-chevron-left"></i> الإعلانات</a></li>
                            <li><a href="#"><i class="fas fa-chevron-left"></i> متابعة التقدم</a></li>
                            <li><a href="{{ route('signatures.lookup') }}"><i class="fas fa-chevron-left"></i> توقيعات
                                    الطلاب</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="footer-widget">
                        <h5 class="footer-title">تواصل معنا</h5>
                        <ul class="footer-contact-info">
                            <li><i class="fas fa-map-marker-alt me-2"></i> شارع الجامعة، الطائف المملكة العربية
                                السعودية</li>
                            <li><i class="fas fa-phone-alt me-2"></i> +966 55 924 0830</li>
                            <li><i class="fas fa-envelope me-2"></i> info@salman-media.com</li>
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
</body>

</html>
