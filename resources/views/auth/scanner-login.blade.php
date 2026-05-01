<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل دخول المحضر - المتلقى الصحي الثاني</title>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800;900&display=swap"
        rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #2563eb;
            --primary-light: #60a5fa;
            --primary-dark: #1d4ed8;
            --success: #10b981;
            --danger: #ef4444;
            --glass-bg: rgba(255, 255, 255, 0.12);
            --glass-border: rgba(255, 255, 255, 0.25);
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Tajawal', Arial, sans-serif;
            margin: 0;
            min-height: 100vh;
            color: #0f172a;
            background: radial-gradient(1000px 600px at 100% -10%, #dbeafe 10%, transparent 60%),
                radial-gradient(900px 700px at 0% 110%, #e0f2fe 10%, transparent 60%),
                linear-gradient(135deg, #eff6ff, #e0e7ff);
            display: grid;
            place-items: center;
            overflow: hidden;
        }

        /* Animated blobs */
        .blob {
            position: absolute;
            width: 420px;
            height: 420px;
            border-radius: 50%;
            filter: blur(40px);
            opacity: 0.35;
            animation: float 12s ease-in-out infinite;
            pointer-events: none;
        }

        .blob.one {
            background: #93c5fd;
            top: -80px;
            left: -80px;
        }

        .blob.two {
            background: #a7f3d0;
            bottom: -100px;
            right: -60px;
            animation-delay: -6s;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0) translateX(0) scale(1);
            }

            50% {
                transform: translateY(20px) translateX(-10px) scale(1.05);
            }
        }

        /* Glass card */
        .container {
            width: 100%;
            max-width: 520px;
            padding: 24px;
            position: relative;
        }

        .glass-card {
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            border-radius: 18px;
            padding: 28px;
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            box-shadow: 0 20px 60px rgba(2, 6, 23, 0.15);
            position: relative;
        }

        .brand {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 12px;
        }

        .brand .logo {
            display: grid;
            place-items: center;
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: #fff;
            box-shadow: 0 10px 20px rgba(37, 99, 235, 0.35);
        }

        h1 {
            margin: 8px 0 4px;
            text-align: center;
            font-weight: 800;
            font-size: 22px;
            color: #0f172a;
        }

        .subtitle {
            text-align: center;
            margin: 0 0 20px;
            color: #475569;
            font-size: 14px;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin: 0 auto 20px;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 12px;
            color: #065f46;
            background: rgba(16, 185, 129, 0.12);
            border: 1px solid rgba(16, 185, 129, 0.25);
        }

        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 700;
            color: #0f172a;
            font-size: 14px;
        }

        .input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.9);
            outline: none;
            font-size: 15px;
            transition: box-shadow .2s, border-color .2s, transform .05s;
        }

        .input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.15);
        }

        .input:active {
            transform: translateY(1px);
        }

        .btn {
            width: 100%;
            border: none;
            padding: 14px 18px;
            border-radius: 12px;
            cursor: pointer;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: #fff;
            font-weight: 800;
            letter-spacing: .3px;
            box-shadow: 0 12px 24px rgba(37, 99, 235, 0.35);
            transition: transform .08s ease, box-shadow .2s ease;
        }

        .btn:hover {
            box-shadow: 0 16px 28px rgba(37, 99, 235, 0.45);
        }

        .btn:active {
            transform: translateY(1px) scale(.995);
        }

        .alert {
            padding: 12px 14px;
            border-radius: 12px;
            border: 1px solid rgba(239, 68, 68, 0.25);
            background: rgba(239, 68, 68, 0.08);
            color: #991b1b;
            font-weight: 600;
            margin-bottom: 16px;
        }

        .footer-link {
            text-align: center;
            margin-top: 14px;
        }

        .footer-link a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 700;
        }

        .footer-link a:hover {
            text-decoration: underline;
        }

        /* Decorative shape corners */
        .corner {
            position: absolute;
            inset: -1px;
            pointer-events: none;
            border-radius: 18px;
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.16), rgba(255, 255, 255, 0));
            mask: radial-gradient(18px 18px at 18px 18px, #0000 98%, #000) top left,
                radial-gradient(18px 18px at 18px 18px, #0000 98%, #000) top right,
                radial-gradient(18px 18px at 18px 18px, #0000 98%, #000) bottom right,
                radial-gradient(18px 18px at 18px 18px, #0000 98%, #000) bottom left;
            -webkit-mask-composite: destination-out;
            mask-composite: exclude;
        }
    </style>
</head>

<body>
    <div class="blob one"></div>
    <div class="blob two"></div>

    <div class="container">
        <div class="glass-card">
            <div class="corner"></div>

            <div class="brand">
                <div class="logo"><i class="fas fa-qrcode"></i></div>
                <div>
                    <div class="badge"><i class="fas fa-user-shield"></i> منطقة حسابات المحضرين</div>
                    <h1>تسجيل دخول المحضر</h1>
                </div>
            </div>

            <p class="subtitle">قم بتسجيل الدخول للوصول إلى واجهة تسجيل الحضور</p>

            @if (session('error'))
                <div class="alert">
                    <i class="fas fa-circle-exclamation"></i>
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('scanner.login.submit') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="username">اسم المستخدم</label>
                    <input class="input" type="text" name="username" id="username" value="{{ old('username') }}"
                        required autofocus>
                </div>

                <div class="form-group">
                    <label for="password">كلمة المرور</label>
                    <input class="input" type="password" name="password" id="password" required>
                </div>

                <button type="submit" class="btn">
                    <i class="fas fa-right-to-bracket me-2"></i>
                    تسجيل الدخول
                </button>
            </form>

            <div class="footer-link">
                <a href="/">العودة للصفحة الرئيسية</a>
            </div>
        </div>
    </div>
</body>

</html>
