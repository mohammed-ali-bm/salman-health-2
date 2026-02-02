@extends('layouts.admin')

@section('title', 'استيراد الطلاب')

@section('content')
    <div class="import-content">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="admin-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="text-primary mb-2">
                                <i class="fas fa-file-import me-3"></i>
                                استيراد الطلاب من Excel
                            </h2>
                            <p class="text-muted mb-0">رفع ملف Excel لإضافة طلاب جدد بشكل مجمع</p>
                        </div>
                        <a href="{{ route('admin.students.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-right me-2"></i>العودة للقائمة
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

        @if (session('warning'))
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>
                {{ session('warning') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-times-circle me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Validation Errors -->
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                <strong>حدثت أخطاء:</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Import Errors Detail -->
        @if (session('import_errors') && count(session('import_errors')) > 0)
            <div class="admin-card mb-4">
                <div class="admin-card-header">
                    <h3 class="text-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        أخطاء الاستيراد ({{ count(session('import_errors')) }} صف)
                    </h3>
                </div>

                {{-- Show detected headers if available --}}
                @if (session('import_results') && isset(session('import_results')['debug']['detected_headers']))
                    <div class="alert alert-info mb-3">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>الأعمدة المكتشفة في الملف:</strong>
                        <div class="mt-2">
                            @foreach (session('import_results')['debug']['detected_headers'] as $header)
                                <span class="badge bg-secondary me-1 mb-1">{{ $header }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                    <table class="table table-admin table-sm mb-0">
                        <thead class="sticky-top bg-white">
                            <tr>
                                <th width="80">رقم الصف</th>
                                <th>البيانات المستخرجة</th>
                                <th>الأخطاء</th>
                                <th>الأعمدة في الصف</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach (session('import_errors') as $error)
                                <tr>
                                    <td><span class="badge bg-danger">{{ $error['row'] }}</span></td>
                                    <td>
                                        @if(isset($error['data']))
                                            <div class="small">
                                                <div><strong>الاسم:</strong> {{ $error['data']['name'] ?? '<span class="text-danger">فارغ</span>' }}</div>
                                                <div><strong>الاسم EN:</strong> {{ $error['data']['name_en'] ?? '<span class="text-muted">-</span>' }}</div>
                                                <div><strong>رقم الهوية:</strong> {{ $error['data']['id_number'] ?? '<span class="text-danger">فارغ</span>' }}</div>
                                                <div><strong>الجوال:</strong> {{ $error['data']['mobile'] ?? '<span class="text-muted">-</span>' }}</div>
                                                <div><strong>البطاقة:</strong> {{ $error['data']['card_id'] ?? '<span class="text-muted">-</span>' }}</div>
                                            </div>
                                        @else
                                            <span class="text-muted">لا توجد بيانات</span>
                                        @endif
                                    </td>
                                    <td>
                                        <ul class="list-unstyled mb-0">
                                            @foreach ($error['messages'] as $message)
                                                <li class="text-danger"><i class="fas fa-times-circle me-1"></i><small>{{ $message }}</small></li>
                                            @endforeach
                                        </ul>
                                    </td>
                                    <td>
                                        @if(isset($error['raw_headers']))
                                            <div class="small">
                                                @foreach ($error['raw_headers'] as $header)
                                                    <span class="badge bg-light text-dark me-1 mb-1">{{ $header }}</span>
                                                @endforeach
                                            </div>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <div class="alert alert-warning mt-3 mb-0">
                    <i class="fas fa-lightbulb me-2"></i>
                    <strong>نصيحة:</strong> تأكد أن الصف الأول في الملف يحتوي على أسماء الأعمدة بالضبط كما هو موضح في "بنية الملف المطلوبة".
                    <br>
                    الأعمدة المتوقعة: <code>الاسم</code>، <code>الاسم بالإنجليزية</code>، <code>رقم الهوية</code>، <code>رقم الجوال</code>، <code>رقم البطاقة</code>
                </div>
            </div>
        @endif


        <div class="row">
            <!-- Import Form -->
            <div class="col-lg-7">
                <div class="admin-card">
                    <div class="admin-card-header">
                        <h3>
                            <i class="fas fa-upload me-2"></i>
                            رفع ملف الطلاب
                        </h3>
                    </div>

                    <form action="{{ route('admin.students.import') }}" method="POST" enctype="multipart/form-data" id="importForm">
                        @csrf
                        
                        <!-- File Upload Area -->
                        <div class="upload-area mb-4" id="uploadArea">
                            <div class="upload-content">
                                <i class="fas fa-cloud-upload-alt upload-icon"></i>
                                <h4>اختر ملف Excel أو اسحبه هنا</h4>
                                <p class="text-muted">يدعم الملفات بصيغة xlsx, xls, csv</p>
                                <input type="file" name="file" id="fileInput" class="d-none" 
                                    accept=".xlsx,.xls,.csv" required>
                                <button type="button" class="btn btn-admin mt-3" onclick="document.getElementById('fileInput').click()">
                                    <i class="fas fa-folder-open me-2"></i>اختر ملف
                                </button>
                            </div>
                            <div class="file-info d-none" id="fileInfo">
                                <i class="fas fa-file-excel file-icon"></i>
                                <div class="file-details">
                                    <strong id="fileName"></strong>
                                    <small id="fileSize" class="text-muted d-block"></small>
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-danger" id="removeFile">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Options -->
                        <div class="mb-4">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="updateExisting" name="update_existing" value="1">
                                <label class="form-check-label" for="updateExisting">
                                    <strong>تحديث الطلاب الموجودين</strong>
                                    <small class="text-muted d-block">
                                        إذا كان رقم الهوية موجود مسبقاً، سيتم تحديث بياناته
                                    </small>
                                </label>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="d-flex gap-3">
                            <button type="submit" class="btn btn-admin btn-lg" id="submitBtn" disabled>
                                <i class="fas fa-file-import me-2"></i>
                                استيراد الطلاب
                            </button>
                            <a href="{{ route('admin.students.index') }}" class="btn btn-outline-secondary btn-lg">
                                إلغاء
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Instructions & Template -->
            <div class="col-lg-5">
                <!-- Download Template -->
                <div class="admin-card mb-4">
                    <div class="admin-card-header">
                        <h3>
                            <i class="fas fa-download me-2"></i>
                            نموذج الملف
                        </h3>
                    </div>
                    <p class="text-muted mb-3">
                        قم بتحميل النموذج وتعبئته ببيانات الطلاب ثم رفعه
                    </p>
                    <a href="{{ route('admin.students.import.template') }}" class="btn btn-admin-outline">
                        <i class="fas fa-file-excel me-2"></i>
                        تحميل نموذج Excel
                    </a>
                </div>

                <!-- File Structure -->
                <div class="admin-card mb-4">
                    <div class="admin-card-header">
                        <h3>
                            <i class="fas fa-table me-2"></i>
                            بنية الملف المطلوبة
                        </h3>
                    </div>
                    <p class="text-muted mb-3">
                        يجب أن يحتوي الملف على العناوين التالية في الصف الأول:
                    </p>
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>العنوان</th>
                                    <th>الوصف</th>
                                    <th>مطلوب</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><code>الاسم</code></td>
                                    <td>اسم الطالب بالعربية</td>
                                    <td><i class="fas fa-check text-success"></i></td>
                                </tr>
                                <tr>
                                    <td><code>الاسم بالإنجليزية</code></td>
                                    <td>اسم الطالب بالإنجليزية</td>
                                    <td><i class="fas fa-minus text-muted"></i></td>
                                </tr>
                                <tr>
                                    <td><code>رقم الهوية</code></td>
                                    <td>رقم الهوية الوطنية</td>
                                    <td><i class="fas fa-check text-success"></i></td>
                                </tr>
                                <tr>
                                    <td><code>رقم الجوال</code></td>
                                    <td>رقم جوال الطالب</td>
                                    <td><i class="fas fa-minus text-muted"></i></td>
                                </tr>
                                <tr>
                                    <td><code>رقم البطاقة</code></td>
                                    <td>رقم بطاقة الطالب</td>
                                    <td><i class="fas fa-minus text-muted"></i></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Notes -->
                <div class="admin-card">
                    <div class="admin-card-header">
                        <h3>
                            <i class="fas fa-info-circle me-2"></i>
                            ملاحظات هامة
                        </h3>
                    </div>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <i class="fas fa-key text-primary me-2"></i>
                            سيتم إنشاء <strong>رمز فريد (Token)</strong> لكل طالب جديد تلقائياً
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-exclamation-triangle text-warning me-2"></i>
                            <strong>رقم الهوية</strong> يستخدم للتحقق من تكرار الطلاب
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-file-alt text-info me-2"></i>
                            يجب أن يكون <strong>الصف الأول</strong> يحتوي على العناوين
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-globe text-success me-2"></i>
                            يدعم العناوين <strong>بالعربية والإنجليزية</strong>
                        </li>
                        <li>
                            <i class="fas fa-database text-secondary me-2"></i>
                            الحد الأقصى لحجم الملف: <strong>10 ميجابايت</strong>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('styles')
    <style>
        .upload-area {
            border: 2px dashed var(--gray-300);
            border-radius: var(--border-radius);
            padding: 3rem 2rem;
            text-align: center;
            background: var(--gray-50);
            transition: var(--transition);
            cursor: pointer;
        }

        .upload-area:hover,
        .upload-area.dragover {
            border-color: var(--primary);
            background: rgba(30, 64, 175, 0.05);
        }

        .upload-area .upload-icon {
            font-size: 4rem;
            color: var(--primary);
            margin-bottom: 1rem;
        }

        .upload-area h4 {
            color: var(--gray-700);
            margin-bottom: 0.5rem;
        }

        .upload-area .file-info {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            padding: 1.5rem;
        }

        .upload-area .file-icon {
            font-size: 3rem;
            color: var(--success);
        }

        .upload-area .file-details {
            text-align: right;
        }

        .form-check-input:checked {
            background-color: var(--primary);
            border-color: var(--primary);
        }

        .table code {
            background: var(--gray-100);
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            font-size: 0.8rem;
            color: var(--gray-800);
        }

        /* Loading state for form submission */
        #importForm.loading .btn-admin {
            opacity: 0.7;
            pointer-events: none;
        }

        #importForm.loading .btn-admin::before {
            content: '\f110';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            animation: spin 1s linear infinite;
            margin-left: 0.5rem;
        }

        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
    </style>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const uploadArea = document.getElementById('uploadArea');
            const fileInput = document.getElementById('fileInput');
            const fileInfo = document.getElementById('fileInfo');
            const uploadContent = document.querySelector('.upload-content');
            const fileName = document.getElementById('fileName');
            const fileSize = document.getElementById('fileSize');
            const removeFile = document.getElementById('removeFile');
            const submitBtn = document.getElementById('submitBtn');
            const importForm = document.getElementById('importForm');

            // Format file size
            function formatFileSize(bytes) {
                if (bytes === 0) return '0 بايت';
                const k = 1024;
                const sizes = ['بايت', 'كيلوبايت', 'ميجابايت', 'جيجابايت'];
                const i = Math.floor(Math.log(bytes) / Math.log(k));
                return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
            }

            // Handle file selection
            function handleFile(file) {
                if (file) {
                    const validTypes = [
                        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                        'application/vnd.ms-excel',
                        'text/csv'
                    ];
                    const validExtensions = ['.xlsx', '.xls', '.csv'];
                    const fileExtension = '.' + file.name.split('.').pop().toLowerCase();
                    
                    if (!validExtensions.includes(fileExtension)) {
                        alert('يرجى اختيار ملف Excel بصيغة xlsx, xls, أو csv');
                        return;
                    }

                    fileName.textContent = file.name;
                    fileSize.textContent = formatFileSize(file.size);
                    uploadContent.classList.add('d-none');
                    fileInfo.classList.remove('d-none');
                    submitBtn.disabled = false;
                }
            }

            // File input change
            fileInput.addEventListener('change', function() {
                handleFile(this.files[0]);
            });

            // Drag and drop
            uploadArea.addEventListener('dragover', function(e) {
                e.preventDefault();
                this.classList.add('dragover');
            });

            uploadArea.addEventListener('dragleave', function() {
                this.classList.remove('dragover');
            });

            uploadArea.addEventListener('drop', function(e) {
                e.preventDefault();
                this.classList.remove('dragover');
                const file = e.dataTransfer.files[0];
                if (file) {
                    // Create a new FileList-like object
                    const dataTransfer = new DataTransfer();
                    dataTransfer.items.add(file);
                    fileInput.files = dataTransfer.files;
                    handleFile(file);
                }
            });

            // Click to upload
            uploadArea.addEventListener('click', function(e) {
                if (e.target === uploadArea || e.target.closest('.upload-content')) {
                    fileInput.click();
                }
            });

            // Remove file
            removeFile.addEventListener('click', function(e) {
                e.stopPropagation();
                fileInput.value = '';
                uploadContent.classList.remove('d-none');
                fileInfo.classList.add('d-none');
                submitBtn.disabled = true;
            });

            // Form submission loading state
            importForm.addEventListener('submit', function() {
                this.classList.add('loading');
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>جاري الاستيراد...';
                submitBtn.disabled = true;
            });
        });
    </script>
@endsection
