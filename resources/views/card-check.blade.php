@extends('layouts.app')

@section('title', 'فحص البطاقة الطلابية')

@section('content')
    <div class="container-fluid min-vh-100 d-flex align-items-center py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 col-xl-6">
                    <!-- Header -->
                    <div class="text-center mb-5" data-aos="fade-up">
                        <div class="mb-4">
                            <i class="fas fa-id-card text-primary" style="font-size: 4rem;"></i>
                        </div>
                        <h1 class="display-5 fw-bold text-primary mb-3">فحص البطاقة الطلابية</h1>
                        <p class="lead text-muted">
                            أدخل رقم الجوال للتحقق من حالة البطاقة الطلابية
                        </p>
                    </div>

                    <!-- Search Form -->
                    <div class="card shadow-lg border-0 rounded-4 mb-4" data-aos="fade-up" data-aos-delay="100">
                        <div class="card-body p-5">
                            <form method="POST" action="{{ route('card.check.submit') }}">
                                @csrf
                                <div class="mb-4">
                                    <label for="mobile" class="form-label fw-semibold text-dark">
                                        <i class="fas fa-mobile-alt me-2 text-primary"></i>
                                        رقم الجوال
                                    </label>
                                    <input type="text"
                                        class="form-control form-control-lg rounded-3 @error('mobile') is-invalid @enderror"
                                        id="mobile" name="mobile" value="{{ old('mobile', $mobile ?? '') }}"
                                        placeholder="مثال: 0501234567 أو 501234567" required dir="ltr"
                                        style="text-align: center;">
                                    @error('mobile')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary btn-lg rounded-3 py-3">
                                        <i class="fas fa-search me-2"></i>
                                        البحث عن البطاقة
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Results Section -->
                    @if (isset($searched) && $searched)
                        @if ($student)
                            <!-- Student Found -->
                            <div class="card shadow-lg border-0 rounded-4" data-aos="fade-up" data-aos-delay="200">
                                <div class="card-body p-5">
                                    <!-- Student Info -->
                                    <div class="text-center mb-4">
                                        <div class="mb-3">
                                            <i class="fas fa-user-graduate text-success" style="font-size: 3rem;"></i>
                                        </div>
                                        <h3 class="fw-bold text-dark mb-2">{{ $student->name }}</h3>
                                        <p class="text-muted mb-0">{{ $student->name_en }}</p>
                                        <p class="text-muted mb-0">
                                            <i class="fas fa-id-badge me-1"></i>
                                            رقم البطاقة: {{ $student->card_id }}
                                        </p>
                                    </div>

                                    <!-- Card Status -->
                                    @if (is_null($student->card_src))
                                        <!-- Card Not Generated -->
                                        <div class="alert alert-warning rounded-3 py-4 text-center" role="alert">
                                            <i class="fas fa-exclamation-triangle me-2" style="font-size: 2rem;"></i>
                                            <h4 class="alert-heading mb-2">البطاقة غير مُولدة بعد</h4>
                                            <p class="mb-0">لم يتم إنشاء البطاقة الطلابية بعد. يرجى المحاولة مرة أخرى
                                                لاحقاً أو التواصل مع الإدارة.</p>
                                        </div>
                                    @else
                                        <!-- Card Available -->
                                        <div class="alert alert-success rounded-3 py-4 text-center" role="alert">
                                            <i class="fas fa-check-circle me-2" style="font-size: 2rem;"></i>
                                            <h4 class="alert-heading mb-3">البطاقة متوفرة</h4>
                                            <p class="mb-4">تم إنشاء البطاقة الطلابية بنجاح ويمكنك الآن عرضها أو تحميلها.
                                            </p>

                                            <!-- Card Preview -->
                                            <div class="mb-4">
                                                <img src="{{ asset($student->card_src) }}"
                                                    alt="البطاقة الطلابية لـ {{ $student->name }}"
                                                    class="img-fluid rounded-3 shadow-sm"
                                                    style="max-width: 400px; height: auto;">
                                            </div>

                                            <!-- Action Buttons -->
                                            <div class="d-flex flex-column flex-md-row gap-3 justify-content-center">
                                                <a href="{{ route('student.card.download', $student) }}"
                                                    class="btn btn-success btn-lg rounded-3 px-4" target="_blank">
                                                    <i class="fas fa-download me-2"></i>
                                                    تحميل البطاقة
                                                </a>
                                                <a href="{{ asset($student->card_src) }}"
                                                    class="btn btn-outline-primary btn-lg rounded-3 px-4" target="_blank">
                                                    <i class="fas fa-eye me-2"></i>
                                                    عرض البطاقة
                                                </a>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @else
                            <!-- Student Not Found -->
                            <div class="card shadow-lg border-0 rounded-4" data-aos="fade-up" data-aos-delay="200">
                                <div class="card-body p-5">
                                    <div class="alert alert-danger rounded-3 py-4 text-center" role="alert">
                                        <i class="fas fa-user-times me-2" style="font-size: 3rem;"></i>
                                        <h4 class="alert-heading mb-2">الطالب غير موجود</h4>
                                        <p class="mb-3">لم يتم العثور على طالب برقم الجوال:
                                            <strong>{{ $mobile }}</strong></p>
                                        <p class="mb-0 text-muted">
                                            يرجى التأكد من صحة رقم الجوال أو التواصل مع الإدارة للاستفسار.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Search Again Button -->
                        <div class="text-center mt-4" data-aos="fade-up" data-aos-delay="300">
                            <a href="{{ route('card.check') }}" class="btn btn-outline-primary btn-lg rounded-3">
                                <i class="fas fa-search me-2"></i>
                                بحث جديد
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <style>
        .min-vh-100 {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        }

        .card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1) !important;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(16, 28, 130, 0.25);
        }

        .btn-primary {
            background: var(--gradient-primary);
            border: none;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(16, 28, 130, 0.3);
        }

        .alert {
            border: none;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }

        @media (max-width: 768px) {
            .card-body {
                padding: 2rem !important;
            }

            .display-5 {
                font-size: 2rem !important;
            }
        }
    </style>
@endsection
