@extends('layouts.admin')

@section('title', 'إحصائيات النظام')

@section('content')
    <div class="system-content">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="admin-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="text-primary mb-2">
                                <i class="fas fa-chart-line me-3"></i>
                                إحصائيات النظام
                            </h2>
                            <p class="text-muted mb-0">نظرة شاملة على حالة النظام والبيانات</p>
                        </div>
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-admin-outline">
                            <i class="fas fa-arrow-left me-2"></i>العودة للوحة التحكم
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Student Statistics -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="admin-card">
                    <div class="admin-card-header">
                        <h3><i class="fas fa-users me-2"></i>إحصائيات الطلاب</h3>
                    </div>

                    <div class="admin-stats">
                        <div class="stat-card">
                            <div class="icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <div class="number">{{ $stats['students']['total'] }}</div>
                            <div class="label">إجمالي الطلاب</div>
                        </div>
                        <div class="stat-card">
                            <div class="icon text-success">
                                <i class="fas fa-user-check"></i>
                            </div>
                            <div class="number">{{ $stats['students']['registered'] }}</div>
                            <div class="label">طلاب مسجلين</div>
                        </div>
                        <div class="stat-card">
                            <div class="icon text-info">
                                <i class="fas fa-fingerprint"></i>
                            </div>
                            <div class="number">{{ $stats['students']['with_fingerprint'] }}</div>
                            <div class="label">طلاب بالبصمة</div>
                        </div>
                        <div class="stat-card">
                            <div class="icon text-warning">
                                <i class="fas fa-percentage"></i>
                            </div>
                            <div class="number">
                                {{ $stats['students']['total'] > 0 ? round(($stats['students']['registered'] / $stats['students']['total']) * 100, 1) : 0 }}%
                            </div>
                            <div class="label">نسبة التسجيل</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Attendance Statistics -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="admin-card">
                    <div class="admin-card-header">
                        <h3><i class="fas fa-calendar-check me-2"></i>إحصائيات الحضور</h3>
                    </div>

                    <div class="admin-stats">
                        <div class="stat-card">
                            <div class="icon">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                            <div class="number">{{ $stats['attendance']['total_records'] }}</div>
                            <div class="label">إجمالي سجلات الحضور</div>
                        </div>
                        <div class="stat-card">
                            <div class="icon text-primary">
                                <i class="fas fa-calendar-day"></i>
                            </div>
                            <div class="number">{{ $stats['attendance']['today'] }}</div>
                            <div class="label">حضور اليوم</div>
                        </div>
                        <div class="stat-card">
                            <div class="icon text-success">
                                <i class="fas fa-calendar-week"></i>
                            </div>
                            <div class="number">{{ $stats['attendance']['this_week'] }}</div>
                            <div class="label">حضور هذا الأسبوع</div>
                        </div>
                        <div class="stat-card">
                            <div class="icon text-info">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <div class="number">
                                {{ $stats['students']['total'] > 0 && $stats['attendance']['today'] > 0 ? round(($stats['attendance']['today'] / $stats['students']['total']) * 100, 1) : 0 }}%
                            </div>
                            <div class="label">نسبة حضور اليوم</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Materials & System Info -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="admin-card">
                    <div class="admin-card-header">
                        <h3><i class="fas fa-book me-2"></i>المواد التعليمية</h3>
                    </div>

                    <div class="row text-center">
                        <div class="col-6 mb-3">
                            <div class="border rounded p-3">
                                <h4 class="text-primary mb-1">{{ $stats['materials']['total'] }}</h4>
                                <small class="text-muted">إجمالي المواد</small>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="border rounded p-3">
                                <h4 class="text-info mb-1">{{ $stats['materials']['total_files'] }}</h4>
                                <small class="text-muted">إجمالي الملفات</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="admin-card">
                    <div class="admin-card-header">
                        <h3><i class="fas fa-server me-2"></i>معلومات النظام</h3>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted">إصدار PHP</label>
                        <p class="h6">{{ $stats['system']['php_version'] }}</p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted">إصدار Laravel</label>
                        <p class="h6">{{ $stats['system']['laravel_version'] }}</p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted">حجم قاعدة البيانات</label>
                        <p class="h6">{{ $stats['system']['database_size'] }}</p>
                    </div>

                    <div>
                        <label class="form-label text-muted">مساحة التخزين المستخدمة</label>
                        <p class="h6">{{ $stats['system']['storage_used'] }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row">
            <div class="col-12">
                <div class="admin-card">
                    <div class="admin-card-header">
                        <h3><i class="fas fa-tools me-2"></i>أدوات النظام</h3>
                    </div>

                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('admin.temp.mark-all-form') }}"
                                class="btn btn-outline-warning w-100 h-100 d-flex flex-column align-items-center justify-content-center p-3 text-decoration-none">
                                <i class="fas fa-users-check fa-2x mb-2"></i>
                                <span>تسجيل حضور جماعي</span>
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('admin.students.export') }}"
                                class="btn btn-outline-info w-100 h-100 d-flex flex-column align-items-center justify-content-center p-3 text-decoration-none">
                                <i class="fas fa-download fa-2x mb-2"></i>
                                <span>تصدير بيانات الطلاب</span>
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('admin.students.index') }}"
                                class="btn btn-outline-primary w-100 h-100 d-flex flex-column align-items-center justify-content-center p-3 text-decoration-none">
                                <i class="fas fa-users fa-2x mb-2"></i>
                                <span>إدارة الطلاب</span>
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('admin.attendance.index') }}"
                                class="btn btn-outline-success w-100 h-100 d-flex flex-column align-items-center justify-content-center p-3 text-decoration-none">
                                <i class="fas fa-calendar-check fa-2x mb-2"></i>
                                <span>إدارة الحضور</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Last Update Info -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    تم تحديث هذه الإحصائيات في: {{ now()->locale('ar')->format('Y/m/d H:i:s') }}
                    <br>
                    <small>يتم تحديث البيانات في الوقت الفعلي</small>
                </div>
            </div>
        </div>
    </div>
@endsection
