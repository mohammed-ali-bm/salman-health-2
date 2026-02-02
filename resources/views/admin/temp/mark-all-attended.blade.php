@extends('layouts.admin')

@section('title', 'تسجيل حضور جماعي')

@section('content')
    <div class="temp-content">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="admin-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="text-warning mb-2">
                                <i class="fas fa-exclamation-triangle me-3"></i>
                                تسجيل حضور جماعي (مؤقت)
                            </h2>
                            <p class="text-muted mb-0">أداة مؤقتة لتسجيل حضور جميع الطلاب لتاريخ محدد - للاختبار فقط</p>
                        </div>
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-admin-outline">
                            <i class="fas fa-arrow-left me-2"></i>العودة للوحة التحكم
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Warning Alert -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-warning">
                    <h5><i class="fas fa-exclamation-triangle me-2"></i>تحذير مهم</h5>
                    <ul class="mb-0">
                        <li>هذه الأداة مخصصة للاختبار وإدخال البيانات التجريبية فقط</li>
                        <li>ستقوم بتسجيل حضور جميع الطلاب ({{ $students }} طالب) للتاريخ المحدد</li>
                        <li>الطلاب الذين لديهم سجل حضور مسبق لنفس التاريخ لن يتأثروا</li>
                        <li>سيتم تسجيل جميع الطلاب كحاضرين وغير متأخرين</li>
                    </ul>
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
                <i class="fas fa-exclamation-circle me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Form -->
        <div class="row">
            <div class="col-md-6">
                <div class="admin-card">
                    <div class="admin-card-header">
                        <h3><i class="fas fa-calendar-check me-2"></i>تسجيل الحضور الجماعي</h3>
                    </div>

                    <form action="{{ route('admin.temp.mark-all-attended') }}" method="POST" id="markAllForm">
                        @csrf

                        <div class="mb-4">
                            <label for="date" class="form-label">التاريخ *</label>
                            <input type="date" class="form-control @error('date') is-invalid @enderror" id="date"
                                name="date" value="{{ old('date', today()->format('Y-m-d')) }}" required>
                            @error('date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">اختر التاريخ الذي تريد تسجيل الحضور له</div>
                        </div>

                        <div class="mb-4">
                            <label for="check_in_time" class="form-label">وقت الحضور</label>
                            <input type="time" class="form-control @error('check_in_time') is-invalid @enderror"
                                id="check_in_time" name="check_in_time" value="{{ old('check_in_time', '08:00') }}">
                            @error('check_in_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                الوقت الافتراضي هو 8:00 صباحاً (قبل وقت التأخير:
                                {{ \App\Models\Attendance::LATE_CUTOFF_TIME }})
                            </div>
                        </div>

                        <!-- Confirmation Checkbox -->
                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="confirm" name="confirm" required>
                                <label class="form-check-label" for="confirm">
                                    <strong>أؤكد أنني أفهم أن هذا الإجراء سيؤثر على سجلات الحضور</strong>
                                </label>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-warning" id="submitBtn" disabled>
                                <i class="fas fa-users-check me-2"></i>تسجيل حضور جميع الطلاب
                            </button>
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-2"></i>إلغاء
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-md-6">
                <!-- Statistics -->
                <div class="admin-card mb-4">
                    <div class="admin-card-header">
                        <h3><i class="fas fa-info-circle me-2"></i>معلومات النظام</h3>
                    </div>

                    <div class="row text-center">
                        <div class="col-6 mb-3">
                            <div class="border rounded p-3">
                                <h4 class="text-primary mb-1">{{ $students }}</h4>
                                <small class="text-muted">إجمالي الطلاب</small>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="border rounded p-3">
                                <h4 class="text-info mb-1">08:00</h4>
                                <small class="text-muted">وقت الحضور الافتراضي</small>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <h6>ما سيحدث عند التنفيذ:</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-2"></i>
                            إنشاء سجل حضور لكل طالب للتاريخ المحدد
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-2"></i>
                            تسجيل جميع الطلاب كحاضرين (attended = true)
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-2"></i>
                            عدم تسجيل أي طالب كمتأخر (is_late = false)
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-times text-warning me-2"></i>
                            تجاهل الطلاب الذين لديهم سجل مسبق لنفس التاريخ
                        </li>
                    </ul>
                </div>

                <!-- Quick Actions -->
                <div class="admin-card">
                    <div class="admin-card-header">
                        <h3><i class="fas fa-bolt me-2"></i>إجراءات سريعة</h3>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-outline-primary" onclick="setToday()">
                            <i class="fas fa-calendar-day me-2"></i>اليوم
                        </button>
                        <button type="button" class="btn btn-outline-info" onclick="setYesterday()">
                            <i class="fas fa-calendar-minus me-2"></i>أمس
                        </button>
                        <button type="button" class="btn btn-outline-secondary" onclick="setLastWeek()">
                            <i class="fas fa-calendar-week me-2"></i>الأسبوع الماضي
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const confirmCheckbox = document.getElementById('confirm');
            const submitBtn = document.getElementById('submitBtn');
            const form = document.getElementById('markAllForm');

            // Enable/disable submit button based on checkbox
            confirmCheckbox.addEventListener('change', function() {
                submitBtn.disabled = !this.checked;
            });

            // Confirm before submission
            form.addEventListener('submit', function(e) {
                if (!confirm(
                        'هل أنت متأكد من تسجيل حضور جميع الطلاب للتاريخ المحدد؟\nهذا الإجراء لا يمكن التراجع عنه.'
                    )) {
                    e.preventDefault();
                }
            });
        });

        // Quick date setters
        function setToday() {
            document.getElementById('date').value = new Date().toISOString().split('T')[0];
        }

        function setYesterday() {
            const yesterday = new Date();
            yesterday.setDate(yesterday.getDate() - 1);
            document.getElementById('date').value = yesterday.toISOString().split('T')[0];
        }

        function setLastWeek() {
            const lastWeek = new Date();
            lastWeek.setDate(lastWeek.getDate() - 7);
            document.getElementById('date').value = lastWeek.toISOString().split('T')[0];
        }
    </script>
@endsection
