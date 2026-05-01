@extends('layouts.app')

@section('title', 'المواد العلمية')

@section('styles')
    <style>
        /* Materials Page Specific Styles */
        .filter-container {
            background: white;
            border-radius: var(--border-radius);
            padding: 20px;
            box-shadow: var(--box-shadow);
            margin-bottom: 30px;
        }

        .filter-title {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 15px;
            color: var(--primary-dark);
        }

        .filter-badge {
            display: inline-block;
            padding: 8px 15px;
            margin: 0 5px 10px 0;
            background: white;
            border: 1px solid var(--gray-light);
            border-radius: 30px;
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--gray);
            cursor: pointer;
            transition: var(--transition);
        }

        .filter-badge:hover,
        .filter-badge.active {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
            transform: translateY(-2px);
        }

        /* Material Card */
        .material-card {
            background: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--box-shadow);
            transition: var(--transition);
            position: relative;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .material-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--box-shadow-hover);
        }

        .material-header {
            background: var(--gradient-primary);
            color: white;
            padding: 15px 20px;
            font-weight: 700;
            font-size: 1.1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .material-subject {
            display: inline-block;
            background: rgba(255, 255, 255, 0.2);
            padding: 5px 10px;
            border-radius: 30px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .material-body {
            padding: 20px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .material-meta {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            color: var(--gray);
            font-size: 0.9rem;
        }

        .material-meta i {
            color: var(--primary-light);
            margin-left: 8px;
        }

        .material-meta span {
            margin-left: 15px;
            display: flex;
            align-items: center;
        }

        .material-teacher {
            display: flex;
            align-items: center;
            display: none;
            margin-bottom: 15px;
        }

        .teacher-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            overflow: hidden;
            margin-left: 10px;
        }

        .teacher-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .teacher-info {
            font-size: 0.9rem;
        }

        .teacher-name {
            font-weight: 600;
            color: var(--gray-dark);
        }

        .teacher-title {
            color: var(--gray);
            font-size: 0.85rem;
            display: block;
        }

        .material-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--gray-dark);
            margin-bottom: 10px;
        }

        .material-description {
            color: var(--gray);
            margin-bottom: 15px;
            flex-grow: 1;
        }

        .material-actions {
            display: flex;
            gap: 10px;
            margin-top: auto;
        }

        .btn-download {
            background: var(--primary-light);
            color: white;
            border-radius: 4px;
            padding: 8px 15px;
            font-weight: 600;
            transition: var(--transition);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }

        .btn-download i {
            margin-left: 8px;
        }

        .btn-download:hover {
            background: var(--primary);
            transform: translateY(-2px);
            color: white;
        }

        .btn-preview {
            background: transparent;
            color: var(--primary);
            border: 1px solid var(--primary-light);
            border-radius: 4px;
            padding: 8px 15px;
            font-weight: 600;
            transition: var(--transition);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }

        .btn-preview i {
            margin-left: 8px;
        }

        .btn-preview:hover {
            background: rgba(67, 97, 238, 0.1);
            transform: translateY(-2px);
            color: var(--primary);
        }

        .material-format {
            position: absolute;
            top: 15px;
            left: 15px;
            width: 40px;
            height: 40px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            color: var(--primary);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        /* Material Types */
        .format-pdf {
            color: #e53935;
        }

        .format-doc {
            color: #1565c0;
        }

        .format-ppt {
            color: #e65100;
        }

        .format-video {
            color: #e91e63;
        }

        .format-audio {
            color: #6a1b9a;
        }

        .format-zip {
            color: #795548;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
        }

        .empty-state-icon {
            font-size: 3rem;
            color: var(--primary-light);
            margin-bottom: 20px;
            opacity: 0.7;
        }

        .empty-state-title {
            font-weight: 700;
            font-size: 1.4rem;
            margin-bottom: 10px;
            color: var(--gray-dark);
        }

        .empty-state-description {
            color: var(--gray);
            margin-bottom: 20px;
            max-width: 400px;
            margin-left: auto;
            margin-right: auto;
        }
    </style>
@endsection

@section('content')
    <!-- Page Header -->
    <header class="page-header">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <h1 class="page-title" data-aos="fade-right">المواد العلمية</h1>
                    <p class="page-subtitle" data-aos="fade-right" data-aos-delay="100">استعرض وحمل المواد العلمية للمتلقى الصحي الثاني</p>
                </div>
                <div class="col-lg-6 d-flex justify-content-end align-items-center">
                    <div class="page-header-img" data-aos="fade-left">

                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="content-area">
        <div class="container">
            <!-- Search and Filter Section -->
            <div class="row mb-4">
                <div class="col-lg-12" data-aos="fade-up">
                    <div class="filter-container">
                        <div class="row">
                            <div class="col-lg-5 mb-3 mb-lg-0">
                                <div class="input-group">
                                    <input type="text" class="form-control" placeholder="ابحث عن المواد العلمية..."
                                        aria-label="بحث">
                                    <button class="btn btn-primary" type="button">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>
                            {{-- <div class="col-lg-7">
                                <div class="filter-title d-inline-block ms-2">تصفية حسب:</div>
                                <div class="filter-badge active">الكل</div>
                                <div class="filter-badge">الرياضيات</div>
                                <div class="filter-badge">العلوم</div>
                                <div class="filter-badge">اللغة العربية</div>
                                <div class="filter-badge">اللغة الإنجليزية</div>
                            </div> --}}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Materials Grid -->
            <div class="row">
                <!-- Material Card 1 -->
                <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="material-card">
                        <div class="material-header">
                            <span>الرياضيات</span>
                            <span class="material-subject">الاسبوع الاول</span>
                        </div>
                        <div class="material-format">
                            <i class="far fa-file-pdf format-pdf"></i>
                        </div>
                        <div class="material-body">
                            <div class="material-teacher">
                                <div class="teacher-avatar">
                                    <img src="https://randomuser.me/api/portraits/men/41.jpg" alt="أستاذ محمد">
                                </div>
                                <div class="teacher-info">
                                    <div class="teacher-name">د. محمد أحمد</div>
                                    <span class="teacher-title">أستاذ الرياضيات</span>
                                </div>
                            </div>

                            <h3 class="material-title">التفاضل والتكامل - شرح الوحدة الأولى</h3>
                            <p class="material-description">شرح مفصل للوحدة الأولى من مقرر التفاضل والتكامل، يتضمن الأمثلة
                                المحلولة والتمارين.</p>

                            <div class="material-meta">
                                <span><i class="far fa-calendar-alt"></i> 15 مايو  2025</span>
                                <span><i class="far fa-file"></i> 4.2 MB</span>
                            </div>

                            <div class="material-actions">
                                <a href="#" class="btn-download"><i class="fas fa-download"></i> تحميل</a>
                                <a href="#" class="btn-preview"><i class="far fa-eye"></i> معاينة</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Material Card 2 -->
                <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="material-card">
                        <div class="material-header">
                            <span>العلوم</span>
                            <span class="material-subject">الاسبوع الاول</span>
                        </div>
                        <div class="material-format">
                            <i class="far fa-file-powerpoint format-ppt"></i>
                        </div>
                        <div class="material-body">
                            <div class="material-teacher">
                                <div class="teacher-avatar">
                                    <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="أستاذة سارة">
                                </div>
                                <div class="teacher-info">
                                    <div class="teacher-name">د. سارة خالد</div>
                                    <span class="teacher-title">أستاذة الفيزياء</span>
                                </div>
                            </div>

                            <h3 class="material-title">قوانين نيوتن للحركة - شرائح العرض</h3>
                            <p class="material-description">عرض تقديمي لقوانين نيوتن الثلاثة للحركة مع الرسوم التوضيحية
                                والتطبيقات العملية.</p>

                            <div class="material-meta">
                                <span><i class="far fa-calendar-alt"></i> 10 مايو  2025</span>
                                <span><i class="far fa-file"></i> 6.5 MB</span>
                            </div>

                            <div class="material-actions">
                                <a href="#" class="btn-download"><i class="fas fa-download"></i> تحميل</a>
                                <a href="#" class="btn-preview"><i class="far fa-eye"></i> معاينة</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Material Card 3 -->
                <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="material-card">
                        <div class="material-header">
                            <span>اللغة العربية</span>
                            <span class="material-subject">الاسبوع الاول</span>
                        </div>
                        <div class="material-format">
                            <i class="far fa-file-word format-doc"></i>
                        </div>
                        <div class="material-body">
                            <div class="material-teacher">
                                <div class="teacher-avatar">
                                    <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="أستاذ عبدالله">
                                </div>
                                <div class="teacher-info">
                                    <div class="teacher-name">أ. عبدالله محمد</div>
                                    <span class="teacher-title">أستاذ اللغة العربية</span>
                                </div>
                            </div>

                            <h3 class="material-title">البلاغة العربية - المجاز والاستعارة</h3>
                            <p class="material-description">ملخص شامل لدروس المجاز والاستعارة في البلاغة العربية مع أمثلة
                                من الشعر والنثر.</p>

                            <div class="material-meta">
                                <span><i class="far fa-calendar-alt"></i> 8 مايو  2025</span>
                                <span><i class="far fa-file"></i> 2.8 MB</span>
                            </div>

                            <div class="material-actions">
                                <a href="#" class="btn-download"><i class="fas fa-download"></i> تحميل</a>
                                <a href="#" class="btn-preview"><i class="far fa-eye"></i> معاينة</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Material Card 4 -->
                <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="material-card">
                        <div class="material-header">
                            <span>اللغة الإنجليزية</span>
                            <span class="material-subject">الاسبوع الاول</span>
                        </div>
                        <div class="material-format">
                            <i class="fas fa-video format-video"></i>
                        </div>
                        <div class="material-body">
                            <div class="material-teacher">
                                <div class="teacher-avatar">
                                    <img src="https://randomuser.me/api/portraits/women/66.jpg" alt="أستاذة نورة">
                                </div>
                                <div class="teacher-info">
                                    <div class="teacher-name">أ. نورة العتيبي</div>
                                    <span class="teacher-title">أستاذة اللغة الإنجليزية</span>
                                </div>
                            </div>

                            <h3 class="material-title">تحدث مثل المتحدثين الأصليين - فيديو تعليمي</h3>
                            <p class="material-description">فيديو تعليمي يشرح كيفية تحسين مهارات المحادثة باللغة الإنجليزية
                                واكتساب اللكنة الصحيحة.</p>

                            <div class="material-meta">
                                <span><i class="far fa-calendar-alt"></i> 5 مايو  2025</span>
                                <span><i class="far fa-file"></i> 240 MB</span>
                            </div>

                            <div class="material-actions">
                                <a href="#" class="btn-download"><i class="fas fa-download"></i> تحميل</a>
                                <a href="#" class="btn-preview"><i class="far fa-eye"></i> معاينة</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Material Card 5 -->
                <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="material-card">
                        <div class="material-header">
                            <span>الرياضيات</span>
                            <span class="material-subject">الاسبوع الاول</span>
                        </div>
                        <div class="material-format">
                            <i class="fas fa-headphones format-audio"></i>
                        </div>
                        <div class="material-body">
                            <div class="material-teacher">
                                <div class="teacher-avatar">
                                    <img src="https://randomuser.me/api/portraits/men/41.jpg" alt="أستاذ محمد">
                                </div>
                                <div class="teacher-info">
                                    <div class="teacher-name">د. محمد أحمد</div>
                                    <span class="teacher-title">أستاذ الرياضيات</span>
                                </div>
                            </div>

                            <h3 class="material-title">مراجعة نهائية - المتجهات والمصفوفات</h3>
                            <p class="material-description">تسجيل صوتي لمراجعة شاملة لوحدة المتجهات والمصفوفات استعدادًا
                                للاختبار النهائي.</p>

                            <div class="material-meta">
                                <span><i class="far fa-calendar-alt"></i> 3 مايو  2025</span>
                                <span><i class="far fa-file"></i> 45 MB</span>
                            </div>

                            <div class="material-actions">
                                <a href="#" class="btn-download"><i class="fas fa-download"></i> تحميل</a>
                                <a href="#" class="btn-preview"><i class="far fa-play"></i> استماع</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Material Card 6 -->
                <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="material-card">
                        <div class="material-header">
                            <span>العلوم</span>
                            <span class="material-subject">الاسبوع الاول</span>
                        </div>
                        <div class="material-format">
                            <i class="far fa-file-archive format-zip"></i>
                        </div>
                        <div class="material-body">
                            <div class="material-teacher">
                                <div class="teacher-avatar">
                                    <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="أستاذة سارة">
                                </div>
                                <div class="teacher-info">
                                    <div class="teacher-name">د. سارة خالد</div>
                                    <span class="teacher-title">أستاذة الفيزياء</span>
                                </div>
                            </div>

                            <h3 class="material-title">حزمة مصادر تعليمية - الكهرباء والمغناطيسية</h3>
                            <p class="material-description">مجموعة ملفات تحتوي على صور ورسوم بيانية وتمارين وحلول لوحدة
                                الكهرباء والمغناطيسية.</p>

                            <div class="material-meta">
                                <span><i class="far fa-calendar-alt"></i> 1 مايو  2025</span>
                                <span><i class="far fa-file"></i> 120 MB</span>
                            </div>

                            <div class="material-actions">
                                <a href="#" class="btn-download"><i class="fas fa-download"></i> تحميل</a>
                                <a href="#" class="btn-preview"><i class="far fa-eye"></i> معاينة</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pagination -->
            <div class="row mt-4">
                <div class="col-12">
                    <nav aria-label="Page navigation">
                        <ul class="pagination justify-content-center">
                            <li class="page-item disabled">
                                <a class="page-link" href="#" aria-label="السابق">
                                    <span aria-hidden="true">&laquo;</span>
                                </a>
                            </li>
                            <li class="page-item active"><a class="page-link" href="#">1</a></li>
                            <li class="page-item"><a class="page-link" href="#">2</a></li>
                            <li class="page-item"><a class="page-link" href="#">3</a></li>
                            <li class="page-item">
                                <a class="page-link" href="#" aria-label="التالي">
                                    <span aria-hidden="true">&raquo;</span>
                                </a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        // Filter Functionality
        document.querySelectorAll('.filter-badge').forEach(badge => {
            badge.addEventListener('click', function() {
                document.querySelectorAll('.filter-badge').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                // Here would be actual filtering logic with AJAX
            });
        });

        // Search Functionality - Just for demonstration
        document.querySelector('.input-group .btn').addEventListener('click', function() {
            const searchValue = document.querySelector('.input-group input').value;
            if (searchValue.trim() !== '') {
                // This would be replaced with actual search logic
                alert('البحث عن: ' + searchValue);
            }
        });
    </script>
@endsection
