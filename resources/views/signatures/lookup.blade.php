<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام توقيعات الطلاب</title>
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

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        input[type="text"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
        }

        button {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
        }

        button:hover {
            background-color: #45a049;
        }

        .alert {
            padding: 10px;
            background-color: #f44336;
            color: white;
            margin-bottom: 15px;
            border-radius: 4px;
        }
    </style>
    <!-- Google Font: Tajawal -->
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800;900&display=swap"
        rel="stylesheet">
</head>

<body>
    <div class="container">
        <h1>نظام توقيعات الطلاب</h1>

        @if (session('error'))
            <div class="alert">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('signatures.find') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="student_id">أدخل رقم الطالب</label>
                <input type="text" name="student_id" id="student_id" value="{{ old('student_id') }}" required
                    placeholder="أدخل رقم الهوية أو رقم البطاقة">
            </div>

            <button type="submit">البحث عن الطالب</button>
        </form>

        @auth
            <div style="margin-top: 20px; text-align: center;">
                <a href="{{ route('students.search') }}" style="color: #101c82; text-decoration: none;">البحث المتقدم عن
                    طالب</a>
            </div>
        @endauth
    </div>
</body>

</html>
