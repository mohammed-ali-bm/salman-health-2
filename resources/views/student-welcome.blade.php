@extends('layouts.app')

@section('title', 'مرحباً بك')

@section('content')
    <!-- Page Header -->
    <header class="page-header">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <h1 class="page-title" data-aos="fade-right">مرحباً {{ $student->name }}</h1>
                    <p class="page-subtitle" data-aos="fade-right" data-aos-delay="100">نحن متحمسون لبدء رحلة التعلم معك</p>
                    <p>
                        ننتظركم بكل حب يوم السبت القادم بمسرح جمعية اليقظة النسائية
                    </p>
                </div>
                <div class="col-lg-6 d-flex justify-content-end align-items-center">
                    <div class="page-header-img" data-aos="fade-left">
                        <i class="fas fa-user-graduate fa-5x text-white opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="content-area">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="welcome-card" data-aos="fade-up">
                        <div class="text-center mb-4">
                            <i class="fas fa-star fa-3x text-warning mb-3"></i>
                            <h2 class="mb-3">أهلاً وسهلاً بك في منصة المتلقى الصحي الثاني</h2>
                            <p class="lead">نحن سعداء بانضمامك إلى مجتمعنا التعليمي. نتمنى لك رحلة تعليمية مميزة ومثمرة.
                            </p>
                        </div>

                        <div class="clock-display animate__animated animate__zoomIn animate__delay-1s">
                            <div class="clock-time">موقع المتلقى الصحي الثاني</div>
                            <div class="clock-label">جمعية اليقظة النسائية </div>

                            <a href="https://maps.app.goo.gl/ZdFezinujcdhU7EEA?g_st=ipc" target="_blank"
                                class="btn btn-primary">اضغط لفتح الموقع</a>
                        </div>


                        <div class="welcome-features">
                            <div class="row">
                                <div class="col-md-4 mb-4">
                                    <div class="feature-item text-center">
                                        <i class="fas fa-book-open fa-2x text-primary mb-3"></i>
                                        <h4>المواد العلمية</h4>
                                        <p>وصول سهل لجميع المواد والمصادر التعليمية</p>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-4">
                                    <div class="feature-item text-center">
                                        <i class="fas fa-calendar-check fa-2x text-success mb-3"></i>
                                        <h4>تسجيل الحضور</h4>
                                        <p>تسجيل حضورك بسهولة ومراقبة تقدمك</p>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-4">
                                    <div class="feature-item text-center">
                                        <i class="fas fa-bullhorn fa-2x text-info mb-3"></i>
                                        <h4>الإعلانات</h4>
                                        <p>اطلع على آخر المستجدات والإعلانات</p>
                                    </div>
                                </div>
                            </div>
                        </div>


                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('styles')
    <style>
        .welcome-card {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            padding: 40px;
            margin-top: -50px;
            position: relative;
            z-index: 2;
        }

        .feature-item {
            padding: 20px;
            border-radius: var(--border-radius);
            background: var(--light);
            transition: var(--transition);
        }

        .feature-item:hover {
            transform: translateY(-5px);
            box-shadow: var(--box-shadow);
        }

        .feature-item h4 {
            font-size: 1.2rem;
            margin: 15px 0;
            color: var(--primary);
        }

        .feature-item p {
            color: var(--gray);
            margin-bottom: 0;
        }



        .clock-display {
            background: linear-gradient(135deg, #4facfe, #00f2fe);
            color: white;
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            margin: 30px 0;
            box-shadow: 0 15px 35px rgba(79, 172, 254, 0.3);
        }

        .clock-time {
            font-size: 3rem;
            font-weight: 900;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .clock-label {
            font-size: 1.2rem;
            opacity: 0.9;
        }

        .floating-elements {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
        }

        .floating-element {
            position: absolute;
            font-size: 2rem;
            opacity: 0.1;
            animation: float 6s ease-in-out infinite;
        }
    </style>
@endsection
