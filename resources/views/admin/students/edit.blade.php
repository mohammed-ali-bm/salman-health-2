@extends('layouts.admin')

@section('title', 'تعديل بيانات الطالب')

@section('content')
    <div class="students-content">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="admin-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="text-primary mb-2">
                                <i class="fas fa-user-edit me-3"></i>
                                تعديل بيانات الطالب
                            </h2>
                            <p class="text-muted mb-0">تعديل بيانات الطالب: {{ $student->name }}</p>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.students.show', $student) }}" class="btn btn-admin-outline">
                                <i class="fas fa-eye me-2"></i>عرض الطالب
                            </a>
                            <a href="{{ route('admin.students.index') }}" class="btn btn-admin-outline">
                                <i class="fas fa-arrow-left me-2"></i>العودة للقائمة
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form -->
        <div class="row">
            <div class="col-12">
                <div class="admin-card">
                    <form action="{{ route('admin.students.update', $student) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <!-- Student Name -->
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">اسم الطالب *</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                    id="name" name="name" value="{{ old('name', $student->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Student Name in English -->
                            <div class="col-md-6 mb-3">
                                <label for="name_en" class="form-label">الاسم بالإنجليزية</label>
                                <input type="text" class="form-control @error('name_en') is-invalid @enderror"
                                    id="name_en" name="name_en" value="{{ old('name_en', $student->name_en) }}">
                                @error('name_en')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- ID Number -->
                            <div class="col-md-6 mb-3">
                                <label for="id_number" class="form-label">رقم الهوية *</label>
                                <input type="text" class="form-control @error('id_number') is-invalid @enderror"
                                    id="id_number" name="id_number" value="{{ old('id_number', $student->id_number) }}"
                                    required>
                                @error('id_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Mobile Number -->
                            <div class="col-md-6 mb-3">
                                <label for="mobile" class="form-label">رقم الجوال</label>
                                <input type="text" class="form-control @error('mobile') is-invalid @enderror"
                                    id="mobile" name="mobile" value="{{ old('mobile', $student->mobile) }}">
                                @error('mobile')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Card ID -->
                            <div class="col-md-6 mb-3">
                                <label for="card_id" class="form-label">رقم البطاقة</label>
                                <input type="text" class="form-control @error('card_id') is-invalid @enderror"
                                    id="card_id" name="card_id" value="{{ old('card_id', $student->card_id) }}">
                                @error('card_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Signature Type -->
                            <div class="col-md-6 mb-3">
                                <label for="signature_type" class="form-label">نوع التوقيع</label>
                                <select class="form-control @error('signature_type') is-invalid @enderror"
                                    id="signature_type" name="signature_type">
                                    <option value="">اختر نوع التوقيع</option>
                                    <option value="draw"
                                        {{ old('signature_type', $student->signature_type) == 'draw' ? 'selected' : '' }}>
                                        رسم</option>
                                    <option value="upload"
                                        {{ old('signature_type', $student->signature_type) == 'upload' ? 'selected' : '' }}>
                                        رفع ملف</option>
                                    <option value="none"
                                        {{ old('signature_type', $student->signature_type) == 'none' ? 'selected' : '' }}>
                                        بدون توقيع</option>
                                </select>
                                @error('signature_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Fingerprint Position -->
                            <div class="col-md-12 mb-3">
                                <label for="fingerprint_position" class="form-label">موضع البصمة</label>
                                <input type="text"
                                    class="form-control @error('fingerprint_position') is-invalid @enderror"
                                    id="fingerprint_position" name="fingerprint_position"
                                    value="{{ old('fingerprint_position', $student->fingerprint_position) }}"
                                    placeholder="مثال: الإبهام الأيمن">
                                @error('fingerprint_position')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Current Information -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="alert alert-info">
                                    <h6><i class="fas fa-info-circle me-2"></i>معلومات إضافية</h6>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <strong>رمز الطالب:</strong>
                                            <code>{{ $student->token }}</code>
                                        </div>
                                        <div class="col-md-6">
                                            <strong>تاريخ التسجيل:</strong>
                                            {{ $student->created_at ? $student->created_at->locale('ar')->format('Y/m/d H:i') : '' }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="d-flex gap-2 justify-content-end">
                            <a href="{{ route('admin.students.show', $student) }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-2"></i>إلغاء
                            </a>
                            <button type="submit" class="btn btn-admin">
                                <i class="fas fa-save me-2"></i>حفظ التعديلات
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
