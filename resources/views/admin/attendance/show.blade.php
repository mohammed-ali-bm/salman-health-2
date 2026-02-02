@extends('layouts.admin')

@section('title', 'تفاصيل سجل الحضور')

@section('content')
    <div class="container">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="admin-card">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item">
                                <a href="{{ route('admin.dashboard') }}">لوحة التحكم</a>
                            </li>
                            <li class="breadcrumb-item">
                                <a href="{{ route('admin.attendance.index') }}">الحضور والغياب</a>
                            </li>
                            <li class="breadcrumb-item active">{{ $attendance->student->name }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>

        <!-- Attendance Details -->
        <div class="row">
            <div class="col-lg-8">
                <div class="admin-card">
                    <div class="admin-card-header">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h3>
                                    <i class="fas fa-calendar-check me-2"></i>
                                    تفاصيل سجل الحضور
                                </h3>
                                <small class="text-muted">
                                    <i class="fas fa-clock me-1"></i>
                                    تم الإنشاء:
                                    {{ $attendance->created_at->locale('ar')->translatedFormat('l، d F Y - H:i') }}
                                </small>
                            </div>
                            <div class="btn-group">
                                <a href="{{ route('admin.attendance.edit', $attendance) }}" class="btn btn-outline-warning">
                                    <i class="fas fa-edit me-2"></i>تعديل
                                </a>
                                <form action="{{ route('admin.attendance.destroy', $attendance) }}" method="POST"
                                    class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger"
                                        onclick="return confirmDelete('هل أنت متأكد من حذف هذا السجل؟')">
                                        <i class="fas fa-trash me-2"></i>حذف
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Student Information -->
                    <div class="mb-4">
                        <h5 class="text-primary mb-3">
                            <i class="fas fa-user me-2"></i>
                            معلومات الطالب
                        </h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="bg-light p-3 rounded">
                                    <strong>الاسم باللغة العربية:</strong><br>
                                    <span class="fs-5">{{ $attendance->student->name }}</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="bg-light p-3 rounded">
                                    <strong>الاسم باللغة الإنجليزية:</strong><br>
                                    <span class="fs-5">{{ $attendance->student->name_en ?: 'غير محدد' }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <div class="bg-light p-3 rounded">
                                    <strong>الرقم الجامعي:</strong><br>
                                    <code class="fs-5">{{ $attendance->student->id_number }}</code>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="bg-light p-3 rounded">
                                    <strong>رقم الهاتف:</strong><br>
                                    <span class="fs-5">{{ $attendance->student->mobile ?: 'غير محدد' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Attendance Details -->
                    <div class="mb-4">
                        <h5 class="text-primary mb-3">
                            <i class="fas fa-calendar-check me-2"></i>
                            تفاصيل الحضور
                        </h5>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="text-center p-4 border rounded">
                                    <i class="fas fa-calendar-alt text-info mb-2" style="font-size: 2rem;"></i>
                                    <h6 class="text-muted">التاريخ</h6>
                                    <strong
                                        class="fs-5">{{ $attendance->date->locale('ar')->translatedFormat('d F Y') }}</strong>
                                    <br>
                                    <small
                                        class="text-muted">{{ $attendance->date->locale('ar')->translatedFormat('l') }}</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-center p-4 border rounded">
                                    @if ($attendance->attended)
                                        <i class="fas fa-check-circle text-success mb-2" style="font-size: 2rem;"></i>
                                    @else
                                        <i class="fas fa-times-circle text-danger mb-2" style="font-size: 2rem;"></i>
                                    @endif
                                    <h6 class="text-muted">الحالة</h6>
                                    <strong
                                        class="fs-5 {{ $attendance->status_class }}">{{ $attendance->status }}</strong>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-center p-4 border rounded">
                                    @if ($attendance->check_in_time)
                                        <i class="fas fa-clock text-primary mb-2" style="font-size: 2rem;"></i>
                                        <h6 class="text-muted">وقت الوصول</h6>
                                        <strong class="fs-5">{{ $attendance->formatted_check_in_time }}</strong>
                                        @if ($attendance->is_late)
                                            <br><small class="text-warning"><i class="fas fa-exclamation-triangle"></i>
                                                متأخر</small>
                                        @else
                                            <br><small class="text-success"><i class="fas fa-check"></i> في الوقت</small>
                                        @endif
                                    @else
                                        <i class="fas fa-question-circle text-muted mb-2" style="font-size: 2rem;"></i>
                                        <h6 class="text-muted">وقت الوصول</h6>
                                        <span class="text-muted">لم يسجل</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Late Information -->
                    @if ($attendance->is_late)
                        <div class="alert alert-warning">
                            <i class="fas fa-clock me-2"></i>
                            <strong>تأخير:</strong>
                            وصل الطالب بعد الوقت المحدد ({{ \App\Models\Attendance::LATE_CUTOFF_TIME }})
                            @if ($attendance->check_in_time)
                                @php
                                    $cutoffTime = \Carbon\Carbon::createFromFormat(
                                        'H:i',
                                        \App\Models\Attendance::LATE_CUTOFF_TIME,
                                    );
                                    $checkInTime = \Carbon\Carbon::parse($attendance->check_in_time);
                                    $lateDuration = $cutoffTime->diff($checkInTime);
                                @endphp
                                - التأخير:
                                {{ $lateDuration->h > 0 ? $lateDuration->h . ' ساعة و ' : '' }}{{ $lateDuration->i }}
                                دقيقة
                            @endif
                        </div>
                    @endif

                    <!-- Notes -->
                    @if ($attendance->notes)
                        <div class="mb-4">
                            <h5 class="text-primary mb-3">
                                <i class="fas fa-sticky-note me-2"></i>
                                ملاحظات
                            </h5>
                            <div class="bg-light p-3 rounded">
                                {{ $attendance->notes }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Record Information -->
                <div class="admin-card mb-4">
                    <div class="admin-card-header">
                        <h5>
                            <i class="fas fa-info-circle me-2"></i>
                            معلومات السجل
                        </h5>
                    </div>
                    <div class="list-group list-group-flush">
                        <div class="list-group-item d-flex justify-content-between">
                            <span><i class="fas fa-hashtag me-2 text-primary"></i>المعرف</span>
                            <strong>{{ $attendance->id }}</strong>
                        </div>
                        <div class="list-group-item d-flex justify-content-between">
                            <span><i class="fas fa-calendar-plus me-2 text-success"></i>تاريخ الإنشاء</span>
                            <strong>{{ $attendance->created_at->locale('ar')->translatedFormat('d/m/Y') }}</strong>
                        </div>
                        <div class="list-group-item d-flex justify-content-between">
                            <span><i class="fas fa-edit me-2 text-warning"></i>آخر تحديث</span>
                            <strong>{{ $attendance->updated_at->locale('ar')->translatedFormat('d/m/Y') }}</strong>
                        </div>
                        @if ($attendance->updated_at != $attendance->created_at)
                            <div class="list-group-item">
                                <small class="text-muted">
                                    <i class="fas fa-clock me-1"></i>
                                    آخر تحديث: {{ $attendance->updated_at->locale('ar')->diffForHumans() }}
                                </small>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="admin-card mb-4">
                    <div class="admin-card-header">
                        <h5>
                            <i class="fas fa-bolt me-2"></i>
                            إجراءات سريعة
                        </h5>
                    </div>
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.attendance.edit', $attendance) }}" class="btn btn-admin">
                            <i class="fas fa-edit me-2"></i>تعديل السجل
                        </a>
                        <a href="{{ route('admin.attendance.create') }}" class="btn btn-admin-outline">
                            <i class="fas fa-plus me-2"></i>إضافة سجل جديد
                        </a>
                        <a href="{{ route('admin.attendance.index', ['date' => $attendance->date->format('Y-m-d')]) }}"
                            class="btn btn-outline-secondary">
                            <i class="fas fa-list me-2"></i>عرض سجلات نفس اليوم
                        </a>
                    </div>
                </div>

                <!-- Student's Other Records -->
                <div class="admin-card">
                    <div class="admin-card-header">
                        <h5>
                            <i class="fas fa-history me-2"></i>
                            سجلات أخرى للطالب
                        </h5>
                    </div>
                    @php
                        $otherRecords = $attendance->student
                            ->attendances()
                            ->where('id', '!=', $attendance->id)
                            ->orderBy('date', 'desc')
                            ->limit(5)
                            ->get();
                    @endphp

                    @if ($otherRecords->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach ($otherRecords as $record)
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong>{{ $record->date->locale('ar')->translatedFormat('d/m') }}</strong>
                                        <br>
                                        <small
                                            class="text-muted">{{ $record->date->locale('ar')->translatedFormat('l') }}</small>
                                    </div>
                                    <div class="text-end">
                                        <span
                                            class="badge {{ $record->attended ? ($record->is_late ? 'bg-warning' : 'bg-success') : 'bg-danger' }}">
                                            {{ $record->status }}
                                        </span>
                                        @if ($record->check_in_time)
                                            <br><small class="text-muted">{{ $record->formatted_check_in_time }}</small>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="p-3">
                            <a href="{{ route('admin.attendance.index') }}?student_id={{ $attendance->student->id }}"
                                class="btn btn-sm btn-outline-primary w-100">
                                عرض جميع السجلات
                            </a>
                        </div>
                    @else
                        <div class="p-3 text-center text-muted">
                            <i class="fas fa-inbox mb-2" style="font-size: 2rem;"></i>
                            <p>لا توجد سجلات أخرى</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
