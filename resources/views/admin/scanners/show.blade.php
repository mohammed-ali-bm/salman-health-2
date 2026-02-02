@extends('layouts.admin')

@section('title', 'تفاصيل الماسح الضوئي')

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
                                تفاصيل الماسح الضوئي
                            </h2>
                            <p class="text-muted mb-0">عرض بيانات {{ $scanner->name }}</p>
                        </div>
                        <div>
                            <a href="{{ route('admin.scanners.edit', $scanner) }}" class="btn btn-warning me-2">
                                <i class="fas fa-edit me-2"></i>تعديل
                            </a>
                            <a href="{{ route('admin.scanners.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-right me-2"></i>العودة
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Scanner Details -->
        <div class="row">
            <div class="col-lg-8">
                <div class="admin-card">
                    <h5 class="mb-4">معلومات الماسح الضوئي</h5>

                    <div class="row mb-3">
                        <div class="col-sm-3">
                            <strong>الاسم الكامل:</strong>
                        </div>
                        <div class="col-sm-9">
                            {{ $scanner->name }}
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-sm-3">
                            <strong>البريد الإلكتروني:</strong>
                        </div>
                        <div class="col-sm-9">
                            {{ $scanner->email }}
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-sm-3">
                            <strong>اسم المستخدم:</strong>
                        </div>
                        <div class="col-sm-9">
                            <span class="badge bg-info">{{ $scanner->username }}</span>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-sm-3">
                            <strong>تاريخ الإنشاء:</strong>
                        </div>
                        <div class="col-sm-9">
                            {{ $scanner->created_at->format('Y-m-d H:i') }}
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-sm-3">
                            <strong>آخر تحديث:</strong>
                        </div>
                        <div class="col-sm-9">
                            {{ $scanner->updated_at->format('Y-m-d H:i') }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="admin-card">
                    <h5 class="mb-4">الإجراءات</h5>

                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.scanners.edit', $scanner) }}" class="btn btn-warning">
                            <i class="fas fa-edit me-2"></i>تعديل البيانات
                        </a>

                        <form action="{{ route('admin.scanners.destroy', $scanner) }}" method="POST"
                            onsubmit="return confirm('هل أنت متأكد من حذف هذا الماسح الضوئي؟ سيتم حذف جميع البيانات المرتبطة به.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger w-100">
                                <i class="fas fa-trash me-2"></i>حذف الماسح الضوئي
                            </button>
                        </form>
                    </div>
                </div>

                <div class="admin-card">
                    <h5 class="mb-3">معلومات الوصول</h5>
                    <p class="text-muted mb-3">رابط تسجيل الدخول للماسح الضوئي:</p>
                    <div class="alert alert-info">
                        <strong>{{ url('/scanner/login') }}</strong>
                    </div>
                    <p class="text-muted small">شارك هذا الرابط مع المستخدم المسؤول عن الماسح الضوئي</p>
                </div>
            </div>
        </div>
    </div>
@endsection
