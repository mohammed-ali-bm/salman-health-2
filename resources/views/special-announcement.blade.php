@extends('layouts.app')

@section('title', 'تسجيل الدخول')

@section('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }

        .announcement-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 25px;
            backdrop-filter: blur(20px);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.1);
            margin: 100px auto 50px;
            max-width: 900px;
            position: relative;
            overflow: hidden;
        }

        .announcement-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: linear-gradient(90deg, #ff6b4a, #f093fb, #f5576c, #4facfe, #00f2fe);
            background-size: 300% 300%;
            animation: gradient 3s ease infinite;
        }

        @keyframes gradient {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        .announcement-header {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
            padding: 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .announcement-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: repeating-conic-gradient(from 0deg at 50% 50%, transparent 0deg, rgba(255, 255, 255, 0.05) 20deg, transparent 40deg);
            animation: rotate 20s linear infinite;
        }

        @keyframes rotate {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        .announcement-title {
            font-size: 2.5rem;
            font-weight: 900;
            margin-bottom: 15px;
            position: relative;
            z-index: 2;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .announcement-subtitle {
            font-size: 1.2rem;
            opacity: 0.9;
            position: relative;
            z-index: 2;
        }

        .announcement-content {
            padding: 50px 40px;
        }

        .instruction-item {
            background: linear-gradient(135deg, #f8f9fa, #ffffff);
            border-radius: 20px;
            padding: 25px;
            margin-bottom: 20px;
            border-left: 5px solid var(--primary);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }

        .instruction-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.8), transparent);
            transition: left 0.8s ease;
        }

        .instruction-item:hover::before {
            left: 100%;
        }

        .instruction-item:hover {
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            border-left-color: var(--accent);
        }

        .instruction-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 20px;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
            box-shadow: 0 8px 20px rgba(58, 12, 163, 0.3);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 8px 20px rgba(58, 12, 163, 0.3);
            }

            50% {
                box-shadow: 0 8px 20px rgba(58, 12, 163, 0.6);
            }

            100% {
                box-shadow: 0 8px 20px rgba(58, 12, 163, 0.3);
            }
        }

        .instruction-text {
            font-size: 1.1rem;
            line-height: 1.8;
            color: var(--gray-dark);
            font-weight: 500;
        }

        .important-note {
            background: linear-gradient(135deg, #ff6b4a, #f093fb);
            color: white;
            border-radius: 25px;
            padding: 30px;
            margin: 40px 0;
            text-align: center;
            position: relative;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(255, 107, 74, 0.3);
        }

        .important-note::before {
            content: '⚠️';
            font-size: 3rem;
            position: absolute;
            top: -10px;
            right: -10px;
            opacity: 0.2;
            animation: bounce 2s infinite;
        }

        @keyframes bounce {

            0%,
            20%,
            50%,
            80%,
            100% {
                transform: translateY(0);
            }

            40% {
                transform: translateY(-10px);
            }

            60% {
                transform: translateY(-5px);
            }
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

        .floating-element:nth-child(1) {
            top: 20%;
            left: 10%;
            animation-delay: 0s;
        }

        .floating-element:nth-child(2) {
            top: 60%;
            left: 80%;
            animation-delay: 1s;
        }

        .floating-element:nth-child(3) {
            top: 40%;
            left: 5%;
            animation-delay: 2s;
        }

        .floating-element:nth-child(4) {
            top: 80%;
            left: 70%;
            animation-delay: 3s;
        }

        .floating-element:nth-child(5) {
            top: 10%;
            left: 60%;
            animation-delay: 4s;
        }

        .floating-element:nth-child(6) {
            top: 70%;
            left: 20%;
            animation-delay: 5s;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px) rotate(0deg);
            }

            50% {
                transform: translateY(-20px) rotate(10deg);
            }
        }

        .footer-special {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary));
            color: white;
            text-align: center;
            padding: 30px;
            border-radius: 0 0 25px 25px;
            margin-top: 40px;
        }

        .btn-acknowledge {
            background: linear-gradient(135deg, #06d6a0, #149dd6);
            border: none;
            border-radius: 50px;
            padding: 15px 40px;
            font-weight: 700;
            font-size: 1.1rem;
            color: white;
            box-shadow: 0 10px 25px rgba(6, 214, 160, 0.3);
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-acknowledge::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.6s ease;
        }

        .btn-acknowledge:hover::before {
            left: 100%;
        }

        .btn-acknowledge:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 15px 35px rgba(6, 214, 160, 0.4);
        }

        .btn-student-login {
            background: linear-gradient(135deg, #667eea, #764ba2);
            border: none;
            border-radius: 50px;
            padding: 15px 40px;
            font-weight: 700;
            font-size: 1.1rem;
            color: white;
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-student-login::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.6s ease;
        }

        .btn-student-login:hover::before {
            left: 100%;
        }

        .btn-student-login:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 15px 35px rgba(102, 126, 234, 0.4);
        }

        @media (max-width: 768px) {
            .announcement-container {
                margin: 80px 15px 30px;
                border-radius: 20px;
            }

            .announcement-header,
            .announcement-content {
                padding: 30px 25px;
            }

            .announcement-title {
                font-size: 2rem;
            }

            .instruction-item {
                padding: 20px;
            }

            .clock-time {
                font-size: 2.5rem;
            }
        }
    </style>
