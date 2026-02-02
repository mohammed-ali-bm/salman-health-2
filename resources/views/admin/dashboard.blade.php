@extends('layouts.admin')

@section('title', 'لوحة التحكم')

@section('content')
    <div class="dashboard-content">
        <!-- Welcome Message -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="admin-card">
                    <h2 class="mb-3" style="color: var(--gray-900);">
                        <i class="fas fa-tachometer-alt me-3" style="color: var(--primary);"></i>
                        مرحباً بك في لوحة التحكم
                    </h2>
                    <p class="lead text-muted">
                        أهلاً وسهلاً {{ Auth::guard('admin')->user()->name }}، يمكنك من هنا إدارة جميع جوانب النظام
                        التعليمي.
                    </p>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="admin-stats">
            <div class="stat-card">
                <div class="icon">
                    <i class="fas fa-book"></i>
                </div>
                <div class="number">{{ $materialsCount ?? 0 }}</div>
                <div class="label">المواد التعليمية</div>
            </div>

            <div class="stat-card">
                <div class="icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="number">{{ $studentsCount ?? 0 }}</div>
                <div class="label">الطلاب المسجلين</div>
            </div>

            <div class="stat-card">
                <div class="icon">
                    <i class="fas fa-check-circle text-success"></i>
                </div>
                <div class="number">{{ $todayAttendance ?? 0 }}</div>
                <div class="label">حضور اليوم</div>
            </div>

            <div class="stat-card">
                <div class="icon">
                    <i class="fas fa-clock text-warning"></i>
                </div>
                <div class="number">{{ $todayLate ?? 0 }}</div>
                <div class="label">متأخر اليوم</div>
            </div>
        </div>

        <!-- Today's Attendance Overview -->
        @if ($todayTotal > 0)
            <div class="row mb-4">
                <div class="col-12">
                    <div class="admin-card">
                        <div class="admin-card-header">
                            <h3><i class="fas fa-chart-pie me-2"></i>نظرة عامة على حضور اليوم</h3>
                        </div>
                        <div class="row text-center">
                            <div class="col-md-3">
                                <div class="text-info">
                                    <i class="fas fa-list-alt d-block mb-2" style="font-size: 2rem;"></i>
                                    <h4>{{ $todayTotal }}</h4>
                                    <small>إجمالي السجلات</small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="text-success">
                                    <i class="fas fa-check-circle d-block mb-2" style="font-size: 2rem;"></i>
                                    <h4>{{ $todayAttendance }}</h4>
                                    <small>حاضر</small>
                                    @if ($todayTotal > 0)
                                        <div class="progress mt-2" style="height: 8px;">
                                            <div class="progress-bar bg-success"
                                                style="width: {{ ($todayAttendance / $todayTotal) * 100 }}%"></div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="text-danger">
                                    <i class="fas fa-times-circle d-block mb-2" style="font-size: 2rem;"></i>
                                    <h4>{{ $todayAbsent }}</h4>
                                    <small>غائب</small>
                                    @if ($todayTotal > 0)
                                        <div class="progress mt-2" style="height: 8px;">
                                            <div class="progress-bar bg-danger"
                                                style="width: {{ ($todayAbsent / $todayTotal) * 100 }}%"></div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="text-warning">
                                    <i class="fas fa-clock d-block mb-2" style="font-size: 2rem;"></i>
                                    <h4>{{ $todayLate }}</h4>
                                    <small>متأخر</small>
                                    @if ($todayTotal > 0)
                                        <div class="progress mt-2" style="height: 8px;">
                                            <div class="progress-bar bg-warning"
                                                style="width: {{ ($todayLate / $todayTotal) * 100 }}%"></div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Quick Actions -->
        <div class="row">
            <div class="col-lg-6 mb-4">
                <div class="admin-card">
                    <div class="admin-card-header">
                        <h3><i class="fas fa-plus-circle me-2"></i>إجراءات سريعة</h3>
                    </div>
                    <div class="d-grid gap-3">
                        <a href="{{ route('admin.attendance.create') }}" class="btn btn-admin">
                            <i class="fas fa-calendar-check me-2"></i>تسجيل الحضور
                        </a>
                        <a href="{{ route('admin.materials.create') }}" class="btn btn-admin-outline">
                            <i class="fas fa-book me-2"></i>إضافة مادة تعليمية
                        </a>
                        <a href="{{ route('admin.attendance.report') }}" class="btn btn-admin-outline">
                            <i class="fas fa-chart-bar me-2"></i>تقارير الحضور
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 mb-4">
                <div class="admin-card">
                    <div class="admin-card-header">
                        <h3><i class="fas fa-chart-line me-2"></i>نظرة عامة</h3>
                    </div>
                    <div class="row text-center">
                        <div class="col-6 mb-3">
                            <div class="border-end">
                                <h4 class="text-primary">{{ date('d') }}</h4>
                                <small class="text-muted">اليوم</small>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <h4 class="text-success">{{ date('m') }}</h4>
                            <small class="text-muted">الشهر</small>
                        </div>
                        <div class="col-12">
                            <p class="text-muted mb-0">
                                <i class="fas fa-calendar me-2"></i>
                                {{ \Carbon\Carbon::now()->locale('ar')->translatedFormat('l، d F Y') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Access -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="admin-card">
                    <div class="admin-card-header">
                        <h3><i class="fas fa-bolt me-2"></i>الوصول السريع</h3>
                    </div>

                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('admin.students.create') }}"
                                class="btn btn-admin w-100 h-100 d-flex flex-column align-items-center justify-content-center p-3 text-decoration-none">
                                <i class="fas fa-user-plus fa-2x mb-2"></i>
                                <span>إضافة طالب جديد</span>
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('admin.materials.create') }}"
                                class="btn btn-admin-outline w-100 h-100 d-flex flex-column align-items-center justify-content-center p-3 text-decoration-none">
                                <i class="fas fa-book-plus fa-2x mb-2"></i>
                                <span>إضافة مادة تعليمية</span>
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('admin.attendance.index') }}"
                                class="btn btn-admin-outline w-100 h-100 d-flex flex-column align-items-center justify-content-center p-3 text-decoration-none">
                                <i class="fas fa-calendar-check fa-2x mb-2"></i>
                                <span>إدارة الحضور</span>
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('admin.temp.mark-all-form') }}"
                                class="btn btn-outline-warning w-100 h-100 d-flex flex-column align-items-center justify-content-center p-3 text-decoration-none">
                                <i class="fas fa-users-check fa-2x mb-2"></i>
                                <span>تسجيل حضور جماعي</span>
                            </a>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('admin.temp.adjust-attendance-form') }}"
                                class="btn btn-outline-danger w-100 h-100 d-flex flex-column align-items-center justify-content-center p-3 text-decoration-none">
                                <i class="fas fa-sync-alt fa-2x mb-2"></i>
                                <span>تعديل سجلات الحضور</span>
                                <small class="text-muted mt-1">للطلاب ذوي الحضور 5+ أيام</small>
                            </a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('admin.temp.mark-absent-form') }}"
                                class="btn btn-outline-secondary w-100 h-100 d-flex flex-column align-items-center justify-content-center p-3 text-decoration-none">
                                <i class="fas fa-user-times fa-2x mb-2"></i>
                                <span>تسجيل غياب جماعي</span>
                                <small class="text-muted mt-1">لتاريخ محدد</small>
                            </a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('admin.system.stats') }}"
                                class="btn btn-outline-info w-100 h-100 d-flex flex-column align-items-center justify-content-center p-3 text-decoration-none">
                                <i class="fas fa-chart-pie fa-2x mb-2"></i>
                                <span>إحصائيات النظام</span>
                                <small class="text-muted mt-1">معلومات تفصيلية</small>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activities -->
        <div class="row">
            <div class="col-12">
                <div class="admin-card">
                    <div class="admin-card-header">
                        <h3><i class="fas fa-history me-2"></i>النشاطات الأخيرة</h3>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-admin mb-0">
                            <thead>
                                <tr>
                                    <th>النشاط</th>
                                    <th>المستخدم</th>
                                    <th>التاريخ</th>
                                    <th>الحالة</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <i class="fas fa-book text-primary me-2"></i>
                                        إضافة مادة تعليمية جديدة
                                    </td>
                                    <td>المدير</td>
                                    <td>{{ \Carbon\Carbon::now()->locale('ar')->diffForHumans() }}</td>
                                    <td>
                                        <span class="badge bg-success">مكتمل</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <i class="fas fa-user-plus text-info me-2"></i>
                                        تسجيل طالب جديد
                                    </td>
                                    <td>النظام</td>
                                    <td>{{ \Carbon\Carbon::now()->subHours(2)->locale('ar')->diffForHumans() }}</td>
                                    <td>
                                        <span class="badge bg-success">مكتمل</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <i class="fas fa-file-upload text-warning me-2"></i>
                                        رفع ملف جديد
                                    </td>
                                    <td>المدير</td>
                                    <td>{{ \Carbon\Carbon::now()->subHours(5)->locale('ar')->diffForHumans() }}</td>
                                    <td>
                                        <span class="badge bg-warning">معلق</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
