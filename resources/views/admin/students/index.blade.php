@extends('layouts.admin')

@section('title', 'إدارة الطلاب')

@section('content')
    <div class="students-content">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="admin-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="text-primary mb-2">
                                <i class="fas fa-users me-3"></i>
                                إدارة الطلاب
                            </h2>
                            <p class="text-muted mb-0">إدارة جميع بيانات الطلاب والمعلومات الشخصية</p>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.students.import.form') }}" class="btn btn-admin-outline">
                                <i class="fas fa-file-import me-2"></i>استيراد من Excel
                            </a>
                            <a href="{{ route('admin.students.create') }}" class="btn btn-admin">
                                <i class="fas fa-plus me-2"></i>إضافة طالب جديد
                            </a>
                        </div>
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

        <!-- Search and Filters -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="admin-card">
                    <form method="GET" action="{{ route('admin.students.index') }}" class="mb-0">
                        <div class="row align-items-end">
                            <!-- Search -->
                            <div class="col-md-4 mb-3">
                                <label for="search" class="form-label">البحث</label>
                                <input type="text" class="form-control" id="search" name="search"
                                    value="{{ request('search') }}" placeholder="ابحث بالاسم، رقم الهوية، أو الجوال">
                            </div>

                            <!-- Status Filter -->
                            <div class="col-md-2 mb-3">
                                <label for="status" class="form-label">حالة التسجيل</label>
                                <select class="form-control" id="status" name="status">
                                    <option value="">الكل</option>
                                    <option value="registered" {{ request('status') == 'registered' ? 'selected' : '' }}>
                                        مسجل</option>
                                    <option value="unregistered"
                                        {{ request('status') == 'unregistered' ? 'selected' : '' }}>غير مسجل</option>
                                </select>
                            </div>

                            <!-- Signature Type Filter -->
                            <div class="col-md-2 mb-3">
                                <label for="signature_type" class="form-label">نوع التوقيع</label>
                                <select class="form-control" id="signature_type" name="signature_type">
                                    <option value="">الكل</option>
                                    <option value="draw" {{ request('signature_type') == 'draw' ? 'selected' : '' }}>رسم
                                    </option>
                                    <option value="upload" {{ request('signature_type') == 'upload' ? 'selected' : '' }}>رفع
                                        ملف</option>
                                    <option value="none" {{ request('signature_type') == 'none' ? 'selected' : '' }}>بدون
                                        توقيع</option>
                                </select>
                            </div>

                            <!-- Fingerprint Filter -->
                            <div class="col-md-2 mb-3">
                                <label for="fingerprint" class="form-label">البصمة</label>
                                <select class="form-control" id="fingerprint" name="fingerprint">
                                    <option value="">الكل</option>
                                    <option value="with_fingerprint"
                                        {{ request('fingerprint') == 'with_fingerprint' ? 'selected' : '' }}>مع البصمة
                                    </option>
                                    <option value="without_fingerprint"
                                        {{ request('fingerprint') == 'without_fingerprint' ? 'selected' : '' }}>بدون بصمة
                                    </option>
                                </select>
                            </div>

                            <!-- Sort -->
                            <div class="col-md-2 mb-3">
                                <label for="sort" class="form-label">الترتيب</label>
                                <select class="form-control" id="sort" name="sort">
                                    <option value="created_at"
                                        {{ request('sort', 'created_at') == 'created_at' ? 'selected' : '' }}>تاريخ التسجيل
                                    </option>
                                    <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>الاسم</option>
                                    <option value="id_number" {{ request('sort') == 'id_number' ? 'selected' : '' }}>رقم
                                        الهوية</option>
                                </select>
                                <input type="hidden" name="order" value="{{ request('order', 'desc') }}">
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex gap-2 justify-content-between">
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-admin">
                                    <i class="fas fa-search me-2"></i>تطبيق المرشحات
                                </button>
                                <a href="{{ route('admin.students.index') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-undo me-2"></i>إعادة تعيين
                                </a>
                                <a href="{{ route('admin.students.export') }}{{ request()->getQueryString() ? '?' . request()->getQueryString() : '' }}"
                                    class="btn btn-outline-info" title="تصدير البيانات المصفاة حالياً">
                                    <i class="fas fa-download me-2"></i>تصدير البيانات
                                </a>
                            </div>
                            <div class="text-muted small">
                                @if (request()->hasAny(['search', 'status', 'signature_type', 'fingerprint']))
                                    عرض {{ $students->total() }} من أصل {{ \App\Models\Student::count() }} طالب
                                @else
                                    عرض {{ $students->total() }} طالب
                                @endif
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="admin-stats mb-4">
            <div class="stat-card">
                <div class="icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="number">{{ $totalFiltered ?? $students->total() }}</div>
                <div class="label">إجمالي النتائج</div>
            </div>
            <div class="stat-card">
                <div class="icon">
                    <i class="fas fa-user-check"></i>
                </div>
                <div class="number">{{ $registeredFiltered ?? 0 }}</div>
                <div class="label">الطلاب المسجلين</div>
            </div>
            <div class="stat-card">
                <div class="icon">
                    <i class="fas fa-fingerprint"></i>
                </div>
                <div class="number">{{ $fingerprintFiltered ?? 0 }}</div>
                <div class="label">طلاب بالبصمة</div>
            </div>
            <div class="stat-card">
                <div class="icon">
                    <i class="fas fa-percentage"></i>
                </div>
                <div class="number">
                    {{ ($totalFiltered ?? $students->total()) > 0 ? round((($registeredFiltered ?? 0) / ($totalFiltered ?? $students->total())) * 100, 1) : 0 }}%
                </div>
                <div class="label">نسبة التسجيل</div>
            </div>
        </div>

        <!-- Students List -->
        <div class="row">
            <div class="col-12">
                <div class="admin-card">
                    @if ($students->count() > 0)
                        <!-- Bulk Actions -->
                        <div class="d-flex gap-2 mb-3">
                            <button type="button" class="btn btn-sm btn-outline-secondary" id="selectAllBtn">
                                <i class="fas fa-check-square me-1"></i>تحديد الكل
                            </button>
                            <div class="dropdown" id="bulkActionsDropdown" style="display: none;">
                                <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button"
                                    data-bs-toggle="dropdown">
                                    <i class="fas fa-cogs me-1"></i>العمليات الجماعية (<span id="selectedCount">0</span>)
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="#"
                                            onclick="bulkAction('regenerate_tokens')">
                                            <i class="fas fa-sync text-warning me-2"></i>إنشاء رموز جديدة
                                        </a></li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li><a class="dropdown-item text-danger" href="#"
                                            onclick="bulkAction('delete')">
                                            <i class="fas fa-trash me-2"></i>حذف المحدد
                                        </a></li>
                                </ul>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-admin mb-0">
                                <thead>
                                    <tr>
                                        <th width="50">
                                            <input type="checkbox" id="selectAll" class="form-check-input">
                                        </th>
                                        <th>
                                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'name', 'order' => request('sort') == 'name' && request('order') == 'asc' ? 'desc' : 'asc']) }}"
                                                class="text-decoration-none {{ request('sort') == 'name' ? 'text-primary' : 'text-dark' }}">
                                                اسم الطالب
                                                @if (request('sort') == 'name')
                                                    <i
                                                        class="fas fa-sort-{{ request('order') == 'desc' ? 'down' : 'up' }} ms-1"></i>
                                                @endif
                                            </a>
                                        </th>
                                        <th>الاسم بالإنجليزية</th>
                                        <th>
                                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'id_number', 'order' => request('sort') == 'id_number' && request('order') == 'asc' ? 'desc' : 'asc']) }}"
                                                class="text-decoration-none {{ request('sort') == 'id_number' ? 'text-primary' : 'text-dark' }}">
                                                رقم الهوية
                                                @if (request('sort') == 'id_number')
                                                    <i
                                                        class="fas fa-sort-{{ request('order') == 'desc' ? 'down' : 'up' }} ms-1"></i>
                                                @endif
                                            </a>
                                        </th>
                                        <th>رقم الجوال</th>
                                        <th>الحالة</th>
                                        <th>
                                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'created_at', 'order' => request('sort') == 'created_at' && request('order') == 'asc' ? 'desc' : 'asc']) }}"
                                                class="text-decoration-none {{ request('sort') == 'created_at' || !request('sort') ? 'text-primary' : 'text-dark' }}">
                                                تاريخ التسجيل
                                                @if (request('sort') == 'created_at' || !request('sort'))
                                                    <i
                                                        class="fas fa-sort-{{ request('order', 'desc') == 'desc' ? 'down' : 'up' }} ms-1"></i>
                                                @endif
                                            </a>
                                        </th>
                                        <th>الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($students as $student)
                                        <tr>
                                            <td>
                                                <input type="checkbox" class="form-check-input student-checkbox"
                                                    value="{{ $student->id }}">
                                            </td>
                                            <td>
                                                <strong>{{ $student->name }}</strong>
                                            </td>
                                            <td>
                                                {{ $student->name_en ?: 'غير محدد' }}
                                            </td>
                                            <td>
                                                <code>{{ $student->id_number }}</code>
                                            </td>
                                            <td>
                                                {{ $student->mobile ?: 'غير محدد' }}
                                            </td>
                                            <td>
                                                @if ($student->signature_type)
                                                    <span class="badge bg-success">مسجل</span>
                                                @else
                                                    <span class="badge bg-warning">غير مسجل</span>
                                                @endif

                                                @if ($student->fingerprint_position)
                                                    <span class="badge bg-info">بصمة</span>
                                                @endif
                                            </td>
                                            <td>
                                                <small class="text-muted">
                                                    {{ $student->created_at ? $student->created_at->locale('ar')->diffForHumans() : 'غير محدد' }}
                                                </small>
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('admin.students.show', $student) }}"
                                                        class="btn btn-sm btn-outline-info" title="عرض">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('admin.students.edit', $student) }}"
                                                        class="btn btn-sm btn-outline-warning" title="تعديل">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('admin.students.destroy', $student) }}"
                                                        method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger"
                                                            title="حذف"
                                                            onclick="return confirmDelete('هل أنت متأكد من حذف هذا الطالب؟')">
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
                        @if ($students->hasPages())
                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <div class="text-muted small">
                                    عرض {{ $students->firstItem() }} إلى {{ $students->lastItem() }}
                                    من إجمالي {{ $students->total() }} طالب
                                </div>
                                <div>
                                    {{ $students->links() }}
                                </div>
                                <div class="text-muted small">
                                    الصفحة {{ $students->currentPage() }} من {{ $students->lastPage() }}
                                </div>
                            </div>
                        @endif
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-users text-muted mb-3" style="font-size: 4rem;"></i>
                            <h4 class="text-muted mb-3">لا يوجد طلاب</h4>
                            <p class="text-muted mb-4">لم يتم إضافة أي طلاب بعد</p>
                            <a href="{{ route('admin.students.create') }}" class="btn btn-admin">
                                <i class="fas fa-plus me-2"></i>إضافة أول طالب
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Auto-submit form on filter change
            const filterSelects = document.querySelectorAll('#status, #signature_type, #fingerprint, #sort');
            filterSelects.forEach(select => {
                select.addEventListener('change', function() {
                    this.closest('form').submit();
                });
            });

            // Search on Enter key
            const searchInput = document.getElementById('search');
            searchInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    this.closest('form').submit();
                }
            });

            // Clear search button
            if (searchInput.value) {
                const clearBtn = document.createElement('button');
                clearBtn.type = 'button';
                clearBtn.className = 'btn btn-sm btn-outline-secondary';
                clearBtn.innerHTML = '<i class="fas fa-times"></i>';
                clearBtn.style.position = 'absolute';
                clearBtn.style.right = '10px';
                clearBtn.style.top = '50%';
                clearBtn.style.transform = 'translateY(-50%)';
                clearBtn.style.zIndex = '10';

                searchInput.style.paddingRight = '40px';
                searchInput.parentNode.style.position = 'relative';
                searchInput.parentNode.appendChild(clearBtn);

                clearBtn.addEventListener('click', function() {
                    searchInput.value = '';
                    searchInput.closest('form').submit();
                });
            }

            // Sort order toggle
            const sortSelect = document.getElementById('sort');
            const orderInput = document.querySelector('input[name="order"]');

            sortSelect.addEventListener('change', function() {
                // Reset to desc when changing sort field
                orderInput.value = 'desc';
            });

            // Add sort order toggle button
            const sortContainer = sortSelect.parentNode;
            const toggleBtn = document.createElement('button');
            toggleBtn.type = 'button';
            toggleBtn.className = 'btn btn-sm btn-outline-secondary mt-2';
            toggleBtn.innerHTML = orderInput.value === 'desc' ?
                '<i class="fas fa-sort-amount-down"></i> تنازلي' :
                '<i class="fas fa-sort-amount-up"></i> تصاعدي';

            sortContainer.appendChild(toggleBtn);

            toggleBtn.addEventListener('click', function() {
                orderInput.value = orderInput.value === 'desc' ? 'asc' : 'desc';
                this.innerHTML = orderInput.value === 'desc' ?
                    '<i class="fas fa-sort-amount-down"></i> تنازلي' :
                    '<i class="fas fa-sort-amount-up"></i> تصاعدي';
                sortSelect.closest('form').submit();
            });

            // Highlight active filters
            const activeFilters = ['status', 'signature_type', 'fingerprint'];
            activeFilters.forEach(filterId => {
                const filter = document.getElementById(filterId);
                if (filter && filter.value) {
                    filter.classList.add('border-primary', 'shadow-sm');
                    filter.parentNode.querySelector('label').classList.add('text-primary', 'fw-bold');
                }
            });

            // Show/hide results info
            const resultsInfo = document.querySelector('.text-muted.small');
            if (resultsInfo) {
                resultsInfo.classList.add('fade-in');
            }

            // Bulk selection functionality
            const selectAllCheckbox = document.getElementById('selectAll');
            const studentCheckboxes = document.querySelectorAll('.student-checkbox');
            const selectedCountSpan = document.getElementById('selectedCount');
            const bulkActionsDropdown = document.getElementById('bulkActionsDropdown');
            const selectAllBtn = document.getElementById('selectAllBtn');

            function updateBulkActions() {
                const checkedBoxes = document.querySelectorAll('.student-checkbox:checked');
                const count = checkedBoxes.length;

                selectedCountSpan.textContent = count;
                bulkActionsDropdown.style.display = count > 0 ? 'block' : 'none';

                selectAllCheckbox.indeterminate = count > 0 && count < studentCheckboxes.length;
                selectAllCheckbox.checked = count === studentCheckboxes.length;
            }

            // Select all functionality
            selectAllCheckbox?.addEventListener('change', function() {
                studentCheckboxes.forEach(checkbox => {
                    checkbox.checked = this.checked;
                });
                updateBulkActions();
            });

            selectAllBtn?.addEventListener('click', function() {
                const allChecked = document.querySelectorAll('.student-checkbox:checked').length ===
                    studentCheckboxes.length;
                studentCheckboxes.forEach(checkbox => {
                    checkbox.checked = !allChecked;
                });
                updateBulkActions();
            });

            // Individual checkbox change
            studentCheckboxes.forEach(checkbox => {
                checkbox.addEventListener('change', updateBulkActions);
            });

            // Initial state
            updateBulkActions();
        });

        // Bulk actions
        function bulkAction(action) {
            const checkedBoxes = document.querySelectorAll('.student-checkbox:checked');
            const studentIds = Array.from(checkedBoxes).map(cb => cb.value);

            if (studentIds.length === 0) {
                alert('يرجى اختيار طالب واحد على الأقل');
                return;
            }

            let confirmMessage = '';
            switch (action) {
                case 'delete':
                    confirmMessage = `هل أنت متأكد من حذف ${studentIds.length} طالب؟`;
                    break;
                case 'regenerate_tokens':
                    confirmMessage = `هل أنت متأكد من إنشاء رموز جديدة لـ ${studentIds.length} طالب؟`;
                    break;
            }

            if (confirm(confirmMessage)) {
                // Create form and submit
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route('admin.students.bulkAction') }}';

                // Add CSRF token
                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = '{{ csrf_token() }}';
                form.appendChild(csrfToken);

                // Add action
                const actionInput = document.createElement('input');
                actionInput.type = 'hidden';
                actionInput.name = 'action';
                actionInput.value = action;
                form.appendChild(actionInput);

                // Add student IDs
                studentIds.forEach(id => {
                    const idInput = document.createElement('input');
                    idInput.type = 'hidden';
                    idInput.name = 'student_ids[]';
                    idInput.value = id;
                    form.appendChild(idInput);
                });

                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
@endsection
