@php
use Illuminate\Support\Facades\Storage;
@endphp

@extends('layouts.app')

@section('title', 'البحث عن الشهادات')

@section('styles')
    <style>
        .search-container {
            max-width: 800px;
            margin: 0 auto;
        }

        .success-message {
            text-align: center;
            padding: 20px;
            background: #d4edda;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .success-message p {
            margin: 0;
            color: #155724;
        }

        .search-card {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            padding: 40px;
            margin-bottom: 30px;
        }

        .search-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin: 0 auto 30px;
        }

        .form-control {
            border-radius: 10px;
            border: 2px solid #e9ecef;
            padding: 12px 20px;
            font-size: 1.1rem;
            transition: var(--transition);
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(16, 28, 130, 0.15);
        }

        .form-label {
            font-weight: 600;
            color: var(--gray-dark);
            margin-bottom: 10px;
        }

        .btn-search {
            background: var(--gradient-primary);
            border: none;
            padding: 12px 40px;
            font-size: 1.1rem;
            border-radius: 10px;
            transition: var(--transition);
            box-shadow: 0 4px 15px rgba(16, 28, 130, 0.2);
        }

        .btn-search:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(16, 28, 130, 0.3);
        }

        .certificates-list {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            padding: 30px;
        }

        .certificate-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px;
            border: 2px solid #f0f0f0;
            border-radius: 10px;
            margin-bottom: 15px;
            transition: var(--transition);
        }

        .certificate-item:hover {
            border-color: var(--primary);
            background: rgba(16, 28, 130, 0.02);
            transform: translateX(-5px);
        }

        .certificate-icon {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-left: 15px;
        }

        .certificate-name {
            flex: 1;
            font-weight: 600;
            color: var(--gray-dark);
            font-size: 1.05rem;
        }

        .btn-download {
            background: var(--success);
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 8px;
            transition: var(--transition);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            font-family: 'Tajawal', sans-serif;
            font-weight: 700;
            font-size: 1rem;
        }

        .btn-download:hover {
            background: #05c08e;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(6, 214, 160, 0.3);
            color: white;
        }

        .no-results {
            text-align: center;
            padding: 60px 20px;
            color: var(--gray);
        }

        .no-results i {
            font-size: 4rem;
            margin-bottom: 20px;
            color: var(--gray-light);
        }

        .results-header {
            border-bottom: 2px solid var(--gray-light);
            padding-bottom: 15px;
            margin-bottom: 25px;
        }

        .results-count {
            color: var(--primary);
            font-weight: 700;
            font-size: 1.2rem;
        }

        .alert-custom {
            border-radius: 10px;
            border: none;
            padding: 15px 20px;
        }
        .page-header-img{
            width: 100px;
            height: 100px;
            border-radius: 20px;
            object-fit: cover;
            margin-bottom: 20px;
        }
    </style>
@endsection

@section('content')
    <!-- Page Header -->
    <div class="page-header">
        <div class="container">
            <div data-aos="fade-up">

                <img src="{{ asset('img/logo.webp') }}" alt="البحث عن الشهادات" class="page-header-img">
                <h1 class="page-title">البحث عن الشهادات</h1>
                <p class="page-subtitle">أدخل رقم الهوية للبحث عن شهاداتك</p>
            </div>
        </div>
    </div>

    <!-- Content Area -->
    <div class="content-area">
        <div class="container">
            <div class="search-container">
                <!-- Search Form -->
                <div class="search-card" data-aos="fade-up">
                    <div class="search-icon">
                        <i class="fas fa-search"></i>
                    </div>

                    <form action="{{ route('certificates.search') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label for="id_number" class="form-label">
                                <i class="fas fa-id-card me-2"></i>رقم الهوية (10 أرقام)
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('id_number') is-invalid @enderror" 
                                id="id_number" 
                                name="id_number" 
                                placeholder="مثال: 1121977860"
                                maxlength="10"
                                pattern="[0-9]{10}"
                                value="{{ old('id_number', $id_number ?? '') }}"
                                required
                            >
                            @error('id_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="text-center">
                            <button type="submit" class="btn btn-primary btn-search">
                                <i class="fas fa-search me-2"></i>بحث عن الشهادات
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Results -->
                @if(isset($certificates))
                    <div class="certificates-list" data-aos="fade-up" data-aos-delay="100">
                        <div class="results-header">
                            <h4 class="mb-2">
                                <i class="fas fa-certificate me-2"></i>نتائج البحث
                            </h4>
                            <p class="mb-0">
                                تم العثور على <span class="results-count">{{ $certificates->count() }}</span> شهادة
                            </p>
                        </div>


                        <div class="success-message">
                            <p>سيتم إصدار شهادة bls يوم السبت القادم تاريخ  1447/7/21 الموافق  2026/1/10</p>
                        </div>
                        @if($certificates->count() > 0)
                            @foreach($certificates as $certificate)
                                <div class="certificate-item">
                                    <div class="certificate-icon">
                                        <i class="fas fa-file-pdf"></i>
                                    </div>
                                    <div class="certificate-name">
                                        {{ $certificate['display_name'] }}
                                    </div>
                                    <a href="{{ route('certificates.download', basename($certificate['full_path'])) }}" 
                                       class="btn-download">
                                        <i class="fas fa-download"></i>
                                        <span>تحميل</span>
                                    </a>
                                </div>
                            @endforeach


                            <div class="certificate-item">
                                <div class="certificate-icon">
                                    <i class="fas fa-file-pdf"></i>
                                </div>
                                <div class="certificate-name">
                                    شهادة bls 
                                </div>
                                <a href="#" 
                                   class="btn-download">
                                
                                    سيتم إصدارها يوم السبت القادم
                                </a>
                            </div>
                        @else
                            <div class="no-results">
                                <i class="fas fa-folder-open"></i>
                                <h5>لم يتم العثور على أي شهادات</h5>
                                <p>لا توجد شهادات مرتبطة برقم الهوية: <strong>{{ $id_number }}</strong></p>
                                <p class="text-muted mt-3">يرجى التأكد من رقم الهوية والمحاولة مرة أخرى</p>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        // Allow only numbers in the ID number field
        document.getElementById('id_number').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    </script>
@endsection

