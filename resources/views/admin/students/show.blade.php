@extends('layouts.admin')

@section('title', 'تفاصيل الطالب')

@section('content')
    <div class="students-content">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="admin-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="text-primary mb-2">
                                <i class="fas fa-user me-3"></i>
                                تفاصيل الطالب
                            </h2>
                            <p class="text-muted mb-0">عرض تفاصيل الطالب: {{ $student->name }}</p>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.students.edit', $student) }}" class="btn btn-admin">
                                <i class="fas fa-edit me-2"></i>تعديل البيانات
                            </a>
                            <a href="{{ route('admin.students.index') }}" class="btn btn-admin-outline">
                                <i class="fas fa-arrow-left me-2"></i>العودة للقائمة
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Student Information -->
        <div class="row mb-4">
            <div class="col-md-8">
                <div class="admin-card">
                    <div class="admin-card-header">
                        <h3><i class="fas fa-user me-2"></i>المعلومات الشخصية</h3>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">اسم الطالب</label>
                            <p class="h5">{{ $student->name }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">الاسم بالإنجليزية</label>
                            <p class="h5">{{ $student->name_en ?: 'غير محدد' }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">رقم الهوية</label>
                            <p class="h5"><code>{{ $student->id_number }}</code></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">رقم الجوال</label>
                            <p class="h5">{{ $student->mobile ?: 'غير محدد' }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">رقم البطاقة</label>
                            <p class="h5">{{ $student->card_id ?: 'غير محدد' }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">نوع التوقيع</label>
                            <p class="h5">
                                @if ($student->signature_type == 'draw')
                                    <span class="badge bg-success">رسم</span>
                                @elseif($student->signature_type == 'upload')
                                    <span class="badge bg-info">رفع ملف</span>
                                @elseif($student->signature_type == 'none')
                                    <span class="badge bg-secondary">بدون توقيع</span>
                                @else
                                    <span class="badge bg-warning">غير محدد</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label text-muted">موضع البصمة</label>
                            <p class="h5">{{ $student->fingerprint_position ?: 'غير محدد' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <!-- Student Token -->
                <div class="admin-card mb-4">
                    <div class="admin-card-header">
                        <h3><i class="fas fa-qrcode me-2"></i>رمز الطالب</h3>
                    </div>
                    <div class="text-center">
                        <div class="alert alert-info">
                            <code style="font-size: 1.1rem;">{{ $student->token }}</code>
                        </div>
                        <form action="{{ route('admin.students.regenerateToken', $student) }}" method="POST"
                            class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-warning"
                                onclick="return confirm('هل أنت متأكد من إنشاء رمز جديد؟')">
                                <i class="fas fa-sync me-1"></i>إنشاء رمز جديد
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Registration Info -->
                <div class="admin-card">
                    <div class="admin-card-header">
                        <h3><i class="fas fa-info-circle me-2"></i>معلومات التسجيل</h3>
                    </div>
                    <div class="mb-2">
                        <small class="text-muted">تاريخ التسجيل</small>
                        <p class="mb-0">{{ $student->created_at ? $student->created_at->locale('ar')->format('Y/m/d') : 'غير محدد' }}</p>
                    </div>
                    <div class="mb-2">
                        <small class="text-muted">وقت التسجيل</small>
                        <p class="mb-0">{{ $student->created_at ? $student->created_at->locale('ar')->format('H:i') : 'غير محدد' }}</p>
                    </div>
                    <div>
                        <small class="text-muted">آخر تحديث</small>
                        <p class="mb-0">{{ $student->updated_at ? $student->updated_at->locale('ar')->diffForHumans() : 'غير محدد' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Attendance Statistics -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="admin-card">
                    <div class="admin-card-header">
                        <h3><i class="fas fa-chart-bar me-2"></i>إحصائيات الحضور</h3>
                    </div>

                    <div class="admin-stats">
                        <div class="stat-card">
                            <div class="icon">
                                <i class="fas fa-calendar-check"></i>
                            </div>
                            <div class="number">{{ $attendanceStats['total'] }}</div>
                            <div class="label">إجمالي السجلات</div>
                        </div>
                        <div class="stat-card">
                            <div class="icon text-success">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="number">{{ $attendanceStats['present'] }}</div>
                            <div class="label">حاضر</div>
                        </div>
                        <div class="stat-card">
                            <div class="icon text-danger">
                                <i class="fas fa-times-circle"></i>
                            </div>
                            <div class="number">{{ $attendanceStats['absent'] }}</div>
                            <div class="label">غائب</div>
                        </div>
                        <div class="stat-card">
                            <div class="icon text-warning">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="number">{{ $attendanceStats['late'] }}</div>
                            <div class="label">متأخر</div>
                        </div>
                        <div class="stat-card">
                            <div class="icon text-info">
                                <i class="fas fa-percentage"></i>
                            </div>
                            <div class="number">{{ $attendanceStats['percentage'] }}%</div>
                            <div class="label">نسبة الحضور</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Attendance -->
        <div class="row">
            <div class="col-12">
                <div class="admin-card">
                    <div class="admin-card-header">
                        <h3><i class="fas fa-history me-2"></i>سجل الحضور الأخير</h3>
                    </div>

                    @if ($recentAttendance->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-admin mb-0">
                                <thead>
                                    <tr>
                                        <th>التاريخ</th>
                                        <th>الوقت</th>
                                        <th>الحالة</th>
                                        <th>الملاحظات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($recentAttendance as $attendance)
                                        <tr>
                                            <td>
                                                {{ $attendance->date->format('Y/m/d') }}
                                                <br>
                                                <small
                                                    class="text-muted">{{ $attendance->date->locale('ar')->format('l') }}</small>
                                            </td>
                                            <td>
                                                @if ($attendance->check_in_time)
                                                    {{ Carbon\Carbon::parse($attendance->check_in_time)->format('H:i') }}
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td>
                                                @if ($attendance->attended)
                                                    @if ($attendance->is_late)
                                                        <span class="badge bg-warning">
                                                            <i class="fas fa-clock me-1"></i>متأخر
                                                        </span>
                                                    @else
                                                        <span class="badge bg-success">
                                                            <i class="fas fa-check me-1"></i>حاضر
                                                        </span>
                                                    @endif
                                                @else
                                                    <span class="badge bg-danger">
                                                        <i class="fas fa-times me-1"></i>غائب
                                                    </span>
                                                @endif
                                            </td>
                                            <td>{{ $attendance->notes ?: '-' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-calendar-times text-muted mb-3" style="font-size: 3rem;"></i>
                            <h5 class="text-muted">لا يوجد سجل حضور</h5>
                            <p class="text-muted">لم يتم تسجيل أي حضور لهذا الطالب بعد</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
