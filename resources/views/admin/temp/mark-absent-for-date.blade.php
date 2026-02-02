@extends('layouts.admin')

@section('title', 'تسجيل غياب جماعي')

@section('content')
    <div class="temp-content">
        <div class="row mb-4">
            <div class="col-12">
                <div class="admin-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="text-danger mb-2">
                                <i class="fas fa-user-times me-3"></i>
                                تسجيل غياب جماعي (مؤقت)
                            </h2>
                            <p class="text-muted mb-0">أداة مؤقتة لتسجيل غياب جميع الطلاب الذين لا يملكون سجلاً في التاريخ
                                المحدد</p>
                        </div>
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-admin-outline">
                            <i class="fas fa-arrow-left me-2"></i>العودة للوحة التحكم
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-warning">
                    <h5><i class="fas fa-exclamation-triangle me-2"></i>تنبيه</h5>
                    <ul class="mb-0">
                        <li>سيتم إنشاء سجلات غياب فقط للطلاب الذين لا يملكون أي سجل حضور/غياب في التاريخ المحدد</li>
                        <li>لن يتم تعديل أو استبدال السجلات الموجودة مسبقاً لهذا التاريخ</li>
                        <li>إجمالي الطلاب في النظام: {{ $students }}</li>
                    </ul>
                </div>
            </div>
        </div>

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

        <div class="row">
            <div class="col-md-6">
                <div class="admin-card">
                    <div class="admin-card-header">
                        <h3><i class="fas fa-calendar-times me-2"></i>تسجيل الغياب الجماعي</h3>
                    </div>

                    <form action="{{ route('admin.temp.mark-absent') }}" method="POST" id="markAbsentForm">
                        @csrf

                        <div class="mb-4">
                            <label for="date" class="form-label">التاريخ *</label>
                            <input type="date" class="form-control @error('date') is-invalid @enderror" id="date"
                                name="date" value="{{ old('date', today()->format('Y-m-d')) }}" required>
                            @error('date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">اختر التاريخ الذي تريد تسجيل الغياب له</div>
                        </div>

                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="confirm" name="confirm" required>
                                <label class="form-check-label" for="confirm">
                                    <strong>أؤكد أنني أفهم أن هذا الإجراء سيقوم بإنشاء سجلات غياب للطلاب بدون سجل في التاريخ
                                        المحدد</strong>
                                </label>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-danger" id="submitBtn" disabled>
                                <i class="fas fa-user-times me-2"></i>تسجيل الغياب للطلاب بدون سجل
                            </button>
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-2"></i>إلغاء
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-md-6">
                <div class="admin-card mb-4">
                    <div class="admin-card-header">
                        <h3><i class="fas fa-info-circle me-2"></i>معلومات</h3>
                    </div>

                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>لن يتم تعديل أي سجلات موجودة</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>سيتم إنشاء سجل غياب فقط لمن لا يملك
                            سجلاً</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>يمكنك الذهاب لصفحة الحضور لعرض
                            النتائج</li>
                    </ul>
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
            const form = document.getElementById('markAbsentForm');

            confirmCheckbox.addEventListener('change', function() {
                submitBtn.disabled = !this.checked;
            });

            form.addEventListener('submit', function(e) {
                if (!confirm('هل أنت متأكد من تسجيل الغياب للطلاب الذين لا يملكون سجلاً في هذا التاريخ؟')) {
                    e.preventDefault();
                }
            });
        });
    </script>
@endsection
