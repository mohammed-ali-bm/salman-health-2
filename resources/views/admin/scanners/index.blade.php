@extends('layouts.admin')

@section('title', 'حسابات المحضرين')

@section('content')
    <div class="container">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="admin-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="text-primary mb-2">
                                <i class="fas fa-qrcode me-3"></i>
                                حسابات المحضرين
                            </h2>
                            <p class="text-muted mb-0">إدارة حسابات المستخدمين للماسحات الضوئية</p>
                        </div>
                        <a href="{{ route('admin.scanners.create') }}" class="btn btn-admin">
                            <i class="fas fa-plus me-2"></i>إضافة حساب محضر جديد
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

        <!-- Scanners List -->
        <div class="row">
            <div class="col-12">
                <div class="admin-card">
                    @if ($scanners->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-admin mb-0">
                                <thead>
                                    <tr>
                                        <th>الاسم</th>
                                        <th>البريد الإلكتروني</th>
                                        <th>اسم المستخدم</th>
                                        <th>تاريخ الإنشاء</th>
                                        <th>الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($scanners as $scanner)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div
                                                        class="avatar-sm bg-success text-white rounded-circle me-3 d-flex align-items-center justify-content-center">
                                                        <i class="fas fa-qrcode"></i>
                                                    </div>
                                                    <strong>{{ $scanner->name }}</strong>
                                                </div>
                                            </td>
                                            <td>{{ $scanner->email }}</td>
                                            <td>
                                                <span class="badge bg-info">{{ $scanner->username }}</span>
                                            </td>
                                            <td>{{ $scanner->created_at->format('Y-m-d') }}</td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('admin.scanners.show', $scanner) }}"
                                                        class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('admin.scanners.edit', $scanner) }}"
                                                        class="btn btn-sm btn-outline-warning">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('admin.scanners.destroy', $scanner) }}"
                                                        method="POST" class="d-inline"
                                                        onsubmit="return confirm('هل أنت متأكد من حذف هذا الماسح الضوئي؟')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger">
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
                        @if ($scanners->hasPages())
                            <div class="mt-4">
                                {{ $scanners->links() }}
                            </div>
                        @endif
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-qrcode fa-4x text-muted mb-3"></i>
                            <h4 class="text-muted">لا توجد ماسحات ضوئية</h4>
                            <p class="text-muted">قم بإضافة أول حساب محضر للبدء</p>
                            <a href="{{ route('admin.scanners.create') }}" class="btn btn-admin">
                                <i class="fas fa-plus me-2"></i>إضافة حساب محضر جديد
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
