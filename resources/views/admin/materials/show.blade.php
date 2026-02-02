@extends('layouts.admin')

@section('title', $material->name)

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
                            <li class="breadcrumb-item active">{{ Str::limit($material->name, 30) }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>

        <!-- Material Details -->
        <div class="row">
            <div class="col-lg-8">
                <div class="admin-card">
                    <div class="admin-card-header">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h3>
                                    <i class="fas fa-book me-2"></i>
                                    {{ $material->name }}
                                </h3>
                                <small class="text-muted">
                                    <i class="fas fa-calendar me-1"></i>
                                    تم الإنشاء:
                                    {{ $material->created_at->locale('ar')->translatedFormat('l، d F Y - H:i') }}
                                </small>
                            </div>
                            <div class="btn-group">
                                <a href="{{ route('admin.materials.edit', $material) }}" class="btn btn-outline-warning">
                                    <i class="fas fa-edit me-2"></i>تعديل
                                </a>
                                <form action="{{ route('admin.materials.destroy', $material) }}" method="POST"
                                    class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger"
                                        onclick="return confirmDelete('هل أنت متأكد من حذف هذه المادة؟')">
                                        <i class="fas fa-trash me-2"></i>حذف
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Description -->
                    @if ($material->description)
                        <div class="mb-4">
                            <h5 class="text-primary">
                                <i class="fas fa-align-left me-2"></i>
                                الوصف
                            </h5>
                            <div class="bg-light p-3 rounded">
                                {{ $material->description }}
                            </div>
                        </div>
                    @endif

                    <!-- Files Section -->
                    <div class="mb-4">
                        <h5 class="text-primary mb-3">
                            <i class="fas fa-file-alt me-2"></i>
                            الملفات المرفقة
                            <span class="badge bg-info ms-2">{{ count($material->files_list) }}</span>
                        </h5>

                        @if (count($material->files_list) > 0)
                            <div class="row">
                                @foreach ($material->files_list as $index => $file)
                                    <div class="col-md-6 mb-3">
                                        <div class="card h-100">
                                            <div class="card-body">
                                                <div class="d-flex align-items-start">
                                                    <div class="me-3">
                                                        @php
                                                            $extension = pathinfo(
                                                                $file['filename'],
                                                                PATHINFO_EXTENSION,
                                                            );
                                                            $iconClass = match (strtolower($extension)) {
                                                                'pdf' => 'fas fa-file-pdf text-danger',
                                                                'doc', 'docx' => 'fas fa-file-word text-primary',
                                                                'ppt', 'pptx' => 'fas fa-file-powerpoint text-warning',
                                                                'xls', 'xlsx' => 'fas fa-file-excel text-success',
                                                                'jpg',
                                                                'jpeg',
                                                                'png',
                                                                'gif'
                                                                    => 'fas fa-file-image text-info',
                                                                'txt' => 'fas fa-file-alt text-secondary',
                                                                default => 'fas fa-file text-muted',
                                                            };
                                                        @endphp
                                                        <i class="{{ $iconClass }}" style="font-size: 2rem;"></i>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <h6 class="card-title mb-1">
                                                            {{ $file['original_name'] ?? $file['filename'] }}
                                                        </h6>
                                                        <p class="card-text text-muted small mb-2">
                                                            @if (isset($file['size']))
                                                                <i class="fas fa-weight me-1"></i>
                                                                {{ round($file['size'] / 1024 / 1024, 2) }} ميجابايت
                                                            @endif
                                                        </p>
                                                        <p class="card-text text-muted small mb-3">
                                                            <i class="fas fa-clock me-1"></i>
                                                            {{ \Carbon\Carbon::parse($file['uploaded_at'])->locale('ar')->diffForHumans() }}
                                                        </p>
                                                        <div class="btn-group btn-group-sm">
                                                            <a href="{{ asset('storage/materials/' . $file['filename']) }}"
                                                                target="_blank" class="btn btn-outline-primary btn-sm">
                                                                <i class="fas fa-eye me-1"></i>عرض
                                                            </a>
                                                            <a href="{{ asset('storage/materials/' . $file['filename']) }}"
                                                                download class="btn btn-outline-success btn-sm">
                                                                <i class="fas fa-download me-1"></i>تحميل
                                                            </a>
                                                            <form
                                                                action="{{ route('admin.materials.removeFile', [$material, $index]) }}"
                                                                method="POST" class="d-inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-outline-danger btn-sm"
                                                                    onclick="return confirmDelete('هل أنت متأكد من حذف هذا الملف؟')">
                                                                    <i class="fas fa-trash me-1"></i>حذف
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-4">
                                <i class="fas fa-file-alt text-muted mb-3" style="font-size: 3rem;"></i>
                                <h6 class="text-muted">لا توجد ملفات مرفقة</h6>
                                <p class="text-muted mb-3">لم يتم رفع أي ملفات لهذه المادة بعد</p>
                                <a href="{{ route('admin.materials.edit', $material) }}" class="btn btn-admin-outline">
                                    <i class="fas fa-upload me-2"></i>إضافة ملفات
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Material Info -->
                <div class="admin-card mb-4">
                    <div class="admin-card-header">
                        <h5>
                            <i class="fas fa-info-circle me-2"></i>
                            معلومات المادة
                        </h5>
                    </div>
                    <div class="list-group list-group-flush">
                        <div class="list-group-item d-flex justify-content-between">
                            <span><i class="fas fa-hashtag me-2 text-primary"></i>المعرف</span>
                            <strong>{{ $material->id }}</strong>
                        </div>
                        <div class="list-group-item d-flex justify-content-between">
                            <span><i class="fas fa-file-alt me-2 text-info"></i>عدد الملفات</span>
                            <strong>{{ count($material->files_list) }}</strong>
                        </div>
                        <div class="list-group-item d-flex justify-content-between">
                            <span><i class="fas fa-calendar-plus me-2 text-success"></i>تاريخ الإنشاء</span>
                            <strong>{{ $material->created_at->locale('ar')->translatedFormat('d/m/Y') }}</strong>
                        </div>
                        <div class="list-group-item d-flex justify-content-between">
                            <span><i class="fas fa-edit me-2 text-warning"></i>آخر تحديث</span>
                            <strong>{{ $material->updated_at->locale('ar')->translatedFormat('d/m/Y') }}</strong>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="admin-card">
                    <div class="admin-card-header">
                        <h5>
                            <i class="fas fa-bolt me-2"></i>
                            إجراءات سريعة
                        </h5>
                    </div>
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.materials.edit', $material) }}" class="btn btn-admin">
                            <i class="fas fa-edit me-2"></i>تعديل المادة
                        </a>
                        <a href="{{ route('admin.materials.create') }}" class="btn btn-admin-outline">
                            <i class="fas fa-plus me-2"></i>إضافة مادة جديدة
                        </a>
                        <a href="{{ route('admin.materials.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-list me-2"></i>عرض جميع المواد
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
