@extends('layouts.admin')

@section('title', 'إضافة مادة تعليمية جديدة')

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
                                <a href="{{ route('admin.materials.index') }}">المواد التعليمية</a>
                            </li>
                            <li class="breadcrumb-item active">إضافة مادة جديدة</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>

        <!-- Create Form -->
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="admin-card">
                    <div class="admin-card-header">
                        <h3>
                            <i class="fas fa-plus-circle me-2"></i>
                            إضافة مادة تعليمية جديدة
                        </h3>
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

                    <form action="{{ route('admin.materials.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Material Name -->
                        <div class="mb-4">
                            <label for="name" class="form-label fw-bold">
                                <i class="fas fa-book me-2 text-primary"></i>
                                اسم المادة <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                                name="name" value="{{ old('name') }}" required placeholder="أدخل اسم المادة التعليمية">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div class="mb-4">
                            <label for="description" class="form-label fw-bold">
                                <i class="fas fa-align-left me-2 text-primary"></i>
                                الوصف
                            </label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description"
                                rows="4" placeholder="أدخل وصف المادة التعليمية (اختياري)">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- File Upload -->
                        <div class="mb-4">
                            <label for="files" class="form-label fw-bold">
                                <i class="fas fa-upload me-2 text-primary"></i>
                                الملفات المرفقة
                            </label>
                            <input type="file" class="form-control @error('files.*') is-invalid @enderror" id="files"
                                name="files[]" multiple
                                accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.txt,.jpg,.jpeg,.png,.gif">
                            <div class="form-text">
                                <i class="fas fa-info-circle me-1"></i>
                                يمكنك اختيار ملفات متعددة. الحد الأقصى لحجم الملف الواحد: 10 ميجابايت
                            </div>
                            @error('files.*')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- File Preview -->
                        <div id="file-preview" class="mb-4" style="display: none;">
                            <label class="form-label fw-bold">
                                <i class="fas fa-file-alt me-2 text-primary"></i>
                                الملفات المحددة:
                            </label>
                            <div id="file-list" class="border rounded p-3 bg-light">
                                <!-- Files will be listed here via JavaScript -->
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex gap-3 justify-content-end">
                            <a href="{{ route('admin.materials.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times me-2"></i>إلغاء
                            </a>
                            <button type="submit" class="btn btn-admin">
                                <i class="fas fa-save me-2"></i>حفظ المادة
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        document.getElementById('files').addEventListener('change', function(e) {
            const filePreview = document.getElementById('file-preview');
            const fileList = document.getElementById('file-list');
            const files = e.target.files;

            if (files.length > 0) {
                filePreview.style.display = 'block';
                fileList.innerHTML = '';

                for (let i = 0; i < files.length; i++) {
                    const file = files[i];
                    const fileItem = document.createElement('div');
                    fileItem.className = 'mb-2 p-2 border rounded bg-white';
                    fileItem.innerHTML = `
                <div class="d-flex align-items-center">
                    <i class="fas fa-file me-2 text-primary"></i>
                    <div class="flex-grow-1">
                        <div class="fw-bold">${file.name}</div>
                        <small class="text-muted">${(file.size / 1024 / 1024).toFixed(2)} ميجابايت</small>
                    </div>
                </div>
            `;
                    fileList.appendChild(fileItem);
                }
            } else {
                filePreview.style.display = 'none';
            }
        });
    </script>
@endsection
