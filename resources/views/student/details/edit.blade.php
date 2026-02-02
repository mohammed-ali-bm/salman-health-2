@extends('layouts.app')

@section('title', 'إكمال البيانات الشخصية')

@section('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }

        .details-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 25px;
            backdrop-filter: blur(20px);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.1);
            margin: 50px auto;
            max-width: 800px;
            position: relative;
            overflow: hidden;
        }

        .details-header {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .details-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: repeating-conic-gradient(from 0deg at 50% 50%, transparent 0deg, rgba(255, 255, 255, 0.05) 20deg, transparent 40deg);
            animation: rotate 20s linear infinite;
        }

        @keyframes rotate {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        .header-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #f093fb, #f5576c);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin: 0 auto 20px;
            border: 4px solid rgba(255, 255, 255, 0.3);
            position: relative;
            z-index: 2;
        }

        .header-title {
            font-size: 1.8rem;
            font-weight: 800;
            margin-bottom: 10px;
            position: relative;
            z-index: 2;
        }

        .header-subtitle {
            font-size: 1rem;
            opacity: 0.9;
            position: relative;
            z-index: 2;
        }

        .form-container {
            padding: 40px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-label {
            display: block;
            font-weight: 600;
            color: #374151;
            margin-bottom: 8px;
            font-size: 1rem;
        }

        .form-control {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
        }

        .form-control:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            background: white;
        }

        .form-control.is-invalid {
            border-color: #ef4444;
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
        }

        .invalid-feedback {
            color: #ef4444;
            font-size: 0.875rem;
            margin-top: 5px;
            display: block;
        }

        .required {
            color: #ef4444;
        }

        .btn-submit {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 15px 40px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            margin-top: 20px;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }

        .btn-submit:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .btn-secondary {
            background: rgba(107, 114, 128, 0.1);
            color: #6b7280;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            padding: 12px 30px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            margin-left: 15px;
        }

        .btn-secondary:hover {
            background: #6b7280;
            color: white;
            text-decoration: none;
        }

        .alert {
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            font-weight: 500;
        }

        .alert-info {
            background: rgba(59, 130, 246, 0.1);
            color: #1e40af;
            border: 1px solid rgba(59, 130, 246, 0.2);
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.1);
            color: #065f46;
            border: 1px solid rgba(16, 185, 129, 0.2);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .progress-indicator {
            background: rgba(102, 126, 234, 0.1);
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 30px;
            text-align: center;
        }

        .progress-text {
            color: #667eea;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .progress-bar {
            width: 100%;
            height: 6px;
            background: rgba(102, 126, 234, 0.2);
            border-radius: 3px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #667eea, #764ba2);
            border-radius: 3px;
            transition: width 0.3s ease;
        }

        @media (max-width: 768px) {
            .details-container {
                margin: 20px 15px;
                border-radius: 20px;
            }

            .details-header,
            .form-container {
                padding: 25px 20px;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .header-title {
                font-size: 1.5rem;
            }

            .btn-secondary {
                display: block;
                text-align: center;
                margin: 15px 0 0 0;
                width: 100%;
            }
        }
    </style>
@endsection

@section('content')
    <div class="container">
        <div class="details-container animate__animated animate__fadeInUp">
            <!-- Header -->
            <div class="details-header">
                <div class="header-icon">
                    <i class="fas fa-user-edit"></i>
                </div>
                <h1 class="header-title">إكمال البيانات الشخصية</h1>
                <p class="header-subtitle">يرجى إكمال بياناتك الشخصية للمتابعة</p>
            </div>

            <!-- Form Container -->
            <div class="form-container">
                @if (session('info'))
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        {{ session('info') }}
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle me-2"></i>
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Progress Indicator -->
                <div class="progress-indicator">
                    <div class="progress-text">إكمال الملف الشخصي</div>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: {{ $details->exists ? '80%' : '20%' }};"></div>
                    </div>
                </div>

                <form action="{{ route('student.details.update') }}" method="POST" id="detailsForm">
                    @csrf
                    @method('PUT')

                    <!-- Arabic Full Name -->
                    <div class="form-group">
                        <label for="full_name_arabic" class="form-label">
                            الاسم الرباعي <span class="required">*</span>
                        </label>
                        <input type="text" id="full_name_arabic" name="full_name_arabic"
                            class="form-control @error('full_name_arabic') is-invalid @enderror"
                            value="{{ old('full_name_arabic', $details->full_name_arabic) }}"
                            placeholder="أدخل اسمك الرباعي بالعربية" required>
                        @error('full_name_arabic')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- English Full Name -->
                    <div class="form-group">
                        <label for="full_name_english" class="form-label">
                            الاسم الرباعي بالإنجليزية <span class="required">*</span>
                        </label>
                        <input type="text" id="full_name_english" name="full_name_english"
                            class="form-control @error('full_name_english') is-invalid @enderror"
                            value="{{ old('full_name_english', $details->full_name_english) }}"
                            placeholder="Enter your full name in English" required>
                        @error('full_name_english')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Birth Date and Nationality Row -->
                    <div class="form-row">
                        <div class="form-group">
                            <label for="birth_date" class="form-label">
                                تاريخ الميلاد <span class="required">*</span>
                            </label>
                            <input type="date" id="birth_date" name="birth_date"
                                class="form-control @error('birth_date') is-invalid @enderror"
                                value="{{ old('birth_date', $details->birth_date ? $details->birth_date->format('Y-m-d') : '') }}"
                                required>
                            @error('birth_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="nationality" class="form-label">
                                الجنسية <span class="required">*</span>
                            </label>
                            <select id="nationality" name="nationality"
                                class="form-control @error('nationality') is-invalid @enderror" required>
                                <option value="">اختر الجنسية</option>
                                <option value="سعودي"
                                    {{ old('nationality', $details->nationality) == 'سعودي' ? 'selected' : '' }}>سعودي
                                </option>
                                <option value="مصري"
                                    {{ old('nationality', $details->nationality) == 'مصري' ? 'selected' : '' }}>مصري
                                </option>
                                <option value="أردني"
                                    {{ old('nationality', $details->nationality) == 'أردني' ? 'selected' : '' }}>أردني
                                </option>
                                <option value="سوري"
                                    {{ old('nationality', $details->nationality) == 'سوري' ? 'selected' : '' }}>سوري
                                </option>
                                <option value="لبناني"
                                    {{ old('nationality', $details->nationality) == 'لبناني' ? 'selected' : '' }}>لبناني
                                </option>
                                <option value="فلسطيني"
                                    {{ old('nationality', $details->nationality) == 'فلسطيني' ? 'selected' : '' }}>فلسطيني
                                </option>
                                <option value="عراقي"
                                    {{ old('nationality', $details->nationality) == 'عراقي' ? 'selected' : '' }}>عراقي
                                </option>
                                <option value="يمني"
                                    {{ old('nationality', $details->nationality) == 'يمني' ? 'selected' : '' }}>يمني
                                </option>
                                <option value="كويتي"
                                    {{ old('nationality', $details->nationality) == 'كويتي' ? 'selected' : '' }}>كويتي
                                </option>
                                <option value="إماراتي"
                                    {{ old('nationality', $details->nationality) == 'إماراتي' ? 'selected' : '' }}>إماراتي
                                </option>
                                <option value="قطري"
                                    {{ old('nationality', $details->nationality) == 'قطري' ? 'selected' : '' }}>قطري
                                </option>
                                <option value="بحريني"
                                    {{ old('nationality', $details->nationality) == 'بحريني' ? 'selected' : '' }}>بحريني
                                </option>
                                <option value="عماني"
                                    {{ old('nationality', $details->nationality) == 'عماني' ? 'selected' : '' }}>عماني
                                </option>
                                <option value="أخرى"
                                    {{ old('nationality', $details->nationality) == 'أخرى' ? 'selected' : '' }}>أخرى
                                </option>
                            </select>
                            @error('nationality')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Mobile Number -->
                    <div class="form-group">
                        <label for="mobile_number" class="form-label">
                            رقم الجوال <span class="required">*</span>
                        </label>
                        <input type="tel" id="mobile_number" name="mobile_number"
                            class="form-control @error('mobile_number') is-invalid @enderror"
                            value="{{ old('mobile_number', $details->mobile_number) }}" placeholder="مثال: +966501234567"
                            required>
                        @error('mobile_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Email Address -->
                    <div class="form-group">
                        <label for="email" class="form-label">
                            البريد الإلكتروني <span class="required">*</span>
                        </label>
                        <input type="email" id="email" name="email"
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email', $details->email) }}" placeholder="مثال: example@email.com" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Qualification and Classification Row -->
                    <div class="form-row">
                        <div class="form-group">
                            <label for="qualification" class="form-label">
                                المؤهل <span class="required">*</span>
                            </label>
                            <select id="qualification" name="qualification"
                                class="form-control @error('qualification') is-invalid @enderror" required>
                                <option value="">اختر المؤهل</option>
                                <option value="ثانوي"
                                    {{ old('qualification', $details->qualification) == 'ثانوي' ? 'selected' : '' }}>
                                    ثانوي</option>
                                <option value="دبلوم"
                                    {{ old('qualification', $details->qualification) == 'دبلوم' ? 'selected' : '' }}>دبلوم
                                </option>
                                <option value="بكالوريوس"
                                    {{ old('qualification', $details->qualification) == 'بكالوريوس' ? 'selected' : '' }}>
                                    بكالوريوس</option>
                                <option value="ماجستير"
                                    {{ old('qualification', $details->qualification) == 'ماجستير' ? 'selected' : '' }}>
                                    ماجستير</option>
                                <option value="دكتوراه"
                                    {{ old('qualification', $details->qualification) == 'دكتوراه' ? 'selected' : '' }}>
                                    دكتوراه</option>
                                <option value="أخرى"
                                    {{ old('qualification', $details->qualification) == 'أخرى' ? 'selected' : '' }}>أخرى
                                </option>
                            </select>
                            @error('qualification')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                         <!--    <div class="form-group">
                            <label for="classification_number" class="form-label">
                                رقم التصنيف (إن وجد)
                            </label>
                            <input type="text" id="classification_number" name="classification_number"
                                class="form-control @error('classification_number') is-invalid @enderror"
                                value="{{ old('classification_number', $details->classification_number) }}"
                                placeholder="أدخل رقم التصنيف إن وجد">
                            @error('classification_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        -->
                    </div>

                    <!-- Submit Button -->
                    <div class="text-center">
                        <button type="submit" class="btn-submit" id="submitBtn">
                            <i class="fas fa-save me-2"></i>
                            حفظ البيانات
                        </button>

                        @if ($details->exists && $details->is_completed)
                            <a href="{{ route('student.dashboard') }}" class="btn-secondary">
                                <i class="fas fa-arrow-right me-2"></i>
                                العودة للوحة التحكم
                            </a>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('detailsForm');
            const submitBtn = document.getElementById('submitBtn');
            const progressFill = document.querySelector('.progress-fill');

            // Update progress based on filled fields
            function updateProgress() {
                const requiredFields = form.querySelectorAll('input[required], select[required]');
                let filledFields = 0;

                requiredFields.forEach(field => {
                    if (field.value.trim() !== '') {
                        filledFields++;
                    }
                });

                const progress = (filledFields / requiredFields.length) * 100;
                progressFill.style.width = progress + '%';
            }

            // Add event listeners to all form fields
            const formFields = form.querySelectorAll('input, select');
            formFields.forEach(field => {
                field.addEventListener('input', updateProgress);
                field.addEventListener('change', updateProgress);
            });

            // Form submission
            form.addEventListener('submit', function(e) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>جاري الحفظ...';
            });

            // Initial progress update
            updateProgress();
        });
    </script>
@endsection
