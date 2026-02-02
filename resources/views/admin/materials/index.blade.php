@extends('layouts.admin')

@section('title', 'المواد التعليمية')

@section('content')
    <div class="materials-content">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="admin-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="text-primary mb-2">
                                <i class="fas fa-book me-3"></i>
                                المواد التعليمية
                            </h2>
                            <p class="text-muted mb-0">إدارة جميع المواد التعليمية والملفات المرفقة</p>
                        </div>
                        <a href="{{ route('admin.materials.create') }}" class="btn btn-admin">
                            <i class="fas fa-plus me-2"></i>إضافة مادة جديدة
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Success Message -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Materials List -->
        <div class="row">
            <div class="col-12">
                <div class="admin-card">
                    @if ($materials->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-admin mb-0">
                                <thead>
                                    <tr>
                                        <th>اسم المادة</th>
                                        <th>الوصف</th>
                                        <th>عدد الملفات</th>
                                        <th>تاريخ الإنشاء</th>
                                        <th>الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($materials as $material)
                                        <tr>
                                            <td>
                                                <strong>{{ $material->name }}</strong>
                                            </td>
                                            <td>
                                                {{ Str::limit($material->description, 50) ?: 'لا يوجد وصف' }}
                                            </td>
                                            <td>
                                                <span class="badge bg-info">
                                                    {{ count($material->files_list) }} ملف
                                                </span>
                                            </td>
                                            <td>
                                                <small class="text-muted">
                                                    {{ $material->created_at->locale('ar')->diffForHumans() }}
                                                </small>
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('admin.materials.show', $material) }}"
                                                        class="btn btn-sm btn-outline-info" title="عرض">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('admin.materials.edit', $material) }}"
                                                        class="btn btn-sm btn-outline-warning" title="تعديل">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('admin.materials.destroy', $material) }}"
                                                        method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger"
                                                            title="حذف"
                                                            onclick="return confirmDelete('هل أنت متأكد من حذف هذه المادة؟')">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        @if ($materials->hasPages())
                            <div class="d-flex justify-content-center mt-4">
                                {{ $materials->links() }}
                            </div>
                        @endif
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-book text-muted mb-3" style="font-size: 4rem;"></i>
                            <h4 class="text-muted mb-3">لا توجد مواد تعليمية</h4>
                            <p class="text-muted mb-4">لم يتم إضافة أي مواد تعليمية بعد</p>
                            <a href="{{ route('admin.materials.create') }}" class="btn btn-admin">
                                <i class="fas fa-plus me-2"></i>إضافة أول مادة تعليمية
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