@endsection

@section('content')
    <div class="floating-elements">
        <div class="floating-element">📚</div>
        <div class="floating-element">⏰</div>
        <div class="floating-element">📝</div>
        <div class="floating-element">☕</div>
        <div class="floating-element">🎓</div>
        <div class="floating-element">📱</div>
    </div>

    <div class="container">
        <div class="announcement-container animate__animated animate__fadeInUp">
            <div class="announcement-header">
                <h1 class="announcement-title animate__animated animate__bounceIn animate__delay-1s">
                    المتلقى الصحي الثاني
                </h1>
                <p class="announcement-subtitle animate__animated animate__fadeInUp animate__delay-2s">
                    اهلا وسهلا بك في منصة الدبلوم
                </p>
            </div>


            <div class="text-center my-4  mx-auto">
                <button class="btn btn-student-login animate__animated animate__heartBeat animate__delay-8s"
                    data-bs-toggle="modal" data-bs-target="#studentLoginModal">
                    <i class="fas fa-user-graduate me-2"></i>
                    اضغط للدخول إلى حسابك وعرض بياناتك
                </button>
            </div>
            {{--
            <div class="announcement-content">
                <div class="clock-display animate__animated animate__zoomIn animate__delay-1s">
                    <div class="clock-time">4:00 مساءً</div>
                    <div class="clock-label">موعد بداية كل يوم </div>
                </div>
                <div class="clock-display animate__animated animate__zoomIn animate__delay-1s">
                    <div class="clock-time">جمعية اليقظة النسائية </div>
                    <div class="clock-label">موقع المتلقى الصحي الثاني</div>

                    <a href="https://maps.app.goo.gl/ZdFezinujcdhU7EEA?g_st=ipc" target="_blank"
                        class="btn btn-primary">اضغط لفتح الموقع</a>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="instruction-item animate__animated animate__fadeInRight animate__delay-2s"
                            data-aos="fade-up" data-aos-delay="100">
                            <div class="instruction-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="instruction-text">
                                يرجى الحضور عند الساعة <strong>4 عصراً</strong> والاستعداد لبداية الجلسة التدريبية
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <div class="instruction-item animate__animated animate__fadeInLeft animate__delay-2s"
                            data-aos="fade-up" data-aos-delay="200">
                            <div class="instruction-icon">
                                <i class="fas fa-door-closed"></i>
                            </div>
                            <div class="instruction-text">
                                آخر موعد للدخول سيكون <strong>4:20 دقيقة</strong> وبعدها سيتم احتساب الغياب
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <div class="instruction-item animate__animated animate__fadeInRight animate__delay-3s"
                            data-aos="fade-up" data-aos-delay="300">
                            <div class="instruction-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <div class="instruction-text">
                                يرجى التعاون مع المنظمين والجلوس في الأماكن المخصصة لكم نظراً لكثرة المتدربين
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <div class="instruction-item animate__animated animate__fadeInLeft animate__delay-3s"
                            data-aos="fade-up" data-aos-delay="400">
                            <div class="instruction-icon">
                                <i class="fas fa-coffee"></i>
                            </div>
                            <div class="instruction-text">
                                يوجد نقطة بيع للقهوة لمن أراد الاستمتاع بمشروب منعش أثناء الاستراحة
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <div class="instruction-item animate__animated animate__fadeInRight animate__delay-4s"
                            data-aos="fade-up" data-aos-delay="500">
                            <div class="instruction-icon">
                                <i class="fas fa-qrcode"></i>
                            </div>
                            <div class="instruction-text">
                                التحضير سيكون بالباركود الخاص على بطاقة كل متدرب - تأكد من إحضار بطاقتك
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <div class="instruction-item animate__animated animate__fadeInLeft animate__delay-4s"
                            data-aos="fade-up" data-aos-delay="600">
                            <div class="instruction-icon">
                                <i class="fas fa-ban"></i>
                            </div>
                            <div class="instruction-text">
                                يمنع الخروج أو مغادرة القاعة إلا بعد أخذ الإذن من المشرفين
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <div class="instruction-item animate__animated animate__fadeInRight animate__delay-5s"
                            data-aos="fade-up" data-aos-delay="700">
                            <div class="instruction-icon">
                                <i class="fas fa-pencil-alt"></i>
                            </div>
                            <div class="instruction-text">
                                يرجى إحضار دفاتر وأقلام للكتابة وتدوين الملاحظات المهمة
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <div class="instruction-item animate__animated animate__fadeInLeft animate__delay-5s"
                            data-aos="fade-up" data-aos-delay="800">
                            <div class="instruction-icon">
                                <i class="fas fa-camera"></i>
                            </div>
                            <div class="instruction-text">
                                سيكون هناك تصوير داخل وخارج القاعة لتوثيق الأنشطة والفعاليات
                            </div>
                        </div>
                    </div>
                </div>

                <div class="important-note animate__animated animate__pulse animate__delay-6s">
                    <h4 style="margin-bottom: 15px; font-weight: 800;">⚠️ تنبيه هام</h4>
                    <p style="margin: 0; font-size: 1.1rem; line-height: 1.6;">
                        الالتزام بهذه التعليمات ضروري لضمان سير المتلقى الصحي الثاني بسلاسة وتحقيق أقصى استفادة للجميع
                    </p>
                </div>
            </div> --}}

            {{-- <div class="footer-special">
                <h5 style="margin-bottom: 20px; font-weight: 700;">🎯 نتطلع لرؤيتكم جميعاً</h5>
                <p style="margin-bottom: 25px; opacity: 0.9;"> منصة المتلقى الصحي الثاني- رحلة تعلم ممتعة ومثمرة</p>
                <div class="d-flex gap-3 justify-content-center flex-wrap">
                    <button class="btn btn-acknowledge animate__animated animate__heartBeat animate__delay-7s"
                        onclick="acknowledgeInstructions()">
                        <i class="fas fa-check-circle me-2"></i>
                        فهمت التعليمات
                    </button>

                </div>
            </div> --}}
        </div>
    </div>

    <!-- Student Login Modal -->
    <div class="modal fade" id="studentLoginModal" tabindex="-1" aria-labelledby="studentLoginModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 20px; border: none; overflow: hidden;">
                <div class="modal-header"
                    style="background: linear-gradient(135deg, #667eea, #764ba2); color: white; border-bottom: none;">
                    <h5 class="modal-title fw-bold" id="studentLoginModalLabel">
                        <i class="fas fa-user-graduate me-2"></i>
                        دخول المتدرب
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="text-center mb-4">
                        <div
                            style="width: 80px; height: 80px; background: linear-gradient(135deg, #667eea, #764ba2); border-radius: 50%; margin: 0 auto 20px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-mobile-alt" style="font-size: 2rem; color: white;"></i>
                        </div>
                        <h6 class="mb-3">أدخل رقم هاتفك للوصول إلى حسابك</h6>
                        <p class="text-muted small">قم بتجربة الرقم مع الصفر وبدون الصفر (05xxxxxxxx , 5xxxxxxxx)</p>
                    </div>

                    <form id="studentLoginForm">
                        @csrf
                        <div class="mb-4">
                            <label for="mobile" class="form-label fw-bold">رقم الهاتف</label>
                            <div class="input-group">
                                <span class="input-group-text"
                                    style="background: linear-gradient(135deg, #f8f9fa, #e9ecef); border: 2px solid #dee2e6; border-left: none;">
                                    <i class="fas fa-phone text-primary"></i>
                                </span>
                                <input type="tel" class="form-control" id="mobile" name="mobile" placeholder="5xxxxxxxx"
                                    required
                                    style="border: 2px solid #dee2e6; border-right: none; padding: 12px 15px; font-size: 1.1rem;"
                                    pattern="^(?:5[0-9]{8}|05[0-9]{8})$"
                                    title="يرجى إدخال رقم هاتف صحيح: 5xxxxxxxx أو 05xxxxxxxx">
                            </div>
                            <small class="text-muted">مثال: 501234567 أو 0501234567</small>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary"
                                style="background: linear-gradient(135deg, #667eea, #764ba2); border: none; border-radius: 10px; padding: 12px; font-weight: 600; font-size: 1.1rem;">
                                <i class="fas fa-sign-in-alt me-2"></i>
                                <span id="loginButtonText">دخول</span>
                                <span id="loginSpinner" class="spinner-border spinner-border-sm ms-2"
                                    style="display: none;"></span>
                            </button>
                        </div>
                    </form>

                    <!-- Error Alert -->
                    <div id="loginError" class="alert alert-danger mt-3" style="display: none; border-radius: 10px;">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <span id="loginErrorText">رقم الهاتف غير مسجل في النظام قم بتجربة الرقم مع الصفر وبدون الصفر
                            (05xxxxxxxx , 5xxxxxxxx)</span>
                    </div>
                </div>
                <div class="modal-footer justify-content-center"
                    style="border-top: 1px solid #dee2e6; background: #f8f9fa;">
                    <small class="text-muted">
                        <i class="fas fa-shield-alt me-1 text-success"></i>
                        معلوماتك محمية وآمنة
                    </small>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        function acknowledgeInstructions() {
            Swal.fire({
                title: 'شكراً لك!',
                text: 'تم تأكيد قراءة التعليمات بنجاح',
                icon: 'success',
                confirmButtonText: 'حسناً',
                confirmButtonColor: '#06d6a0',
                background: '#fff',
                customClass: {
                    title: 'swal-title-arabic',
                    content: 'swal-content-arabic',
                    confirmButton: 'swal-button-arabic'
                }
            });
        }

        // Add SweetAlert2
        const script = document.createElement('script');
        script.src = 'https://cdn.jsdelivr.net/npm/sweetalert2@11';
        document.head.appendChild(script);

        // Student Login Form Handler
        document.getElementById('studentLoginForm').addEventListener('submit', function (e) {
            e.preventDefault();

            const mobile = document.getElementById('mobile').value;
            const loginButton = document.querySelector('#studentLoginForm button[type="submit"]');
            const loginButtonText = document.getElementById('loginButtonText');
            const loginSpinner = document.getElementById('loginSpinner');
            const loginError = document.getElementById('loginError');
            const modal = bootstrap.Modal.getInstance(document.getElementById('studentLoginModal'));

            // Show loading state
            loginButton.disabled = true;
            loginButtonText.textContent = 'جاري التحقق...';
            loginSpinner.style.display = 'inline-block';
            loginError.style.display = 'none';

            // Send login request
            fetch('{{ route('student.login.mobile') }}', {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    mobile: mobile
                })
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Show success message
                        Swal.fire({
                            title: 'مرحباً ' + data.student.name + '!',
                            text: 'تم تسجيل الدخول بنجاح',
                            icon: 'success',
                            confirmButtonText: 'متابعة',
                            confirmButtonColor: '#667eea',
                            background: '#fff',
                            customClass: {
                                title: 'swal-title-arabic',
                                content: 'swal-content-arabic',
                                confirmButton: 'swal-button-arabic'
                            }
                        }).then(() => {
                            // Redirect to student dashboard
                            window.location.href = '{{ route('student.dashboard') }}';
                        });
                    } else {
                        // Show error
                        loginError.style.display = 'block';
                        document.getElementById('loginErrorText').textContent = data.message ||
                            'رقم الهاتف غير مسجل في النظام';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    loginError.style.display = 'block';
                    document.getElementById('loginErrorText').textContent =
                        'حدث خطأ في الاتصال، يرجى المحاولة مرة أخرى';
                })
                .finally(() => {
                    // Reset button state
                    loginButton.disabled = false;
                    loginButtonText.textContent = 'دخول';
                    loginSpinner.style.display = 'none';
                });
        });

        // Add some dynamic effects
        document.addEventListener('DOMContentLoaded', function () {
            // Animate clock
            setInterval(function () {
                const clockIcon = document.querySelector('.fa-clock');
                if (clockIcon) {
                    clockIcon.style.transform = 'rotate(360deg)';
                    setTimeout(() => {
                        clockIcon.style.transform = 'rotate(0deg)';
                    }, 1000);
                }
            }, 5000);

            // Add hover effects to instruction items
            const instructionItems = document.querySelectorAll('.instruction-item');
            instructionItems.forEach(item => {
                item.addEventListener('mouseenter', function () {
                    this.style.borderLeftColor = '#ff6b4a';
                });

                item.addEventListener('mouseleave', function () {
                    this.style.borderLeftColor = 'var(--primary)';
                });
            });
        });
    </script>

    <style>
        .swal-title-arabic {
            font-family: 'Tajawal', sans-serif !important;
            font-weight: 700 !important;
        }

        .swal-content-arabic {
            font-family: 'Tajawal', sans-serif !important;
            font-size: 1.1rem !important;
        }

        .swal-button-arabic {
            font-family: 'Tajawal', sans-serif !important;
            font-weight: 600 !important;
        }
    </style>
@endsection