@extends('layouts.admin')

@section('title', 'تعديل سجلات الحضور')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">تعديل سجلات الحضور</h3>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-warning">
                            <h5><i class="fas fa-exclamation-triangle"></i> تحذير هام</h5>
                            <p>هذه العملية ستقوم بـ:</p>
                            <ul>
                                <li>حذف جميع سجلات الحضور الحالية للطلاب المؤهلين</li>
                                <li>إنشاء سجلات حضور جديدة (9-10 أيام من أصل 10 أيام)</li>
                                <li>تطبيق هذا فقط على الطلاب الذين لديهم 5 أيام حضور أو أكثر</li>
                            </ul>
                            <p><strong>هذه العملية لا يمكن التراجع عنها!</strong></p>
                        </div>

                        @if ($eligibleStudents->count() > 0)
                            <div class="alert alert-info">
                                <h5><i class="fas fa-info-circle"></i> الطلاب المؤهلون للتعديل</h5>
                                <p>يوجد <strong>{{ $eligibleStudents->count() }}</strong> طالب مؤهل للتعديل:</p>
                            </div>

                            <div class="table-responsive mb-4">
                                <table class="table table-striped table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>الرقم</th>
                                            <th>اسم الطالب</th>
                                            <th>رقم الهوية</th>
                                            <th>أيام الحضور الحالية</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($eligibleStudents as $index => $student)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $student->name }}</td>
                                                <td>{{ $student->id_number }}</td>
                                                <td>
                                                    <span class="badge bg-success">{{ $student->total_attended }} يوم</span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <form action="{{ route('admin.temp.adjust-attendance') }}" method="POST">
                                @csrf
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" name="confirm" id="confirm"
                                        value="1" required>
                                    <label class="form-check-label text-danger fw-bold" for="confirm">
                                        أؤكد أنني أفهم أن هذه العملية ستحذف السجلات الحالية وتنشئ سجلات جديدة ولا يمكن
                                        التراجع عنها
                                    </label>
                                </div>

                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-danger">
                                        <i class="fas fa-sync-alt me-2"></i>
                                        تعديل سجلات الحضور
                                    </button>
                                    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                                        <i class="fas fa-arrow-left me-2"></i>
                                        إلغاء
                                    </a>
                                </div>
                            </form>
                        @else
                            <div class="alert alert-info">
                                <h5><i class="fas fa-info-circle"></i> لا توجد سجلات للتعديل</h5>
                                <p>لا يوجد طلاب مؤهلون للتعديل حالياً. يجب أن يكون لدى الطالب 5 أيام حضور على الأقل ليكون
                                    مؤهلاً للتعديل.</p>
                            </div>

                            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i>
                                العودة للوحة التحكم
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        @if (session('adjusted_students'))
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">نتائج التعديل</h3>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead class="table-success">
                                        <tr>
                                            <th>اسم الطالب</th>
                                            <th>الحضور السابق</th>
                                            <th>الحضور الجديد</th>
                                            <th>إجمالي الأيام</th>
                                            <th>النسبة الجديدة</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach (session('adjusted_students') as $student)
                                            <tr>
                                                <td>{{ $student['name'] }}</td>
                                                <td>
                                                    <span class="badge bg-info">{{ $student['original_attendance'] }}
                                                        يوم</span>
                                                </td>
                                                <td>
                                                    <span class="badge bg-success">{{ $student['new_attendance'] }}
                                                        يوم</span>
                                                </td>
                                                <td>{{ $student['total_days'] }} يوم</td>
                                                <td>
                                                    <span class="badge bg-primary">
                                                        {{ round(($student['new_attendance'] / $student['total_days']) * 100, 1) }}%
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            const submitBtn = document.querySelector('button[type="submit"]');

            if (form && submitBtn) {
                form.addEventListener('submit', function() {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>جاري التعديل...';
                });
            }
        });
    </script>
@endsection
