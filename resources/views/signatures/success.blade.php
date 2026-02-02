<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تم إرسال التوقيع</title>
    <style>
        body {
            font-family: 'Tajawal', Arial, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 20px;
            background-color: #f5f5f5;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            color: #333;
        }

        .success-message {
            padding: 15px;
            background-color: #d4edda;
            color: #155724;
            border-radius: 4px;
            margin-bottom: 20px;
        }

        .student-info {
            margin-bottom: 20px;
            padding: 15px;
            background-color: #f9f9f9;
            border-radius: 4px;
        }

        .info-row {
            margin-bottom: 10px;
        }

        .info-label {
            font-weight: bold;
            display: inline-block;
            width: 100px;
        }

        .signature-container {
            margin: 20px 0;
            text-align: center;
        }

        .signature-image {
            max-width: 100%;
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 10px;
        }

        .btn {
            display: inline-block;
            background-color: #4CAF50;
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 4px;
            text-align: center;
            font-size: 16px;
            width: 100%;
            box-sizing: border-box;
        }

        .btn:hover {
            background-color: #45a049;
        }
    </style>
    <!-- Google Font: Tajawal -->
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800;900&display=swap"
        rel="stylesheet">
</head>

<body>
    <div class="container">
        <h1>تم إرسال التوقيع</h1>

        @if (session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        <div class="student-info">
            <div class="info-row">
                <span class="info-label">الاسم:</span>
                <span>{{ $student->name_en }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">الرقم:</span>
                <span>{{ $student->card_id }}</span>
            </div>
        </div>

        <div class="signature-container">
            <h2>التوقيع الخاص بك</h2>
            @if ($student->signature)
                <div class="info-row">
                    <span class="info-label">نوع التوقيع:</span>
                    <span>
                        @if ($student->signature_type == 'fingerprint')
                            بصمة الإصبع
                        @else
                            توقيع يدوي
                        @endif
                    </span>
                </div>
                <img src="{{ asset('storage/' . $student->signature) }}" alt="توقيع الطالب" class="signature-image">
            @else
                <p>لم يتم العثور على توقيع.</p>
            @endif
        </div>

        <a href="{{ route('signatures.lookup') }}" class="btn">العودة للبداية</a>
    </div>
</body>

</html>
