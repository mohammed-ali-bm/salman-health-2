@extends('layouts.app')

@section('title', 'التنبيهات')

@section('styles')
    <style>
        /* Announcement Page Styles */
        .announcement-filters {
            display: flex;
            margin-bottom: 30px;
            gap: 10px;
            flex-wrap: wrap;
        }

        .filter-btn {
            padding: 8px 20px;
            border-radius: 30px;
            background: white;
            color: var(--gray-dark);
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            border: 1px solid var(--gray-light);
        }

        .filter-btn:hover,
        .filter-btn.active {
            background: var(--primary);
            color: white;
            transform: translateY(-2px);
        }

        /* Announcement Item */
        .announcement-item {
            background: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            margin-bottom: 25px;
            box-shadow: var(--box-shadow);
            transition: var(--transition);
            border: 1px solid rgba(0, 0, 0, 0.03);
        }

        .announcement-item:hover {
            transform: translateY(-5px);
            box-shadow: var(--box-shadow-hover);
        }

        .announcement-header {
            padding: 15px 20px;
            background: var(--primary-light);
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .announcement-title {
            font-weight: 700;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
        }

        .announcement-title i {
            margin-left: 10px;
            font-size: 0.9rem;
        }

        .announcement-date {
            font-size: 0.85rem;
            opacity: 0.9;
        }

        .announcement-body {
            padding: 20px;
        }

        .announcement-content {
            color: var(--gray-dark);
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .announcement-meta {
            display: flex;
            justify-content: space-between;
            padding-top: 15px;
            border-top: 1px solid var(--gray-light);
            align-items: center;
        }

        .announcement-category {
            padding: 4px 12px;
            border-radius: 30px;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-block;
        }

        .category-academic {
            background: rgba(67, 97, 238, 0.1);
            color: var(--primary);
        }

        .category-event {
            background: rgba(230, 126, 34, 0.1);
            color: #e67e22;
        }

        .category-urgent {
            background: rgba(231, 76, 60, 0.1);
            color: #e74c3c;
        }

        .category-general {
            background: rgba(41, 128, 185, 0.1);
            color: #2980b9;
        }

        .announcement-actions {
            display: flex;
            gap: 15px;
        }

        .announcement-action {
            color: var(--gray);
            font-size: 0.9rem;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
        }

        .announcement-action i {
            margin-left: 5px;
        }

        .announcement-action:hover {
            color: var(--primary);
        }

        /* Pinned Announcement */
        .announcement-pinned {
            border-right: 4px solid var(--accent);
        }

        .announcement-pinned .announcement-header {
            background: var(--gradient-accent);
        }

        .pin-badge {
            position: absolute;
            top: 0;
            right: 20px;
            background: var(--accent);
            color: white;
            padding: 5px 10px;
            border-bottom-left-radius: 5px;
            border-bottom-right-radius: 5px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        /* Announcement Content */
        .announcement-collapse {
            margin-top: 20px;
            overflow: hidden;
            max-height: 0;
            transition: max-height 0.3s ease;
        }

        .announcement-collapse.show {
            max-height: 500px;
        }

        .show-more {
            color: var(--primary);
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
        }

        .show-more i {
            margin-right: 5px;
            transition: var(--transition);
        }

        .show-more:hover {
            color: var(--primary-dark);
        }

        .show-more.active i {
            transform: rotate(180deg);
        }

        /* Attachment */
        .announcement-attachment {
            background: rgba(67, 97, 238, 0.05);
            border-radius: 5px;
            padding: 10px 15px;
            display: flex;
            align-items: center;
            margin-top: 15px;
        }

        .attachment-icon {
            font-size: 1.2rem;
            color: var(--primary);
            margin-left: 10px;
        }

        .attachment-info {
            flex-grow: 1;
        }

        .attachment-name {
            font-weight: 600;
            color: var(--gray-dark);
            font-size: 0.9rem;
        }

        .attachment-size {
            font-size: 0.8rem;
            color: var(--gray);
        }

        .attachment-action {
            color: var(--primary);
            transition: var(--transition);
        }

        .attachment-action:hover {
            color: var(--primary-dark);
        }
    </style>
@endsection

@section('content')
    <!-- Page Header -->
    <header class="page-header">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <h1 class="page-title" data-aos="fade-right">التنبيهات</h1>
                    <p class="page-subtitle" data-aos="fade-right" data-aos-delay="100">تابع آخر التنبيهات والإشعارات المهمة
                    </p>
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
            <!-- Filters -->
            <div class="row mb-4">
                <div class="col-12" data-aos="fade-up">
                    <div class="filter-container">
                        <div class="d-flex justify-content-between align-items-center flex-wrap">
                            <h3 class="card-title mb-3 mb-md-0">التنبيهات الحديثة (15)</h3>
                            {{-- <div class="announcement-filters">
                                <div class="filter-btn active" data-filter="all">الكل</div>
                                <div class="filter-btn" data-filter="academic">أكاديمي</div>
                                <div class="filter-btn" data-filter="event">فعاليات</div>
                                <div class="filter-btn" data-filter="urgent">هام</div>
                                <div class="filter-btn" data-filter="general">عام</div>
                            </div> --}}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Announcements List -->
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <!-- Pinned Announcement -->
                    <div class="announcement-item announcement-pinned position-relative" data-aos="fade-up">
                        <div class="pin-badge">مثبت</div>
                        <div class="announcement-header">
                            <h3 class="announcement-title">
                                <i class="fas fa-bell"></i>
                                تغيير موعد الاختبار النهائي
                            </h3>
                            <span class="announcement-date">21 ديسمبر 2023</span>
                        </div>
                        <div class="announcement-body">
                            <div class="announcement-content">
                                نود إعلام جميع الطلاب أنه تم تعديل موعد الاختبار النهائي إلى يوم الأربعاء
                                الموافق 10 يناير 2024 الساعة 10:00 صباحاً بدلاً من الموعد السابق. يرجى من جميع الطلاب
                                الالتزام بالموعد الجديد والتواجد قبل الاختبار بنصف ساعة.
                            </div>

                            <div class="announcement-attachment">
                                <i class="far fa-file-pdf attachment-icon"></i>
                                <div class="attachment-info">
                                    <div class="attachment-name">جدول الاختبارات النهائي.pdf</div>
                                    <div class="attachment-size">320 KB</div>
                                </div>
                                <a href="#" class="attachment-action"><i class="fas fa-download"></i></a>
                            </div>

                            <div class="announcement-meta">
                                <span class="announcement-category category-urgent">هام</span>
                                <div class="announcement-actions">
                                    <span class="announcement-action">
                                        <i class="far fa-eye"></i> 253 مشاهدة
                                    </span>
                                    <span class="announcement-action toggle-bookmark">
                                        <i class="far fa-bookmark"></i> حفظ
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Regular Announcement 1 -->
                    <div class="announcement-item" data-aos="fade-up">
                        <div class="announcement-header">
                            <h3 class="announcement-title">
                                <i class="fas fa-calendar-alt"></i>
                                ورشة عمل: أالبحث الطبي البديل
                            </h3>
                            <span class="announcement-date">18 ديسمبر 2023</span>
                        </div>
                        <div class="announcement-body">
                            <div class="announcement-content">
                                يسرنا دعوتكم لحضور ورشة عمل بعنوان "أالبحث الطبي البديل" والتي ستقام يوم الخميس القادم في
                                تمام الساعة 2:00 ظهراً بقاعة المؤتمرات الرئيسية.

                                <div class="show-more">
                                    عرض المزيد <i class="fas fa-chevron-down"></i>
                                </div>

                                <div class="announcement-collapse">
                                    <p>ستتناول الورشة الموضوعات التالية:</p>
                                    <ul class="ps-4">
                                        <li>مقدمة في منهجية البحث العلمي</li>
                                        <li>اختيار موضوع البحث وتحديد المشكلة</li>
                                        <li>جمع المراجع والمصادر العلمية</li>
                                        <li>تصميم وتنفيذ البحث</li>
                                        <li>تحليل البيانات وعرض النتائج</li>
                                        <li>كتابة تقرير البحث العلمي</li>
                                    </ul>
                                    <p>الورشة مجانية لجميع الطلاب وستمنح شهادات حضور للمشاركين.</p>
                                </div>
                            </div>

                            <div class="announcement-meta">
                                <span class="announcement-category category-event">فعاليات</span>
                                <div class="announcement-actions">
                                    <span class="announcement-action">
                                        <i class="far fa-eye"></i> 187 مشاهدة
                                    </span>
                                    <span class="announcement-action toggle-bookmark">
                                        <i class="far fa-bookmark"></i> حفظ
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Regular Announcement 2 -->
                    <div class="announcement-item" data-aos="fade-up">
                        <div class="announcement-header">
                            <h3 class="announcement-title">
                                <i class="fas fa-graduation-cap"></i>
                                فتح التسجيل للفصل الدراسي القادم
                            </h3>
                            <span class="announcement-date">15 ديسمبر 2023</span>
                        </div>
                        <div class="announcement-body">
                            <div class="announcement-content">
                                نود إعلام جميع الطلاب أنه سيتم فتح باب التسجيل للفصل الدراسي الثاني للعام الأكاديمي
                                2023/2024 اعتباراً من يوم الأحد الموافق 24 ديسمبر 2023 وحتى يوم الخميس الموافق 4 يناير 2024.
                                يرجى مراجعة المرشد الأكاديمي قبل التسجيل.
                            </div>

                            <div class="announcement-attachment">
                                <i class="far fa-file-excel attachment-icon" style="color: #27ae60;"></i>
                                <div class="attachment-info">
                                    <div class="attachment-name">قائمة المقررات المتاحة.xlsx</div>
                                    <div class="attachment-size">145 KB</div>
                                </div>
                                <a href="#" class="attachment-action"><i class="fas fa-download"></i></a>
                            </div>

                            <div class="announcement-meta">
                                <span class="announcement-category category-academic">أكاديمي</span>
                                <div class="announcement-actions">
                                    <span class="announcement-action">
                                        <i class="far fa-eye"></i> 312 مشاهدة
                                    </span>
                                    <span class="announcement-action toggle-bookmark">
                                        <i class="far fa-bookmark"></i> حفظ
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Regular Announcement 3 -->
                    <div class="announcement-item" data-aos="fade-up">
                        <div class="announcement-header">
                            <h3 class="announcement-title">
                                <i class="fas fa-info-circle"></i>
                                تحديث نظام التعلم الإلكتروني
                            </h3>
                            <span class="announcement-date">12 ديسمبر 2023</span>
                        </div>
                        <div class="announcement-body">
                            <div class="announcement-content">
                                سيتم إجراء تحديث على نظام التعلم الإلكتروني يوم السبت القادم من الساعة 2:00 صباحاً وحتى 6:00
                                صباحاً. خلال هذه الفترة، قد لا يكون النظام متاحاً. نعتذر عن أي إزعاج قد يسببه ذلك.
                            </div>

                            <div class="announcement-meta">
                                <span class="announcement-category category-general">عام</span>
                                <div class="announcement-actions">
                                    <span class="announcement-action">
                                        <i class="far fa-eye"></i> 156 مشاهدة
                                    </span>
                                    <span class="announcement-action toggle-bookmark">
                                        <i class="far fa-bookmark"></i> حفظ
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Regular Announcement 4 -->
                    <div class="announcement-item" data-aos="fade-up">
                        <div class="announcement-header">
                            <h3 class="announcement-title">
                                <i class="fas fa-medal"></i>
                                مسابقة الابتكار الطلابي
                            </h3>
                            <span class="announcement-date">10 ديسمبر 2023</span>
                        </div>
                        <div class="announcement-body">
                            <div class="announcement-content">
                                يسرنا الإعلان عن انطلاق مسابقة الابتكار الطلابي للعام الدراسي الحالي. المسابقة مفتوحة لجميع
                                الطلاب من مختلف التخصصات. آخر موعد لتقديم المشاريع هو 15 يناير 2024.

                                <div class="show-more">
                                    عرض المزيد <i class="fas fa-chevron-down"></i>
                                </div>

                                <div class="announcement-collapse">
                                    <p>شروط المسابقة:</p>
                                    <ul class="ps-4">
                                        <li>أن يكون المشروع أصيلاً ومن إبداع الطالب أو فريق الطلاب</li>
                                        <li>أن يقدم المشروع حلاً لمشكلة واقعية</li>
                                        <li>يمكن العمل بشكل فردي أو ضمن فريق لا يزيد عن 3 طلاب</li>
                                        <li>تقديم تقرير مفصل عن المشروع لا يزيد عن 20 صفحة</li>
                                    </ul>
                                    <p>جوائز المسابقة:</p>
                                    <ul class="ps-4">
                                        <li>المركز الأول: 5000 ريال ودرع تكريمي</li>
                                        <li>المركز الثاني: 3000 ريال وشهادة تقدير</li>
                                        <li>المركز الثالث: 2000 ريال وشهادة تقدير</li>
                                    </ul>
                                    <p>للمزيد من المعلومات، يرجى التواصل مع إدارة الأنشطة الطلابية.</p>
                                </div>
                            </div>

                            <div class="announcement-attachment">
                                <i class="far fa-file-pdf attachment-icon"></i>
                                <div class="attachment-info">
                                    <div class="attachment-name">تفاصيل وشروط المسابقة.pdf</div>
                                    <div class="attachment-size">450 KB</div>
                                </div>
                                <a href="#" class="attachment-action"><i class="fas fa-download"></i></a>
                            </div>

                            <div class="announcement-meta">
                                <span class="announcement-category category-event">فعاليات</span>
                                <div class="announcement-actions">
                                    <span class="announcement-action">
                                        <i class="far fa-eye"></i> 203 مشاهدة
                                    </span>
                                    <span class="announcement-action toggle-bookmark">
                                        <i class="far fa-bookmark"></i> حفظ
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Load More Button -->
                    <div class="text-center mt-4 mb-5" data-aos="fade-up">
                        <button class="btn btn-outline-primary px-5">تحميل المزيد</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        // Toggle Announcement Details
        document.querySelectorAll('.show-more').forEach(button => {
            button.addEventListener('click', function() {
                this.classList.toggle('active');
                const content = this.nextElementSibling;
                content.classList.toggle('show');
            });
        });

        // Toggle Bookmark
        document.querySelectorAll('.toggle-bookmark').forEach(button => {
            button.addEventListener('click', function() {
                const icon = this.querySelector('i');
                if (icon.classList.contains('far')) {
                    icon.classList.remove('far');
                    icon.classList.add('fas');
                    this.innerHTML = '<i class="fas fa-bookmark"></i> محفوظ';
                } else {
                    icon.classList.remove('fas');
                    icon.classList.add('far');
                    this.innerHTML = '<i class="far fa-bookmark"></i> حفظ';
                }
            });
        });

        // Filter Functionality
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                // Here would be the actual filtering logic
            });
        });
    </script>
@endsection
