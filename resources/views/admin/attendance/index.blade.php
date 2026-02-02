@extends('layouts.admin')

@section('title', 'إدارة الحضور والغياب')

@section('content')
    <div class="attendance-content">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="admin-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="text-primary mb-2">
                                <i class="fas fa-calendar-check me-3"></i>
                                إدارة الحضور والغياب
                            </h2>
                            <p class="text-muted mb-0">مراقبة وإدارة حضور الطلاب اليومي</p>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.attendance.create') }}" class="btn btn-admin">
                                <i class="fas fa-plus me-2"></i>إضافة حضور
                            </a>
                            <a href="{{ route('admin.attendance.report') }}" class="btn btn-admin-outline">
                                <i class="fas fa-chart-bar me-2"></i>التقارير
                            </a>
                            <a href="{{ route('admin.attendance.export', ['start_date' => $selectedDate, 'end_date' => $selectedDate]) }}"
                                class="btn btn-success">
                                <i class="fas fa-file-excel me-2"></i>تصدير Excel لليوم
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Date Filter & Statistics -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="admin-card">
                    <h5 class="text-primary mb-3">
                        <i class="fas fa-calendar me-2"></i>
                        تصفية بالتاريخ
                    </h5>
                    <form method="GET" action="{{ route('admin.attendance.index') }}">
                        <div class="input-group">
                            <input type="date" class="form-control" name="date" value="{{ $selectedDate }}"
                                max="{{ today()->toDateString() }}">
                            <button class="btn btn-admin" type="submit">
                                <i class="fas fa-search me-2"></i>عرض
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-md-6">
                <div class="admin-card">
                    <h5 class="text-primary mb-3">
                        <i class="fas fa-chart-pie me-2"></i>
                        إحصائيات {{ \Carbon\Carbon::parse($selectedDate)->locale('ar')->translatedFormat('d F Y') }}
                    </h5>
                    <div class="row text-center">
                        <div class="col-3">
                            <div class="text-info">
                                <i class="fas fa-users d-block mb-1" style="font-size: 1.5rem;"></i>
                                <strong>{{ $stats['total'] }}</strong>
                                <small class="d-block">المجموع</small>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="text-success">
                                <i class="fas fa-check-circle d-block mb-1" style="font-size: 1.5rem;"></i>
                                <strong>{{ $stats['present'] }}</strong>
                                <small class="d-block">حاضر</small>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="text-danger">
                                <i class="fas fa-times-circle d-block mb-1" style="font-size: 1.5rem;"></i>
                                <strong>{{ $stats['absent'] }}</strong>
                                <small class="d-block">غائب</small>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="text-warning">
                                <i class="fas fa-clock d-block mb-1" style="font-size: 1.5rem;"></i>
                                <strong>{{ $stats['late'] }}</strong>
                                <small class="d-block">متأخر</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Success/Error Messages -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Attendance Records -->
        <div class="row">
            <div class="col-12">
                <div class="admin-card">
                    @if ($attendances->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-admin mb-0">
                                <thead>
                                    <tr>
                                        <th>الطالب</th>
                                        <th>الرقم الجامعي</th>
                                        <th>التاريخ</th>
                                        <th>وقت الوصول</th>
                                        <th>الحالة</th>
                                        <th>ملاحظات</th>
                                        <th>الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($attendances as $attendance)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="me-3">
                                                        @if ($attendance->attended)
                                                            <i class="fas fa-user-check text-success"></i>
                                                        @else
                                                            <i class="fas fa-user-times text-danger"></i>
                                                        @endif
                                                    </div>
                                                    <div>
                                                        <strong>{{ $attendance->student->name }}</strong>
                                                        @if ($attendance->student->name_en)
                                                            <br><small
                                                                class="text-muted">{{ $attendance->student->name_en }}</small>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <code>{{ $attendance->student->id_number }}</code>
                                            </td>
                                            <td>
                                                {{ \Carbon\Carbon::parse($attendance->date)->locale('ar')->translatedFormat('d/m/Y') }}
                                            </td>
                                            <td>
                                                @if ($attendance->check_in_time)
                                                    <span class="badge bg-info">
                                                        {{ $attendance->formatted_check_in_time }}
                                                    </span>
                                                @else
                                                    <span class="text-muted">لم يسجل</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="{{ $attendance->status_class }} fw-bold">
                                                    {{ $attendance->status }}
                                                    @if ($attendance->is_late)
                                                        <i class="fas fa-clock ms-1"></i>
                                                    @endif
                                                </span>
                                            </td>
                                            <td>
                                                @if ($attendance->notes)
                                                    <span title="{{ $attendance->notes }}">
                                                        {{ Str::limit($attendance->notes, 30) }}
                                                    </span>
                                                @else
                                                    <span class="text-muted">لا توجد</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('admin.attendance.show', $attendance) }}"
                                                        class="btn btn-sm btn-outline-info" title="عرض">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('admin.attendance.edit', $attendance) }}"
                                                        class="btn btn-sm btn-outline-warning" title="تعديل">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('admin.attendance.destroy', $attendance) }}"
                                                        method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger"
                                                            title="حذف"
                                                            onclick="return confirmDelete('هل أنت متأكد من حذف هذا السجل؟')">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        @if ($attendances->hasPages())
                            <div class="d-flex justify-content-center mt-4">
                                {{ $attendances->appends(['date' => $selectedDate])->links() }}
                            </div>
                        @endif
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-calendar-times text-muted mb-3" style="font-size: 4rem;"></i>
                            <h4 class="text-muted mb-3">لا توجد سجلات حضور</h4>
                            <p class="text-muted mb-4">
                                لم يتم تسجيل أي حضور لتاريخ
                                {{ \Carbon\Carbon::parse($selectedDate)->locale('ar')->translatedFormat('d F Y') }}
                            </p>
                            <a href="{{ route('admin.attendance.create') }}" class="btn btn-admin">
                                <i class="fas fa-plus me-2"></i>إضافة أول سجل حضور
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Late Cutoff Time Info -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>معلومة:</strong>
                    يعتبر الطالب متأخراً إذا وصل بعد الساعة {{ \App\Models\Attendance::LATE_CUTOFF_TIME }}
                </div>
            </div>
        </div>
    </div>
@endsection
