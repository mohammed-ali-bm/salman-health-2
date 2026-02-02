@extends('layouts.admin')

@section('title', 'تحديث بيانات الحساب')

@section('content')
    <div class="account-content">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="admin-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="text-primary mb-2">
                                <i class="fas fa-user-cog me-3"></i>
                                تحديث بيانات الحساب
                            </h2>
                            <p class="text-muted mb-0">تحديث المعلومات الشخصية وكلمة المرور</p>
                        </div>
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-admin-outline">
                            <i class="fas fa-arrow-left me-2"></i>العودة للوحة التحكم
                        </a>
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
                <i class="fas fa-exclamation-circle me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Account Update Form -->
        <div class="row">
            <div class="col-md-8">
                <div class="admin-card">
                    <div class="admin-card-header">
                        <h3><i class="fas fa-user me-2"></i>المعلومات الشخصية</h3>
                    </div>

                    <form action="{{ route('admin.account.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <!-- Name -->
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">الاسم *</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                    id="name" name="name" value="{{ old('name', $admin->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">البريد الإلكتروني *</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                    id="email" name="email" value="{{ old('email', $admin->email) }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Username -->
                            <div class="col-md-12 mb-4">
                                <label for="username" class="form-label">اسم المستخدم *</label>
                                <input type="text" class="form-control @error('username') is-invalid @enderror"
                                    id="username" name="username" value="{{ old('username', $admin->username) }}" required>
                                @error('username')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <hr class="my-4">

                        <h5 class="mb-3"><i class="fas fa-lock me-2"></i>تغيير كلمة المرور</h5>
                        <p class="text-muted mb-3">اتركها فارغة إذا كنت لا تريد تغيير كلمة المرور</p>

                        <div class="row">
                            <!-- Current Password -->
                            <div class="col-md-12 mb-3">
                                <label for="current_password" class="form-label">كلمة المرور الحالية</label>
                                <input type="password" class="form-control @error('current_password') is-invalid @enderror"
                                    id="current_password" name="current_password">
                                @error('current_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">مطلوبة فقط عند تغيير كلمة المرور</div>
                            </div>

                            <!-- New Password -->
                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label">كلمة المرور الجديدة</label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror"
                                    id="password" name="password">
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">يجب أن تكون 8 أحرف على الأقل</div>
                            </div>

                            <!-- Confirm Password -->
                            <div class="col-md-6 mb-3">
                                <label for="password_confirmation" class="form-label">تأكيد كلمة المرور</label>
                                <input type="password"
                                    class="form-control @error('password_confirmation') is-invalid @enderror"
                                    id="password_confirmation" name="password_confirmation">
                                @error('password_confirmation')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="d-flex gap-2 justify-content-end">
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-2"></i>إلغاء
                            </a>
                            <button type="submit" class="btn btn-admin">
                                <i class="fas fa-save me-2"></i>حفظ التغييرات
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-md-4">
                <!-- Current Account Info -->
                <div class="admin-card">
                    <div class="admin-card-header">
                        <h3><i class="fas fa-info-circle me-2"></i>معلومات الحساب</h3>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted">الاسم الحالي</label>
                        <p class="h6">{{ $admin->name }}</p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted">البريد الإلكتروني الحالي</label>
                        <p class="h6">{{ $admin->email }}</p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted">اسم المستخدم الحالي</label>
                        <p class="h6">{{ $admin->username }}</p>
                    </div>

                    <hr>

                    <div class="mb-2">
                        <small class="text-muted">تاريخ إنشاء الحساب</small>
                        <p class="mb-0">{{ $admin->created_at->locale('ar')->format('Y/m/d') }}</p>
                    </div>

                    <div>
                        <small class="text-muted">آخر تحديث</small>
                        <p class="mb-0">{{ $admin->updated_at->locale('ar')->diffForHumans() }}</p>
                    </div>
                </div>

                <!-- Security Tips -->
                <div class="admin-card">
                    <div class="admin-card-header">
                        <h3><i class="fas fa-shield-alt me-2"></i>نصائح الأمان</h3>
                    </div>

                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-2"></i>
                            استخدم كلمة مرور قوية ومعقدة
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-2"></i>
                            لا تشارك بيانات الدخول مع الآخرين
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-2"></i>
                            قم بتحديث كلمة المرور بانتظام
                        </li>
                        <li>
                            <i class="fas fa-check text-success me-2"></i>
                            تأكد من تسجيل الخروج عند الانتهاء
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection
