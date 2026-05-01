<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>بحث عن طالب - المتلقى الصحي الثاني</title>
    <style>
        body {
            font-family: 'Tajawal', Arial, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 20px;
            background-color: #f5f5f5;
        }

        .container {
            max-width: 800px;
            margin: 40px auto;
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            color: #101c82;
            margin-bottom: 30px;
        }

        .search-form {
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #333;
        }

        input[type="text"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
            box-sizing: border-box;
        }

        .btn {
            background-color: #101c82;
            color: white;
            border: none;
            padding: 14px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
            display: inline-block;
            text-align: center;
            text-decoration: none;
        }

        .btn:hover {
            background-color: #2c3ea0;
        }

        .btn-secondary {
            background-color: #6c757d;
            margin-top: 15px;
        }

        .btn-secondary:hover {
            background-color: #5a6268;
        }

        .alert {
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 4px;
            font-weight: 500;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .search-tips {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 4px;
            margin-top: 30px;
            border: 1px solid #e9ecef;
        }

        .search-tips h3 {
            margin-top: 0;
            color: #101c82;
        }
    </style>
    <!-- Google Font: Tajawal -->
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800;900&display=swap"
        rel="stylesheet">
</head>

<body>
    <div class="container">
        <h1>بحث متقدم عن طالب</h1>

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <div class="search-form">
            <form action="{{ route('students.search.submit') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="name">اسم الطالب (عربي أو إنجليزي)</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}"
                        placeholder="أدخل اسم الطالب">
                </div>

                <div class="form-group">
                    <label for="mobile">رقم الجوال</label>
                    <input type="text" name="mobile" id="mobile" value="{{ old('mobile') }}"
                        placeholder="أدخل رقم الجوال">
                </div>

                <div class="form-group">
                    <label for="id_number">رقم الهوية</label>
                    <input type="text" name="id_number" id="id_number" value="{{ old('id_number') }}"
                        placeholder="أدخل رقم الهوية">
                </div>

                <button type="submit" class="btn">بحث</button>
            </form>

            <a href="{{ route('signatures.lookup') }}" class="btn btn-secondary">العودة لصفحة البحث البسيط</a>

            <div class="search-tips">
                <h3>نصائح للبحث</h3>
                <ul>
                    <li>يمكنك البحث بأي من الخيارات أعلاه (لا يلزم ملء جميع الحقول)</li>
                    <li>البحث بالاسم يشمل البحث باللغتين العربية والإنجليزية</li>
                    <li>يمكن البحث بجزء من الرقم أو الاسم</li>
                </ul>
            </div>
        </div>
    </div>
</body>

</html>
