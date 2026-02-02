<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تأكيد معلومات الطالب</title>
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

        .btn-back {
            background-color: #6c757d;
            margin-top: 10px;
        }

        .btn-back:hover {
            background-color: #5a6268;
        }
    </style>
    <!-- Google Font: Tajawal -->
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800;900&display=swap"
        rel="stylesheet">
</head>

<body>
    <div class="container">
        <h1>تأكيد معلوماتك</h1>

        <div class="student-info">
            <div class="info-row">
                <span class="info-label">الاسم:</span>
                <span>{{ $student->name }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">الرقم:</span>
                <span>{{ $student->card_id }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">الجوال:</span>
                <span>{{ $student->mobile ?: 'غير متوفر' }}</span>
            </div>
        </div>

        <p>يرجى التأكد من صحة هذه المعلومات قبل المتابعة للتوقيع.</p>

        <a href="{{ route('signatures.pad', $student->id) }}" class="btn">تأكيد والمتابعة للتوقيع</a>
        <a href="{{ route('signatures.lookup') }}" class="btn btn-back">رجوع</a>
    </div>
</body>

</html>
