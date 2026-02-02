@extends('layouts.app')

@section('title', 'لوحة المتدرب - ' . $student->name)

@section('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }

        .dashboard-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 25px;
            backdrop-filter: blur(20px);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.1);
            margin: 50px auto;
            max-width: 1200px;
            position: relative;
            overflow: hidden;
        }

        .dashboard-header {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .dashboard-header::before {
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

        .student-avatar {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #f093fb, #f5576c);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            font-weight: bold;
            margin: 0 auto 20px;
            border: 4px solid rgba(255, 255, 255, 0.3);
            position: relative;
            z-index: 2;
        }

        .student-name {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 10px;
            position: relative;
            z-index: 2;
        }

        .student-id {
            font-size: 1.1rem;
            opacity: 0.9;
            position: relative;
            z-index: 2;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            padding: 30px;
        }

        .stat-card {
            background: linear-gradient(135deg, #f8f9fa, #ffffff);
            border-radius: 20px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            transition: all 0.3s ease;
        }

        .stat-card.present::before {
            background: linear-gradient(90deg, #10b981, #06d6a0);
        }

        .stat-card.absent::before {
            background: linear-gradient(90deg, #ef4444, #f87171);
        }

        .stat-card.late::before {
            background: linear-gradient(90deg, #f59e0b, #fbbf24);
        }

        .stat-card.percentage::before {
            background: linear-gradient(90deg, #8b5cf6, #a855f7);
        }

        .stat-card:hover {
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin: 0 auto 15px;
            color: white;
        }

        .stat-icon.present {
            background: linear-gradient(135deg, #10b981, #06d6a0);
        }

        .stat-icon.absent {
            background: linear-gradient(135deg, #ef4444, #f87171);
        }

        .stat-icon.late {
            background: linear-gradient(135deg, #f59e0b, #fbbf24);
        }

        .stat-icon.percentage {
            background: linear-gradient(135deg, #8b5cf6, #a855f7);
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 800;
            color: var(--gray-dark);
            margin-bottom: 5px;
        }

        .stat-label {
            color: var(--gray);
            font-weight: 500;
        }

        .section-card {
            background: white;
            border-radius: 20px;
            margin: 20px 30px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--gray-dark);
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #e5e7eb;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .attendance-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .attendance-table th,
        .attendance-table td {
            padding: 15px;
            text-align: right;
            border-bottom: 1px solid #e5e7eb;
        }

        .attendance-table th {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            font-weight: 600;
            color: var(--gray-dark);
        }

        .attendance-status {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
        }

        .status-present {
            background: rgba(16, 185, 129, 0.1);
            color: #065f46;
        }

        .status-absent {
            background: rgba(239, 68, 68, 0.1);
            color: #991b1b;
        }

        .status-late {
            background: rgba(245, 158, 11, 0.1);
            color: #92400e;
        }

        .material-card {
            background: linear-gradient(135deg, #f8fafc, #ffffff);
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 15px;
            border-left: 4px solid #667eea;
            transition: all 0.3s ease;
        }

        .material-card:hover {
            transform: translateX(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .material-title {
            font-weight: 600;
            color: var(--gray-dark);
            margin-bottom: 10px;
        }

        .material-description {
            color: var(--gray);
            font-size: 0.9rem;
            margin-bottom: 10px;
        }

        .material-files {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #667eea;
            font-size: 0.875rem;
        }

        /* New file styling */
        .material-header {
            margin-bottom: 20px;
        }

        .material-files-section {
            margin-top: 15px;
        }

        .files-header {
            color: #4f46e5;
            font-weight: 600;
            margin-bottom: 15px;
            font-size: 1rem;
        }

        .files-grid {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .file-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: rgba(255, 255, 255, 0.7);
            border: 1px solid rgba(102, 126, 234, 0.1);
            border-radius: 12px;
            padding: 16px;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .file-item:hover {
            background: rgba(255, 255, 255, 0.9);
            border-color: rgba(102, 126, 234, 0.3);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.15);
        }

        .file-info {
            display: flex;
            align-items: center;
            gap: 15px;
            flex: 1;
        }

        .file-icon {
            width: 45px;
            height: 45px;
            background: rgba(102, 126, 234, 0.1);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }

        .file-details {
            flex: 1;
        }

        .file-name {
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 4px;
            font-size: 0.95rem;
        }

        .file-meta {
            display: flex;
            gap: 10px;
            font-size: 0.8rem;
        }

        .file-size {
            color: #6b7280;
            background: rgba(107, 114, 128, 0.1);
            padding: 2px 8px;
            border-radius: 12px;
        }

        .file-extension {
            color: #4f46e5;
            background: rgba(79, 70, 229, 0.1);
            padding: 2px 8px;
            border-radius: 12px;
            font-weight: 600;
        }

        .file-actions {
            display: flex;
            gap: 8px;
        }

        .btn-file-action {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .btn-view {
            background: rgba(59, 130, 246, 0.1);
            color: #3b82f6;
            border: 1px solid rgba(59, 130, 246, 0.2);
        }

        .btn-view:hover {
            background: #3b82f6;
            color: white;
            transform: scale(1.05);
        }

        .btn-download {
            background: rgba(16, 185, 129, 0.1);
            color: #10b981;
            border: 1px solid rgba(16, 185, 129, 0.2);
        }

        .btn-download:hover {
            background: #10b981;
            color: white;
            transform: scale(1.05);
        }

        .no-files {
            text-align: center;
            padding: 30px;
            color: #9ca3af;
            font-size: 0.9rem;
        }

        .no-files i {
            font-size: 2rem;
            margin-bottom: 10px;
            display: block;
        }

        .text-purple {
            color: #8b5cf6 !important;
        }

        /* Marks Section Styles */
        .marks-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .mark-card {
            background: linear-gradient(135deg, #f8fafc, #ffffff);
            border-radius: 15px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 20px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            border-left: 4px solid #f59e0b;
            position: relative;
            overflow: hidden;
        }

        .mark-card::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, rgba(245, 158, 11, 0.1), rgba(245, 158, 11, 0.05));
            border-radius: 50%;
            transform: translate(20px, -20px);
        }

        .mark-card:hover {
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
            border-left-color: #d97706;
        }

        .mark-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #f59e0b, #d97706);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
            flex-shrink: 0;
            position: relative;
            z-index: 2;
        }

        .mark-details {
            flex: 1;
            position: relative;
            z-index: 2;
        }

        .mark-subject {
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 8px;
            font-size: 1rem;
            line-height: 1.4;
        }

        .mark-grade {
            font-size: 1.5rem;
            font-weight: 800;
            padding: 5px 15px;
            border-radius: 25px;
            display: inline-block;
            text-align: center;
            min-width: 60px;
        }

        .grade-a-plus {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
            position: relative;
        }

        .grade-a-plus::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.2), transparent);
            border-radius: 25px;
            transform: translate(-50%, -50%);
            pointer-events: none;
        }

        .logout-btn,
        .profile-btn {
            background: rgba(239, 68, 68, 0.9);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 10px 20px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            font-size: 0.9rem;
        }

        .profile-btn {
            background: rgba(102, 126, 234, 0.9);
        }

        .logout-btn:hover {
            background: rgba(239, 68, 68, 1);
            transform: scale(1.05);
        }

        .profile-btn:hover {
            background: rgba(102, 126, 234, 1);
            transform: scale(1.05);
            color: white;
            text-decoration: none;
        }

        @media (max-width: 768px) {
            .dashboard-container {
                margin: 20px 15px;
                border-radius: 20px;
            }

            .dashboard-header,
            .section-card {
                padding: 20px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .file-item {
                flex-direction: column;
                align-items: stretch;
                gap: 15px;
                padding: 20px;
            }

            .file-info {
                flex-direction: column;
                align-items: center;
                text-align: center;
                gap: 10px;
            }

            .file-details {
                text-align: center;
            }

            .file-actions {
                justify-content: center;
                gap: 15px;
            }

            .btn-file-action {
                width: 45px;
                height: 45px;
                font-size: 1rem;
                padding: 20px;
            }

            .student-name {
                font-size: 1.5rem;
            }

            .attendance-table {
                font-size: 0.875rem;
            }

            .marks-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .mark-card {
                padding: 15px;
                gap: 15px;
            }

            .mark-icon {
                width: 50px;
                height: 50px;
                font-size: 1.2rem;
            }

            .mark-subject {
                font-size: 0.9rem;
            }

            .mark-grade {
                font-size: 1.3rem;
                padding: 4px 12px;
                min-width: 50px;
            }
        }
    </style>
@endsection

@section('content')
    <div class="container">
        <div class="dashboard-container animate__animated animate__fadeInUp">
            <!-- Top Navigation Buttons -->
            <div style="position: absolute; top: 20px; left: 20px; z-index: 10; display: flex; gap: 10px;">
                <!-- Edit Profile Button -->
                <a href="{{ route('student.details.edit') }}" class="profile-btn" title="تعديل البيانات الشخصية">
                    <i class="fas fa-user-edit me-2"></i>
                    تعديل البيانات
                </a>

                <!-- Logout Button -->
                <form action="{{ route('student.logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="logout-btn">
                        <i class="fas fa-sign-out-alt me-2"></i>
                        تسجيل الخروج
                    </button>
                </form>
            </div>

            <!-- Dashboard Header -->
            <div class="dashboard-header">
                <div class="student-avatar">
                    {{ substr($student->name, 0, 1) }}
                </div>
                <h1 class="student-name">{{ $student->name }}</h1>
                <p class="student-id">رقم الهوية: {{ $student->id_number }}</p>
                <p class="student-id">الرقم الاكاديمي: {{ $student->card_id }}</p>
            </div>

 
            <div class="text-center  m-4 text-xl">
                <h1 class="announcement-title animate__animated animate__bounceIn animate__delay-1s">
                    دبلوم اللغة الانجليزية
                </h1>
                <p class="announcement-subtitle animate__animated animate__fadeInUp animate__delay-2s">
                    اهلا وسهلا بك في منصة الدبلوم

                    <br>سيتم الإعلان عن  موعد توزيع واستلام البطاقات بوقت لاحق
                    <br>

                </p>

                {{-- <p class="text-center  m-4 text-xl">


                    {!! nl2br('الاختبار من 70 درجة
                    تفصيل الإختبار :-
                    راح يكون 60 درجة على الإختبار الورقي
                    اللي هو 30 سؤال كل سؤال بدرجتين
                    وراح يكون 10 درجات على العملي

                    يجب أن يحصل الطالب على درجة 50
                    وذلك لضمان النجاح والحصول على الرخصه والشهادات') !!}
                    {{-- <a href="https://us06web.zoom.us/j/88095639024?pwd=elAhbimQyeZMbKeCiB80I9fAIk40zh5.1"
                        target="_blank">
                        https://us06web.zoom.us/j/88095639024?pwd=elAhbimQyeZMbKeCiB80I9AIk40zh5.1
                    </a> <br>
                    كود الدخول 688410 <br> -





                </p> --}}
            </div>

            <!-- Statistics Grid -->
            {{-- <div class="stats-grid">
                <div class="stat-card present animate__animated animate__fadeInUp animate__delay-1s">
                    <div class="stat-icon present">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-number">{{ $presentDays }}</div>
                    <div class="stat-label">أيام الحضور</div>
                </div>

                <div class="stat-card absent animate__animated animate__fadeInUp animate__delay-2s">
                    <div class="stat-icon absent">
                        <i class="fas fa-times-circle"></i>
                    </div>
                    <div class="stat-number">{{ $absentDays }}</div>
                    <div class="stat-label">أيام الغياب</div>
                </div>

                <div class="stat-card late animate__animated animate__fadeInUp animate__delay-3s">
                    <div class="stat-icon late">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-number">{{ $lateDays }}</div>
                    <div class="stat-label">أيام التأخير</div>
                </div>

                <div class="stat-card percentage animate__animated animate__fadeInUp animate__delay-4s">
                    <div class="stat-icon percentage">
                        <i class="fas fa-chart-pie"></i>
                    </div>
                    <div class="stat-number">{{ $attendancePercentage }}%</div>
                    <div class="stat-label">نسبة الحضور</div>
                </div>
            </div> --}}

            <!-- Attendance Records -->
            {{-- <div class="section-card animate__animated animate__fadeInUp animate__delay-5s">
                <h2 class="section-title">
                    <i class="fas fa-calendar-check" style="color: #667eea;"></i>
                    سجل الحضور
                </h2>

                @if ($attendanceRecords->count() > 0)
                <div class="table-responsive">
                    <table class="attendance-table">
                        <thead>
                            <tr>
                                <th>التاريخ</th>
                                <th>وقت الوصول</th>
                                <th>الحالة</th>
                                <th>ملاحظات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($attendanceRecords as $record)
                            <tr>
                                <td>{{ $record->date->format('Y/m/d') }}</td>
                                <td>
                                    @if ($record->check_in_time)
                                    {{ $record->formatted_check_in_time }}
                                    @else
                                    -
                                    @endif
                                </td>
                                <td>
                                    @if ($record->attended)
                                    @if ($record->is_late)
                                    <span class="attendance-status status-late">متأخر</span>
                                    @else
                                    <span class="attendance-status status-present">حاضر</span>
                                    @endif
                                    @else
                                    <span class="attendance-status status-absent">غائب</span>
                                    @endif
                                </td>
                                <td>{{ $record->notes ?: '-' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if ($attendanceRecords->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $attendanceRecords->links() }}
                </div>
                @endif
                @else
                <div class="text-center py-5">
                    <i class="fas fa-calendar-times text-muted mb-3" style="font-size: 4rem;"></i>
                    <h4 class="text-muted">لا توجد سجلات حضور</h4>
                    <p class="text-muted">لم يتم تسجيل أي حضور بعد</p>
                </div>
                @endif
            </div> --}}

            <!-- Marks Section -->
            @if ($canViewMarks)
                <div class="section-card animate__animated animate__fadeInUp animate__delay-5s">
                    <h2 class="section-title">
                        <i class="fas fa-trophy" style="color: #f59e0b;"></i>
                        درجاتك
                    </h2>

                    <div class="marks-grid">
                        <div class="mark-card">
                            <div class="mark-icon">
                                <i class="fas fa-user-md"></i>
                            </div>
                            <div class="mark-details">
                                <div class="mark-subject">الطب الشرعي</div>
                                <div class="mark-grade grade-a-plus">A+</div>
                            </div>
                        </div>

                        <div class="mark-card">
                            <div class="mark-icon">
                                <i class="fas fa-shield-virus"></i>
                            </div>
                            <div class="mark-details">
                                <div class="mark-subject">التعقيم الطبي</div>
                                <div class="mark-grade grade-a-plus">A+</div>
                            </div>
                        </div>

                        <div class="mark-card">
                            <div class="mark-icon">
                                <i class="fas fa-lightbulb"></i>
                            </div>
                            <div class="mark-details">
                                <div class="mark-subject">الابتكار الطبي</div>
                                <div class="mark-grade grade-a-plus">A+</div>
                            </div>
                        </div>

                        <div class="mark-card">
                            <div class="mark-icon">
                                <i class="fas fa-heartbeat"></i>
                            </div>
                            <div class="mark-details">
                                <div class="mark-subject">الـ BLS</div>
                                <div class="mark-grade grade-a-plus">A+</div>
                            </div>
                        </div>

                        <div class="mark-card">
                            <div class="mark-icon">
                                <i class="fas fa-notes-medical"></i>
                            </div>
                            <div class="mark-details">
                                <div class="mark-subject">التثقيف الصحي والأمراض المزمنة</div>
                                <div class="mark-grade grade-a-plus">A+</div>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                    {{-- <div class="section-card animate__animated animate__fadeInUp animate__delay-5s">
                        <h2 class="section-title">
                            <i class="fas fa-lock" style="color: #6b7280;"></i>
                            درجاتك
                        </h2>

                        <div class="text-center py-5">
                            <div style="font-size: 4rem; color: #6b7280; margin-bottom: 20px;">
                                <i class="fas fa-user-clock"></i>
                            </div>
                            <h4 style="color: #6b7280; margin-bottom: 15px;">الدرجات غير متاحة</h4>
                            <p style="color: #9ca3af; font-size: 1.1rem; line-height: 1.6;">
                                يجب أن تحضر على الأقل <strong>5 أيام</strong> من البرنامج التدريبي لعرض درجاتك.<br>
                                حضورك الحالي: <strong>{{ $presentDays }}</strong> من أصل {{ $totalAttendance }} يوم
                            </p>
                            @if ($presentDays < 5) <div
                                style="background: rgba(239, 68, 68, 0.1); color: #dc2626; padding: 15px; border-radius: 10px; margin-top: 20px; display: inline-block;">
                                <i class="fas fa-info-circle me-2"></i>
                                تحتاج إلى {{ 5 - $presentDays }} أيام حضور إضافية لعرض الدرجات
                        </div>
                        @endif
                    </div>
                </div> --}}
            @endif

        <!-- Materials Section -->
        <div class="section-card animate__animated animate__fadeInUp animate__delay-6s">
            <h2 class="section-title">
                <i class="fas fa-book" style="color: #10b981;"></i>
                المواد التعليمية
            </h2>

            @if ($materials->count() > 0)
                @foreach ($materials as $material)
                    <div class="material-card">
                        <div class="material-header">
                            <div class="material-title">{{ $material->name }}</div>
                            @if ($material->description)
                                <div class="material-description">{{ $material->description }}</div>
                            @endif
                        </div>

                        @if (count($material->files_list) > 0)
                            <div class="material-files-section">
                                <h6 class="files-header">
                                    <i class="fas fa-folder-open me-2"></i>
                                    الملفات المتاحة ({{ count($material->files_list) }})
                                </h6>
                                <div class="files-grid">
                                    @foreach ($material->files_list as $index => $file)
                                        <div class="file-item">
                                            <div class="file-info">
                                                <div class="file-icon">
                                                    @php
                                                        $extension = strtolower(
                                                            pathinfo($file['filename'], PATHINFO_EXTENSION),
                                                        );
                                                        $iconClass = match ($extension) {
                                                            'pdf' => 'fas fa-file-pdf text-danger',
                                                            'doc', 'docx' => 'fas fa-file-word text-primary',
                                                            'xls', 'xlsx' => 'fas fa-file-excel text-success',
                                                            'ppt', 'pptx' => 'fas fa-file-powerpoint text-warning',
                                                            'jpg',
                                                            'jpeg',
                                                            'png',
                                                            'gif'
                                                            => 'fas fa-file-image text-info',
                                                            'mp4', 'avi', 'mov' => 'fas fa-file-video text-purple',
                                                            'mp3', 'wav' => 'fas fa-file-audio text-secondary',
                                                            'zip', 'rar' => 'fas fa-file-archive text-dark',
                                                            default => 'fas fa-file text-muted',
                                                        };
                                                    @endphp
                                                    <i class="{{ $iconClass }}"></i>
                                                </div>
                                                <div class="file-details">
                                                    <div class="file-name">{{ $file['original_name'] }}</div>
                                                    <div class="file-meta">
                                                        @if (isset($file['size']))
                                                            <span class="file-size">
                                                                {{ number_format($file['size'] / 1024, 1) }} KB
                                                            </span>
                                                        @endif
                                                        <span class="file-extension">{{ strtoupper($extension) }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="file-actions">
                                                <a href="{{ route('student.material.download', [$material, $index]) }}?view=1"
                                                    target="_blank" class="btn-file-action btn-view" title="عرض الملف">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ asset('storage/materials/' . $file['filename']) }}"
                                                    class="btn-file-action btn-download" title="تحميل الملف"
                                                    download="{{ $file['original_name'] }}">
                                                    <i class="fas fa-download"></i>
                                                </a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <div class="no-files">
                                <i class="fas fa-folder-open text-muted"></i>
                                <span>لا توجد ملفات متاحة</span>
                            </div>
                        @endif
                    </div>
                @endforeach
            @else
                <div class="text-center py-5">
                    <i class="fas fa-book text-muted mb-3" style="font-size: 4rem;"></i>
                    <h4 class="text-muted">لا توجد مواد تعليمية</h4>
                    <p class="text-muted">لم يتم إضافة أي مواد تعليمية بعد</p>
                </div>
            @endif
        </div>
    </div>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Add hover effects to stat cards
            const statCards = document.querySelectorAll('.stat-card');
            statCards.forEach(card => {
                card.addEventListener('mouseenter', function () {
                    this.style.transform = 'translateY(-10px) scale(1.05)';
                });

                card.addEventListener('mouseleave', function () {
                    this.style.transform = 'translateY(-5px) scale(1.02)';
                });
            });

            // Add hover effects to material cards
            const materialCards = document.querySelectorAll('.material-card');
            materialCards.forEach(card => {
                card.addEventListener('mouseenter', function () {
                    this.style.borderLeftColor = '#10b981';
                });

                card.addEventListener('mouseleave', function () {
                    this.style.borderLeftColor = '#667eea';
                });
            });

            // Add hover effects to mark cards
            const markCards = document.querySelectorAll('.mark-card');
            markCards.forEach(card => {
                card.addEventListener('mouseenter', function () {
                    const icon = this.querySelector('.mark-icon');
                    const grade = this.querySelector('.mark-grade');

                    icon.style.transform = 'scale(1.1) rotate(5deg)';
                    grade.style.transform = 'scale(1.05)';
                });

                card.addEventListener('mouseleave', function () {
                    const icon = this.querySelector('.mark-icon');
                    const grade = this.querySelector('.mark-grade');

                    icon.style.transform = 'scale(1) rotate(0deg)';
                    grade.style.transform = 'scale(1)';
                });
            });

            // File action enhancements
            const downloadBtns = document.querySelectorAll('.btn-download');
            const viewBtns = document.querySelectorAll('.btn-view');

            downloadBtns.forEach(btn => {
                btn.addEventListener('click', function (e) {
                    const fileName = this.closest('.file-item').querySelector('.file-name')
                        .textContent;

                    // Add loading state
                    const originalIcon = this.innerHTML;
                    this.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                    this.style.pointerEvents = 'none';

                    // Reset button after delay
                    setTimeout(() => {
                        this.innerHTML = originalIcon;
                        this.style.pointerEvents = 'auto';
                    }, 2000);
                });
            });

            viewBtns.forEach(btn => {
                btn.addEventListener('click', function (e) {
                    const fileName = this.closest('.file-item').querySelector('.file-name')
                        .textContent;

                    // Add loading state
                    const originalIcon = this.innerHTML;
                    this.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

                    // Reset after opening
                    setTimeout(() => {
                        this.innerHTML = originalIcon;
                    }, 1000);
                });
            });
        });
    </script>
@endsection