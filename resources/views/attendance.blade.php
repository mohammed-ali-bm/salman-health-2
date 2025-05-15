@extends('layouts.app')

@section('title', 'الحضور')

@section('styles')
    <style>
        /* Chart Styles */
        .chart-container {
            border-radius: var(--border-radius);
            background: white;
            box-shadow: var(--box-shadow);
            padding: 25px;
            margin-bottom: 30px;
            border: 1px solid rgba(0, 0, 0, 0.03);
        }

        .chart-title {
            font-weight: 700;
            margin-bottom: 20px;
            color: var(--primary-dark);
            font-size: 1.2rem;
        }

        /* Stats Card */
        .stat-card {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            padding: 20px;
            text-align: center;
            position: relative;
            overflow: hidden;
            transition: var(--transition);
            height: 100%;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--box-shadow-hover);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: var(--gradient-primary);
        }

        .stat-card.absent::before {
            background: linear-gradient(to right, #ff5e5e, #ff8f8f);
        }

        .stat-card.late::before {
            background: linear-gradient(to right, #ffbb33, #ffd966);
        }

        .stat-card.present::before {
            background: linear-gradient(to right, #06d6a0, #72efdd);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            margin: 0 auto 15px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: white;
            background: var(--primary);
        }

        .stat-card.absent .stat-icon {
            background: #ff5e5e;
        }

        .stat-card.late .stat-icon {
            background: #ffbb33;
        }

        .stat-card.present .stat-icon {
            background: #06d6a0;
        }

        .stat-value {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 5px;
            color: var(--primary-dark);
        }

        .stat-card.absent .stat-value {
            color: #e74c3c;
        }

        .stat-card.late .stat-value {
            color: #e67e22;
        }

        .stat-card.present .stat-value {
            color: #06d6a0;
        }

        .stat-label {
            color: var(--gray);
            font-weight: 600;
        }

        /* Attendance Table */
        .attendance-table {
            background: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--box-shadow);
        }

        .attendance-table th {
            background: var(--primary-light);
            color: white;
            padding: 15px;
            font-weight: 600;
        }

        .attendance-table td {
            padding: 15px;
            border-bottom: 1px solid var(--gray-light);
        }

        .attendance-table tr:last-child td {
            border-bottom: none;
        }

        .attendance-table tr:hover {
            background: rgba(0, 0, 0, 0.02);
        }

        .attendance-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.85rem;
            display: inline-block;
        }

        .badge-present {
            background: rgba(6, 214, 160, 0.15);
            color: #06d6a0;
        }

        .badge-absent {
            background: rgba(231, 76, 60, 0.15);
            color: #e74c3c;
        }

        .badge-late {
            background: rgba(230, 126, 34, 0.15);
            color: #e67e22;
        }

        /* Calendar */
        .attendance-calendar {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 10px;
            margin-bottom: 30px;
        }

        .calendar-header {
            font-weight: 600;
            text-align: center;
            padding: 10px;
            background: var(--gray-light);
            border-radius: var(--border-radius);
        }

        .calendar-day {
            aspect-ratio: 1/1;
            border-radius: var(--border-radius);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: var(--gray-dark);
            position: relative;
            transition: var(--transition);
            cursor: pointer;
        }

        .calendar-day:hover {
            transform: translateY(-3px);
        }

        .calendar-day .day-number {
            font-size: 1.2rem;
            margin-bottom: 5px;
        }

        .calendar-day.present {
            background: rgba(6, 214, 160, 0.15);
            color: #06d6a0;
        }

        .calendar-day.absent {
            background: rgba(231, 76, 60, 0.15);
            color: #e74c3c;
        }

        .calendar-day.late {
            background: rgba(230, 126, 34, 0.15);
            color: #e67e22;
        }

        .calendar-day.inactive {
            opacity: 0.3;
            pointer-events: none;
        }

        .calendar-tooltip {
            position: absolute;
            bottom: 100%;
            left: 50%;
            transform: translateX(-50%);
            background: var(--dark);
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 0.8rem;
            opacity: 0;
            visibility: hidden;
            transition: var(--transition);
            width: max-content;
        }

        .calendar-day:hover .calendar-tooltip {
            opacity: 1;
            visibility: visible;
            bottom: calc(100% + 10px);
        }
    </style>
@endsection

@section('content')
    <!-- Page Header -->
    <header class="page-header">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <h1 class="page-title" data-aos="fade-right">سجل الحضور والغياب</h1>
                    <p class="page-subtitle" data-aos="fade-right" data-aos-delay="100">متابعة شاملة لسجل الحضور والغياب الخاص
                        بك</p>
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
            <!-- Statistics Cards -->
            <div class="row mb-5">
                <div class="col-12">
                    <h2 class="text-center mb-4" data-aos="fade-up">ملخص الحضور و الغياب </h2>
                </div>
                <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="stat-card present">
                        <div class="stat-icon">
                            <i class="fas fa-user-check"></i>
                        </div>
                        <h3 class="stat-value">85%</h3>
                        <p class="stat-label">نسبة الحضور</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="stat-card absent">
                        <div class="stat-icon">
                            <i class="fas fa-user-times"></i>
                        </div>
                        <h3 class="stat-value">10%</h3>
                        <p class="stat-label">نسبة الغياب</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="stat-card late">
                        <div class="stat-icon">
                            <i class="fas fa-user-clock"></i>
                        </div>
                        <h3 class="stat-value">5%</h3>
                        <p class="stat-label">نسبة التأخير</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="400">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <h3 class="stat-value">48</h3>
                        <p class="stat-label">إجمالي الأيام</p>
                    </div>
                </div>
            </div>

            {{-- <!-- Attendance Chart -->
            <div class="row mb-5">
                <div class="col-lg-8 mb-4" data-aos="fade-up">
                    <div class="chart-container">
                        <h4 class="chart-title">تطور الحضور خلال الفصل الدراسي</h4>
                        <canvas id="attendanceChart" height="300"></canvas>
                    </div>
                </div>
                <div class="col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="chart-container">
                        <h4 class="chart-title">توزيع الحضور</h4>
                        <canvas id="attendancePieChart" height="300"></canvas>
                    </div>
                </div>
            </div>

            <!-- Calendar View -->
            <div class="row mb-5">
                <div class="col-12" data-aos="fade-up">
                    <div class="dashboard-card">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h3 class="card-title">تقويم الحضور - شهر جمادى الأول 1445هـ</h3>
                            <div class="calendar-controls">
                                <button class="btn btn-sm btn-outline-primary ms-2"><i
                                        class="fas fa-chevron-right"></i></button>
                                <button class="btn btn-sm btn-outline-primary"><i class="fas fa-chevron-left"></i></button>
                            </div>
                        </div>

                        <div class="attendance-calendar">
                            <!-- Calendar Headers -->
                            <div class="calendar-header">الأحد</div>
                            <div class="calendar-header">الإثنين</div>
                            <div class="calendar-header">الثلاثاء</div>
                            <div class="calendar-header">الأربعاء</div>
                            <div class="calendar-header">الخميس</div>
                            <div class="calendar-header">الجمعة</div>
                            <div class="calendar-header">السبت</div>

                            <!-- Inactive Days -->
                            <div class="calendar-day inactive">
                                <span class="day-number">26</span>
                            </div>
                            <div class="calendar-day inactive">
                                <span class="day-number">27</span>
                            </div>
                            <div class="calendar-day inactive">
                                <span class="day-number">28</span>
                            </div>
                            <div class="calendar-day inactive">
                                <span class="day-number">29</span>
                            </div>
                            <div class="calendar-day inactive">
                                <span class="day-number">30</span>
                            </div>

                            <!-- Active Days -->
                            <div class="calendar-day present">
                                <span class="day-number">1</span>
                                <span class="calendar-tooltip">حاضر - 08:30 صباحاً</span>
                            </div>
                            <div class="calendar-day present">
                                <span class="day-number">2</span>
                                <span class="calendar-tooltip">حاضر - 08:25 صباحاً</span>
                            </div>
                            <div class="calendar-day present">
                                <span class="day-number">3</span>
                                <span class="calendar-tooltip">حاضر - 08:29 صباحاً</span>
                            </div>
                            <div class="calendar-day late">
                                <span class="day-number">4</span>
                                <span class="calendar-tooltip">متأخر - 08:45 صباحاً</span>
                            </div>
                            <div class="calendar-day present">
                                <span class="day-number">5</span>
                                <span class="calendar-tooltip">حاضر - 08:22 صباحاً</span>
                            </div>
                            <div class="calendar-day present">
                                <span class="day-number">6</span>
                                <span class="calendar-tooltip">حاضر - 08:15 صباحاً</span>
                            </div>
                            <div class="calendar-day present">
                                <span class="day-number">7</span>
                                <span class="calendar-tooltip">حاضر - 08:10 صباحاً</span>
                            </div>
                            <div class="calendar-day absent">
                                <span class="day-number">8</span>
                                <span class="calendar-tooltip">غائب</span>
                            </div>
                            <div class="calendar-day present">
                                <span class="day-number">9</span>
                                <span class="calendar-tooltip">حاضر - 08:26 صباحاً</span>
                            </div>
                            <div class="calendar-day present">
                                <span class="day-number">10</span>
                                <span class="calendar-tooltip">حاضر - 08:30 صباحاً</span>
                            </div>
                            <div class="calendar-day late">
                                <span class="day-number">11</span>
                                <span class="calendar-tooltip">متأخر - 08:50 صباحاً</span>
                            </div>
                            <div class="calendar-day present">
                                <span class="day-number">12</span>
                                <span class="calendar-tooltip">حاضر - 08:20 صباحاً</span>
                            </div>
                            <div class="calendar-day present">
                                <span class="day-number">13</span>
                                <span class="calendar-tooltip">حاضر - 08:25 صباحاً</span>
                            </div>
                            <div class="calendar-day present">
                                <span class="day-number">14</span>
                                <span class="calendar-tooltip">حاضر - 08:27 صباحاً</span>
                            </div>
                            <div class="calendar-day absent">
                                <span class="day-number">15</span>
                                <span class="calendar-tooltip">غائب</span>
                            </div>
                            <div class="calendar-day present">
                                <span class="day-number">16</span>
                                <span class="calendar-tooltip">حاضر - 08:23 صباحاً</span>
                            </div>
                            <div class="calendar-day present">
                                <span class="day-number">17</span>
                                <span class="calendar-tooltip">حاضر - 08:28 صباحاً</span>
                            </div>
                            <div class="calendar-day present">
                                <span class="day-number">18</span>
                                <span class="calendar-tooltip">حاضر - 08:15 صباحاً</span>
                            </div>
                            <div class="calendar-day present">
                                <span class="day-number">19</span>
                                <span class="calendar-tooltip">حاضر - 08:20 صباحاً</span>
                            </div>
                            <div class="calendar-day present">
                                <span class="day-number">20</span>
                                <span class="calendar-tooltip">حاضر - 08:18 صباحاً</span>
                            </div>
                            <div class="calendar-day">
                                <span class="day-number">21</span>
                            </div>
                            <div class="calendar-day">
                                <span class="day-number">22</span>
                            </div>
                            <div class="calendar-day">
                                <span class="day-number">23</span>
                            </div>
                            <div class="calendar-day">
                                <span class="day-number">24</span>
                            </div>
                            <div class="calendar-day">
                                <span class="day-number">25</span>
                            </div>
                            <div class="calendar-day">
                                <span class="day-number">26</span>
                            </div>
                            <div class="calendar-day">
                                <span class="day-number">27</span>
                            </div>
                            <div class="calendar-day">
                                <span class="day-number">28</span>
                            </div>
                            <div class="calendar-day">
                                <span class="day-number">29</span>
                            </div>
                            <div class="calendar-day">
                                <span class="day-number">30</span>
                            </div>
                        </div>

                        <div class="d-flex justify-content-center gap-4 mt-3">
                            <div class="d-flex align-items-center">
                                <span class="badge-present attendance-badge me-2"></span>
                                <small>حاضر</small>
                            </div>
                            <div class="d-flex align-items-center">
                                <span class="badge-absent attendance-badge me-2"></span>
                                <small>غائب</small>
                            </div>
                            <div class="d-flex align-items-center">
                                <span class="badge-late attendance-badge me-2"></span>
                                <small>متأخر</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div> --}}

            <!-- Recent Attendance Records -->
            <div class="row">
                <div class="col-12" data-aos="fade-up">
                    <div class="dashboard-card">
                        <h3 class="card-title mb-4">سجل الحضور </h3>
                        <div class="table-responsive">
                            <table class="table attendance-table">
                                <thead>
                                    <tr>
                                        <th>التاريخ</th>
                                        <th>اليوم</th>
                                        <th>وقت الحضور</th>

                                        <th>الحالة</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>20-2025-05</td>
                                        <td>الأربعاء</td>
                                        <td>08:18 صباحاً</td>

                                        <td><span class="attendance-badge badge-present">حاضر</span></td>
                                    </tr>
                                    <tr>
                                        <td>19-2025-05</td>
                                        <td>الثلاثاء</td>
                                        <td>08:20 صباحاً</td>

                                        <td><span class="attendance-badge badge-present">حاضر</span></td>
                                    </tr>
                                    <tr>
                                        <td>18-2025-05</td>
                                        <td>الإثنين</td>
                                        <td>08:15 صباحاً</td>

                                        <td><span class="attendance-badge badge-present">حاضر</span></td>
                                    </tr>
                                    <tr>
                                        <td>17-2025-05</td>
                                        <td>الأحد</td>
                                        <td>08:28 صباحاً</td>

                                        <td><span class="attendance-badge badge-present">حاضر</span></td>
                                    </tr>
                                    <tr>
                                        <td>16-2025-05</td>
                                        <td>السبت</td>
                                        <td>08:23 صباحاً</td>

                                        <td><span class="attendance-badge badge-present">حاضر</span></td>
                                    </tr>
                                    <tr>
                                        <td>15-2025-05</td>
                                        <td>الجمعة</td>
                                        <td>--:--</td>

                                        <td><span class="attendance-badge badge-absent">غائب</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="text-center mt-4">
                            <a href="#" class="btn btn-primary">عرض السجل الكامل</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Line Chart for Attendance Trends
        const attendanceCtx = document.getElementById('attendanceChart').getContext('2d');
        const attendanceChart = new Chart(attendanceCtx, {
            type: 'line',
            data: {
                labels: ['سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر', 'يناير', 'فبراير'],
                datasets: [{
                        label: 'الحضور',
                        data: [90, 88, 85, 87, 84, 85],
                        borderColor: '#06d6a0',
                        backgroundColor: 'rgba(6, 214, 160, 0.1)',
                        borderWidth: 2,
                        tension: 0.3,
                        fill: true
                    },
                    {
                        label: 'الغياب',
                        data: [5, 7, 10, 8, 9, 10],
                        borderColor: '#e74c3c',
                        backgroundColor: 'rgba(231, 76, 60, 0.1)',
                        borderWidth: 2,
                        tension: 0.3,
                        fill: true
                    },
                    {
                        label: 'التأخير',
                        data: [5, 5, 5, 5, 7, 5],
                        borderColor: '#e67e22',
                        backgroundColor: 'rgba(230, 126, 34, 0.1)',
                        borderWidth: 2,
                        tension: 0.3,
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            font: {
                                family: 'Tajawal'
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        ticks: {
                            callback: function(value) {
                                return value + '%';
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });

        // Pie Chart for Attendance Distribution
        const pieCtx = document.getElementById('attendancePieChart').getContext('2d');
        const attendancePieChart = new Chart(pieCtx, {
            type: 'doughnut',
            data: {
                labels: ['حضور', 'غياب', 'تأخير'],
                datasets: [{
                    data: [85, 10, 5],
                    backgroundColor: [
                        '#06d6a0',
                        '#e74c3c',
                        '#e67e22'
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            font: {
                                family: 'Tajawal'
                            }
                        }
                    }
                },
                cutout: '70%'
            }
        });
    </script>
@endsection
