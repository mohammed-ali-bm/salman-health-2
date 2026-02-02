@extends('layouts.admin')

@section('title', 'تقارير الحضور والغياب')

@section('content')
    <div class="container">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="admin-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="text-primary mb-2">
                                <i class="fas fa-chart-bar me-3"></i>
                                تقارير الحضور والغياب
                            </h2>
                            <p class="text-muted mb-0">تحليل شامل لسجلات الحضور والغياب</p>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.attendance.index') }}" class="btn btn-admin-outline">
                                <i class="fas fa-list me-2"></i>عرض الحضور
                            </a>
                            <a href="{{ route('admin.attendance.create') }}" class="btn btn-admin">
                                <i class="fas fa-plus me-2"></i>إضافة حضور
                            </a>
                            <a href="{{ route('admin.attendance.export', ['start_date' => $startDate, 'end_date' => $endDate]) }}"
                                class="btn btn-success">
                                <i class="fas fa-file-excel me-2"></i>تصدير Excel
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Date Range Filter -->
        <div class="row mb-4">
            <div class="col-md-8 mx-auto">
                <div class="admin-card">
                    <h5 class="text-primary mb-3">
                        <i class="fas fa-filter me-2"></i>
                        تصفية التقرير
                    </h5>
                    <form method="GET" action="{{ route('admin.attendance.report') }}">
                        <div class="row">
                            <div class="col-md-5">
                                <label for="start_date" class="form-label">من تاريخ:</label>
                                <input type="date" class="form-control" id="start_date" name="start_date"
                                    value="{{ $startDate }}" max="{{ today()->toDateString() }}">
                            </div>
                            <div class="col-md-5">
                                <label for="end_date" class="form-label">إلى تاريخ:</label>
                                <input type="date" class="form-control" id="end_date" name="end_date"
                                    value="{{ $endDate }}" max="{{ today()->toDateString() }}">
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button class="btn btn-admin w-100" type="submit">
                                    <i class="fas fa-search me-2"></i>تصفية
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Statistics Overview -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="icon">
                        <i class="fas fa-list-alt text-info"></i>
                    </div>
                    <div class="number">{{ $stats['total_records'] }}</div>
                    <div class="label">إجمالي السجلات</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="icon">
                        <i class="fas fa-check-circle text-success"></i>
                    </div>
                    <div class="number">{{ $stats['total_present'] }}</div>
                    <div class="label">حاضر</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="icon">
                        <i class="fas fa-times-circle text-danger"></i>
                    </div>
                    <div class="number">{{ $stats['total_absent'] }}</div>
                    <div class="label">غائب</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="icon">
                        <i class="fas fa-clock text-warning"></i>
                    </div>
                    <div class="number">{{ $stats['total_late'] }}</div>
                    <div class="label">متأخر</div>
                </div>
            </div>
        </div>

        <!-- Percentage Chart -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="admin-card">
                    <h5 class="text-primary mb-3">
                        <i class="fas fa-pie-chart me-2"></i>
                        توزيع نسب الحضور
                    </h5>
                    @if ($stats['total_records'] > 0)
                        @php
                            $presentPercentage = round(($stats['total_present'] / $stats['total_records']) * 100, 1);
                            $absentPercentage = round(($stats['total_absent'] / $stats['total_records']) * 100, 1);
                            $latePercentage = round(($stats['total_late'] / $stats['total_records']) * 100, 1);
                        @endphp
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-success">حاضر</span>
                                <span class="text-success fw-bold">{{ $presentPercentage }}%</span>
                            </div>
                            <div class="progress mb-2" style="height: 20px;">
                                <div class="progress-bar bg-success" style="width: {{ $presentPercentage }}%"></div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-danger">غائب</span>
                                <span class="text-danger fw-bold">{{ $absentPercentage }}%</span>
                            </div>
                            <div class="progress mb-2" style="height: 20px;">
                                <div class="progress-bar bg-danger" style="width: {{ $absentPercentage }}%"></div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-warning">متأخر</span>
                                <span class="text-warning fw-bold">{{ $latePercentage }}%</span>
                            </div>
                            <div class="progress mb-2" style="height: 20px;">
                                <div class="progress-bar bg-warning" style="width: {{ $latePercentage }}%"></div>
                            </div>
                        </div>
                    @else
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-chart-pie mb-3" style="font-size: 3rem;"></i>
                            <p>لا توجد بيانات للعرض</p>
                        </div>
                    @endif
                </div>
            </div>
            <div class="col-md-6">
                <div class="admin-card">
                    <h5 class="text-primary mb-3">
                        <i class="fas fa-info-circle me-2"></i>
                        معلومات إضافية
                    </h5>
                    <div class="list-group list-group-flush">
                        <div class="list-group-item d-flex justify-content-between">
                            <span>الفترة الزمنية:</span>
                            <strong>
                                {{ \Carbon\Carbon::parse($startDate)->locale('ar')->translatedFormat('d/m/Y') }} -
                                {{ \Carbon\Carbon::parse($endDate)->locale('ar')->translatedFormat('d/m/Y') }}
                            </strong>
                        </div>
                        <div class="list-group-item d-flex justify-content-between">
                            <span>عدد الأيام:</span>
                            <strong>{{ \Carbon\Carbon::parse($startDate)->diffInDays(\Carbon\Carbon::parse($endDate)) + 1 }}
                                يوم</strong>
                        </div>
                        <div class="list-group-item d-flex justify-content-between">
                            <span>وقت الحضور المحدد:</span>
                            <strong>قبل {{ \App\Models\Attendance::LATE_CUTOFF_TIME }}</strong>
                        </div>
                        @if ($stats['total_records'] > 0)
                            <div class="list-group-item d-flex justify-content-between">
                                <span>متوسط الحضور اليومي:</span>
                                <strong>{{ round($stats['total_records'] / (\Carbon\Carbon::parse($startDate)->diffInDays(\Carbon\Carbon::parse($endDate)) + 1), 1) }}</strong>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Detailed Records -->
        <div class="row">
            <div class="col-12">
                <div class="admin-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="text-primary mb-0">
                            <i class="fas fa-table me-2"></i>
                            تفاصيل السجلات
                        </h5>
                        <span class="badge bg-info">{{ $attendances->total() }} سجل</span>
                    </div>

                    @if ($attendances->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-admin mb-0">
                                <thead>
                                    <tr>
                                        <th>التاريخ</th>
                                        <th>الطالب</th>
                                        <th>الرقم الجامعي</th>
                                        <th>وقت الوصول</th>
                                        <th>الحالة</th>
                                        <th>ملاحظات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($attendances as $attendance)
                                        <tr>
                                            <td>
                                                <strong>{{ $attendance->date->locale('ar')->translatedFormat('d/m/Y') }}</strong>
                                                <br>
                                                <small
                                                    class="text-muted">{{ $attendance->date->locale('ar')->translatedFormat('l') }}</small>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="me-2">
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
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        @if ($attendances->hasPages())
                            <div class="d-flex justify-content-center mt-4">
                                {{ $attendances->appends(['start_date' => $startDate, 'end_date' => $endDate])->links() }}
                            </div>
                        @endif
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-chart-line text-muted mb-3" style="font-size: 4rem;"></i>
                            <h4 class="text-muted mb-3">لا توجد سجلات في هذه الفترة</h4>
                            <p class="text-muted mb-4">
                                لم يتم العثور على سجلات حضور للفترة المحددة
                            </p>
                            <a href="{{ route('admin.attendance.create') }}" class="btn btn-admin">
                                <i class="fas fa-plus me-2"></i>إضافة سجل حضور
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        // Set max end date to start date when start date changes
        document.getElementById('start_date').addEventListener('change', function() {
            document.getElementById('end_date').min = this.value;
        });

        // Set min start date to end date when end date changes
        document.getElementById('end_date').addEventListener('change', function() {
            document.getElementById('start_date').max = this.value;
        });
    </script>
@endsection
