@extends('layouts.admin')

@section('title', 'تعديل سجل الحضور')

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
                            <li class="breadcrumb-item active">تعديل: {{ $attendance->student->name }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>

        <!-- Edit Form -->
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="admin-card">
                    <div class="admin-card-header">
                        <h3>
                            <i class="fas fa-edit me-2"></i>
                            تعديل سجل الحضور
                        </h3>
                        <small class="text-muted">
                            آخر تحديث: {{ $attendance->updated_at->locale('ar')->diffForHumans() }}
                        </small>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger mb-4">
                            <h6><i class="fas fa-exclamation-triangle me-2"></i>يرجى تصحيح الأخطاء التالية:</h6>
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger mb-4">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            {{ session('error') }}
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('admin.attendance.update', $attendance) }}" method="POST" id="attendanceForm">
                        @csrf
                        @method('PUT')

                        <!-- Student Selection -->
                        <div class="mb-4">
                            <label for="student_id" class="form-label fw-bold">
                                <i class="fas fa-user me-2 text-primary"></i>
                                الطالب <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('student_id') is-invalid @enderror" id="student_id"
                                name="student_id" required>
                                <option value="">اختر الطالب...</option>
                                @foreach ($students as $student)
                                    <option value="{{ $student->id }}"
                                        {{ old('student_id', $attendance->student_id) == $student->id ? 'selected' : '' }}>
                                        {{ $student->name }} - {{ $student->id_number }}
                                    </option>
                                @endforeach
                            </select>
                            @error('student_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Date Selection -->
                        <div class="mb-4">
                            <label for="date" class="form-label fw-bold">
                                <i class="fas fa-calendar-alt me-2 text-primary"></i>
                                التاريخ <span class="text-danger">*</span>
                            </label>
                            <input type="date" class="form-control @error('date') is-invalid @enderror" id="date"
                                name="date" value="{{ old('date', $attendance->date->format('Y-m-d')) }}"
                                max="{{ today()->toDateString() }}" required>
                            @error('date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Attendance Status -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">
                                <i class="fas fa-check-circle me-2 text-primary"></i>
                                حالة الحضور <span class="text-danger">*</span>
                            </label>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="attended" id="attended_yes"
                                            value="1"
                                            {{ old('attended', $attendance->attended ? '1' : '0') == '1' ? 'checked' : '' }}
                                            onchange="toggleTimeFields()">
                                        <label class="form-check-label text-success fw-bold" for="attended_yes">
                                            <i class="fas fa-check-circle me-2"></i>حاضر
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="attended" id="attended_no"
                                            value="0"
                                            {{ old('attended', $attendance->attended ? '1' : '0') == '0' ? 'checked' : '' }}
                                            onchange="toggleTimeFields()">
                                        <label class="form-check-label text-danger fw-bold" for="attended_no">
                                            <i class="fas fa-times-circle me-2"></i>غائب
                                        </label>
                                    </div>
                                </div>
                            </div>
                            @error('attended')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Check-in Time (shown only when present) -->
                        <div class="mb-4" id="timeField">
                            <label for="check_in_time" class="form-label fw-bold">
                                <i class="fas fa-clock me-2 text-primary"></i>
                                وقت الوصول
                            </label>
                            <input type="time" class="form-control @error('check_in_time') is-invalid @enderror"
                                id="check_in_time" name="check_in_time"
                                value="{{ old('check_in_time', $attendance->check_in_time ? $attendance->check_in_time->format('H:i') : '') }}">
                            <div class="form-text">
                                <i class="fas fa-info-circle me-1"></i>
                                سيتم اعتبار الطالب متأخراً إذا وصل بعد الساعة
                                {{ \App\Models\Attendance::LATE_CUTOFF_TIME }}
                            </div>
                            @error('check_in_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Current Status Display -->
                        <div class="mb-4" id="currentStatus">
                            <div class="alert alert-info">
                                <strong>الحالة الحالية:</strong>
                                <span class="{{ $attendance->status_class }} fw-bold">
                                    {{ $attendance->status }}
                                    @if ($attendance->is_late)
                                        <i class="fas fa-clock ms-1"></i>
                                    @endif
                                </span>
                                @if ($attendance->check_in_time)
                                    - وقت الوصول: {{ $attendance->formatted_check_in_time }}
                                @endif
                            </div>
                        </div>

                        <!-- Notes -->
                        <div class="mb-4">
                            <label for="notes" class="form-label fw-bold">
                                <i class="fas fa-sticky-note me-2 text-primary"></i>
                                ملاحظات
                            </label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="3"
                                placeholder="أدخل أي ملاحظات إضافية (اختياري)">{{ old('notes', $attendance->notes) }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Late Warning -->
                        <div class="alert alert-warning" id="lateWarning" style="display: none;">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>تنبيه:</strong> الوقت المحدد يعتبر متأخراً (بعد
                            {{ \App\Models\Attendance::LATE_CUTOFF_TIME }})
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex gap-3 justify-content-end">
                            <a href="{{ route('admin.attendance.index', ['date' => $attendance->date->format('Y-m-d')]) }}"
                                class="btn btn-secondary">
                                <i class="fas fa-times me-2"></i>إلغاء
                            </a>
                            <button type="submit" class="btn btn-admin">
                                <i class="fas fa-save me-2"></i>حفظ التغييرات
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Quick Actions Sidebar -->
            <div class="col-lg-4">
                <div class="admin-card">
                    <div class="admin-card-header">
                        <h5>
                            <i class="fas fa-bolt me-2"></i>
                            إجراءات سريعة
                        </h5>
                    </div>
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.attendance.show', $attendance) }}" class="btn btn-admin-outline">
                            <i class="fas fa-eye me-2"></i>عرض التفاصيل
                        </a>
                        <a href="{{ route('admin.attendance.create') }}" class="btn btn-admin-outline">
                            <i class="fas fa-plus me-2"></i>إضافة سجل جديد
                        </a>
                        <hr>
                        <form action="{{ route('admin.attendance.destroy', $attendance) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger w-100"
                                onclick="return confirmDelete('هل أنت متأكد من حذف هذا السجل؟')">
                                <i class="fas fa-trash me-2"></i>حذف السجل
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        // Toggle time field based on attendance status
        function toggleTimeFields() {
            const attendedYes = document.getElementById('attended_yes').checked;
            const timeField = document.getElementById('timeField');
            const checkInTime = document.getElementById('check_in_time');

            if (attendedYes) {
                timeField.style.display = 'block';
                if (!checkInTime.value) {
                    checkInTime.value = '{{ now()->format('H:i') }}';
                }
                checkLateStatus();
            } else {
                timeField.style.display = 'none';
                checkInTime.value = '';
                document.getElementById('lateWarning').style.display = 'none';
            }
        }

        // Check if time is late and show warning
        function checkLateStatus() {
            const checkInTime = document.getElementById('check_in_time').value;
            const lateWarning = document.getElementById('lateWarning');
            const cutoffTime = '{{ \App\Models\Attendance::LATE_CUTOFF_TIME }}';

            if (checkInTime && checkInTime > cutoffTime) {
                lateWarning.style.display = 'block';
            } else {
                lateWarning.style.display = 'none';
            }
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            toggleTimeFields();

            // Add event listener for time change
            document.getElementById('check_in_time').addEventListener('change', checkLateStatus);
        });
    </script>
@endsection
