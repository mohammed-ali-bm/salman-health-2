<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نتائج البحث - المتلقى الصحي الثاني</title>
    <style>
        body {
            font-family: 'Tajawal', Arial, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 20px;
            background-color: #f5f5f5;
        }

        .container {
            max-width: 1000px;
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

        .results-count {
            text-align: center;
            margin-bottom: 20px;
            color: #6c757d;
            font-size: 1.1rem;
        }

        .student-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        .student-table th,
        .student-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #e9ecef;
            text-align: right;
        }

        .student-table th {
            background-color: #f8f9fa;
            color: #101c82;
            font-weight: bold;
            border-top: 1px solid #dee2e6;
        }

        .student-table tr:hover {
            background-color: #f8f9fa;
        }

        .btn {
            background-color: #101c82;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            display: inline-block;
            text-align: center;
            text-decoration: none;
            margin-right: 5px;
        }

        .btn:hover {
            background-color: #2c3ea0;
        }

        .btn-primary {
            background-color: #4CAF50;
        }

        .btn-primary:hover {
            background-color: #45a049;
        }

        .btn-view {
            background-color: #17a2b8;
        }

        .btn-view:hover {
            background-color: #138496;
        }

        .btn-back {
            background-color: #6c757d;
            margin-top: 15px;
            padding: 14px 20px;
            font-size: 16px;
            width: 100%;
        }

        .btn-back:hover {
            background-color: #5a6268;
        }

        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }

        .badge-success {
            background-color: #d4edda;
            color: #155724;
        }

        .badge-danger {
            background-color: #f8d7da;
            color: #721c24;
        }
    </style>
    <!-- Google Font: Tajawal -->
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800;900&display=swap"
        rel="stylesheet">
</head>

<body>
    <div class="container">
        <h1>نتائج البحث</h1>

        <div class="results-count">
            تم العثور على {{ count($students) }} طالب
        </div>

        <table class="student-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>الاسم (عربي)</th>
                    <th>الاسم (إنجليزي)</th>
                    <th>رقم الهوية</th>
                    <th>رقم الجوال</th>
                    <th>رقم البطاقة</th>
                    <th>التوقيع</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($students as $student)
                    <tr>
                        <td>{{ $student->id }}</td>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->name_en }}</td>
                        <td>{{ $student->id_number ?: 'غير متوفر' }}</td>
                        <td>{{ $student->mobile ?: 'غير متوفر' }}</td>
                        <td>{{ $student->card_id ?: 'غير متوفر' }}</td>
                        <td>
                            @if ($student->signature)
                                <span class="badge badge-success">تم التوقيع</span>
                            @else
                                <span class="badge badge-danger">لم يتم التوقيع</span>
                            @endif
                        </td>
                        <td>
                            @if ($student->signature)
                                <a href="{{ route('signatures.success', $student->id) }}" class="btn btn-view">عرض
                                    التوقيع</a>
                            @else
                                <a href="{{ route('signatures.pad', $student->id) }}" class="btn btn-primary">إضافة
                                    توقيع</a>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <a href="{{ route('students.search') }}" class="btn btn-back">العودة للبحث</a>
    </div>
</body>

</html>
