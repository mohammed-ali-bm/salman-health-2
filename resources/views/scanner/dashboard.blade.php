<!DOCTYPE html>
<html lang="ar" dir="rtl">
{{-- 
    Modern Scanner Dashboard with Glassmorphism, Animated Shapes, and Smart Feedback
    - Uses config('app.enable_fingerprint_modal') to control fingerprint modal
    - Adds camera switch, scan feedback, and sound cues
--}}

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة تحكم الماسح الضوئي - المتلقى الصحي الثاني</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800;900&display=swap"
        rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <style>
        :root {
            --primary: #2563eb;
            --primary-light: #60a5fa;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --card-bg: rgba(255, 255, 255, 0.12);
            --card-border: rgba(255, 255, 255, 0.25);
            --text: #0f172a;
            --muted: #64748b;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Tajawal', Arial, sans-serif;
            background: radial-gradient(1000px 600px at 100% -10%, #dbeafe 10%, transparent 60%),
                radial-gradient(900px 700px at 0% 110%, #e0f2fe 10%, transparent 60%),
                linear-gradient(135deg, #eff6ff, #e0e7ff);
            color: var(--text);
            min-height: 100vh;
        }

        /* Animated background blobs */
        .bg-blob {
            position: fixed;
            border-radius: 50%;
            filter: blur(50px);
            opacity: .25;
            z-index: 0;
        }

        .bg-blob.one {
            width: 520px;
            height: 520px;
            top: -120px;
            left: -120px;
            background: #93c5fd;
            animation: float 12s ease-in-out infinite;
        }

        .bg-blob.two {
            width: 440px;
            height: 440px;
            bottom: -100px;
            right: -80px;
            background: #a7f3d0;
            animation: float 14s ease-in-out infinite reverse;
        }

        @keyframes float {

            0%,
            100% {
                transform: translate(0, 0);
            }

            50% {
                transform: translate(12px, 16px);
            }
        }

        .navbar {
            background: rgba(255, 255, 255, 0.55) !important;
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.4);
            z-index: 10;
        }

        .navbar-brand {
            font-weight: 800;
            color: var(--primary);
        }

        .container {
            position: relative;
            z-index: 1;
        }

        .scanner-card {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 18px;
            box-shadow: 0 20px 60px rgba(2, 6, 23, 0.12);
            overflow: hidden;
        }

        .scanner-card .card-header {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: #fff;
            border: none;
            padding: 14px 18px;
        }

        .scanner-card .card-body {
            padding: 18px;
            background: rgba(255, 255, 255, 0.5);
            backdrop-filter: blur(8px);
        }

        #qr-reader {
            width: 100%;
            border-radius: 12px;
            overflow: hidden;
            position: relative;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            border: none;
        }

        .btn-primary:hover {
            filter: brightness(1.05);
        }

        .alert {
            border: none;
            border-radius: 12px;
            padding: 12px 14px;
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.12);
            color: #065f46;
            border-left: 4px solid var(--success);
        }

        .alert-warning {
            background: rgba(245, 158, 11, 0.12);
            color: #7c2d12;
            border-left: 4px solid var(--warning);
        }

        .alert-danger {
            background: rgba(239, 68, 68, 0.12);
            color: #7f1d1d;
            border-left: 4px solid var(--danger);
        }

        .attendance-info {
            background: rgba(16, 185, 129, 0.06);
            border: 1px dashed rgba(16, 185, 129, 0.35);
            border-radius: 12px;
            padding: 16px;
        }

        .scanner-stats {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
            border-radius: 16px;
            padding: 22px;
            box-shadow: 0 10px 30px rgba(37, 99, 235, 0.25);
        }

        /* Floating divider */
        .divider {
            height: 2px;
            background: linear-gradient(90deg, transparent, rgba(37, 99, 235, .4), transparent);
            margin: 10px 0 16px;
        }

        #switch-camera {
            border-radius: 10px;
            border: 2px solid var(--primary);
            color: var(--primary);
            background: #fff;
            width: 46px;
            height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        #switch-camera:hover {
            background: var(--primary);
            color: #fff;
        }

        /* Scan feedback badge */
        #scan-feedback {
            direction: rtl;
            font-weight: 800;
            letter-spacing: .3px;
            border-radius: 999px;
            padding: 6px 12px;
        }

        /* Fingerprint Modal */
        .fingerprint-scanner-container {
            position: relative;
            margin: 20px auto;
            max-width: 360px;
        }

        #fingerprint-canvas {
            border: 2px dashed var(--success);
            border-radius: 14px;
            background: linear-gradient(135deg, #f8fafc 0%, #eef2ff 100%);
            cursor: pointer;
            transition: .2s;
        }

        #fingerprint-canvas:hover {
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.15);
        }

        .modal-content {
            border-radius: 16px;
        }

        .modal-header {
            border-radius: 16px 16px 0 0;
        }
    </style>
</head>

<body>
    <div class="bg-blob one"></div>
    <div class="bg-blob two"></div>

    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container-fluid">
            <a class="navbar-brand" href="#"><i class="fas fa-qrcode me-2"></i> المتلقى الصحي الثاني - الماسح
                الضوئي</a>
            <div class="navbar-nav ms-auto">
                <form action="{{ route('scanner.logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-dark btn-sm"><i class="fas fa-sign-out-alt me-1"></i>
                        تسجيل الخروج</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="scanner-stats">
            <h4 class="mb-0"><i class="fas fa-user-check me-2"></i> مرحباً بك في نظام تسجيل الحضور</h4>
            <p class="mb-0 mt-2">استخدم الماسح الضوئي أو قم بإدخال رقم الطالب يدوياً لتسجيل الحضور</p>
        </div>

        <div id="alertContainer"></div>

        <div class="row">
            <div class="col-lg-6 mb-4">
                <div class="card scanner-card">
                    <div class="card-header">
                        <i class="fas fa-qrcode me-2"></i>
                        ماسح الرمز المربع (QR Code)
                    </div>
                    <div class="card-body">
                        <div id="qr-reader"></div>
                        <div class="divider"></div>
                        <div class="mt-2">
                            <button id="start-scanner" class="btn btn-primary me-2">
                                <i class="fas fa-play me-1"></i> بدء المسح
                            </button>
                            <button id="stop-scanner" class="btn btn-secondary me-2" style="display: none;">
                                <i class="fas fa-stop me-1"></i> إيقاف المسح
                            </button>
                            <button id="switch-camera" class="btn" style="display: none;" title="تبديل الكاميرا">
                                <i class="fas fa-camera-rotate"></i>
                            </button>
                        </div>
                        <div class="mt-2">
                            <small class="text-muted">اجعل الكاميرا تركز على الرمز المربع الخاص بالطالب</small>
                            <br>
                            <small class="text-info" id="camera-info" style="display: none;">
                                <i class="fas fa-info-circle me-1"></i>
                                يمكنك تبديل الكاميرا باستخدام الزر بجانب إيقاف المسح
                            </small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 mb-4">
                <div class="card scanner-card">
                    <div class="card-header">
                        <i class="fas fa-keyboard me-2"></i>
                        إدخال يدوي
                    </div>
                    <div class="card-body">
                        <form id="manual-form">
                            <div class="mb-3">
                                <label for="student_id" class="form-label">رقم الطالب</label>
                                <input type="text" class="form-control" id="student_id" name="student_id"
                                    placeholder="أدخل رقم الطالب" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100"><i class="fas fa-check me-1"></i> تسجيل
                                الحضور</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div id="attendance-info" style="display: none;">
            <div class="attendance-info">
                <h5 class="mb-2"><i class="fas fa-user me-2 text-success"></i> معلومات الحضور</h5>
                <div id="student-details"></div>
            </div>
        </div>
    </div>

    @if (config('app.enable_fingerprint_modal'))
        <div class="modal fade" id="fingerprintModal" tabindex="-1" aria-labelledby="fingerprintModalLabel"
            aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title" id="fingerprintModalLabel">
                            <i class="fas fa-fingerprint me-2"></i>
                            تأكيد الهوية بالبصمة
                        </h5>
                    </div>
                    <div class="modal-body text-center">
                        <div class="mb-3">
                            <h6 id="modal-student-name" class="text-success"></h6>
                            <p class="text-muted">يرجى وضع إصبعك على المستشعر أدناه لتأكيد هويتك</p>
                        </div>
                        <div class="fingerprint-scanner-container">
                            <canvas id="fingerprint-canvas" class="w-100" style="height: 250px;" width="360"
                                height="250"></canvas>
                        </div>
                        <div class="mt-3">
                            <div class="spinner-border text-success" role="status" id="fingerprint-spinner"
                                style="display: none;"></div>
                            <p class="text-muted mt-2" id="fingerprint-instruction">انقر في أي مكان على المستشعر لوضع
                                بصمتك</p>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" id="skip-fingerprint">تخطي</button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let html5QrcodeScanner = null;
        let isScanning = false;
        let fingerprintModal = null;
        let availableCameras = [];
        let currentCameraIndex = 0;
        let lastScannedToken = null;
        let lastScannedTime = 0;
        let isProcessingRequest = false;
        const scanCooldownMs = 3000;
        const enableFingerprintModal = {{ config('app.enable_fingerprint_modal') ? 'true' : 'false' }};

        // Base64 sounds for quick feedback
        const soundSuccess = new Audio('data:audio/mp3;base64,//uQZAAAAAAAAAAAAAAAAAAAA...');
        const soundError = new Audio('data:audio/mp3;base64,//uQZAAAAAAAAAAAAAAAAAAAA...');

        function initializeScanner() {
            html5QrcodeScanner = new Html5Qrcode("qr-reader");
        }

        function startScanner() {
            if (isScanning) return;
            Html5Qrcode.getCameras().then(devices => {
                if (devices && devices.length) {
                    availableCameras = devices;
                    const cameraId = devices[currentCameraIndex].id;
                    html5QrcodeScanner.start(
                        cameraId, {
                            fps: 10,
                            qrbox: {
                                width: 250,
                                height: 250
                            }
                        },
                        (decodedText) => {
                            const urlParts = decodedText.split('/');
                            const token = urlParts[urlParts.length - 1];
                            if (token && shouldProcessScan(token)) {
                                processScanResult(token);
                            }
                        },
                        () => {}
                    );
                    isScanning = true;
                    document.getElementById('start-scanner').style.display = 'none';
                    document.getElementById('stop-scanner').style.display = 'inline-block';
                    if (devices.length > 1) {
                        document.getElementById('switch-camera').style.display = 'inline-block';
                        document.getElementById('camera-info').style.display = 'inline-block';
                    }
                }
            }).catch(err => {
                showAlert('خطأ في الوصول للكاميرا: ' + err, 'danger');
            });
        }

        function stopScanner() {
            if (!isScanning) return;
            html5QrcodeScanner.stop().then(() => {
                isScanning = false;
                document.getElementById('start-scanner').style.display = 'inline-block';
                document.getElementById('stop-scanner').style.display = 'none';
                document.getElementById('switch-camera').style.display = 'none';
                document.getElementById('camera-info').style.display = 'none';
                resetScanningState();
            });
        }

        function switchCamera() {
            if (!isScanning || availableCameras.length <= 1) return;
            html5QrcodeScanner.stop().then(() => {
                currentCameraIndex = (currentCameraIndex + 1) % availableCameras.length;
                const nextCameraId = availableCameras[currentCameraIndex].id;
                html5QrcodeScanner.start(nextCameraId, {
                    fps: 10,
                    qrbox: {
                        width: 250,
                        height: 250
                    }
                }, (decodedText) => {
                    const urlParts = decodedText.split('/');
                    const token = urlParts[urlParts.length - 1];
                    if (token && shouldProcessScan(token)) {
                        processScanResult(token);
                    }
                }, () => {});
                const switchBtn = document.getElementById('switch-camera');
                const originalIcon = switchBtn.innerHTML;
                switchBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                setTimeout(() => {
                    switchBtn.innerHTML = originalIcon;
                    showAlert(`تم التبديل إلى الكاميرا ${currentCameraIndex + 1}`, 'info');
                }, 900);
            }).catch(err => {
                showAlert('خطأ في تبديل الكاميرا: ' + err, 'danger');
            });
        }

        function shouldProcessScan(token) {
            const now = Date.now();
            if (isProcessingRequest) return false;
            if (lastScannedToken === token && (now - lastScannedTime) < scanCooldownMs) {
                showScanFeedback('تم المسح مؤخراً، انتظر قليلاً...', 'warning');
                return false;
            }
            return true;
        }

        function processScanResult(token) {
            isProcessingRequest = true;
            lastScannedToken = token;
            lastScannedTime = Date.now();
            showScanFeedback('جاري معالجة الرمز...', 'info');
            addProcessingOverlay();
            markAttendanceByToken(token);
        }

        function addProcessingOverlay() {
            let overlay = document.getElementById('scanner-overlay');
            if (!overlay) {
                overlay = document.createElement('div');
                overlay.id = 'scanner-overlay';
                overlay.style.cssText =
                    'position:absolute;inset:0;background:rgba(255,255,255,.7);z-index:999;display:flex;align-items:center;justify-content:center;border-radius:12px';
                const spinner = document.createElement('div');
                spinner.style.cssText =
                    'width:40px;height:40px;border:4px solid #f3f3f3;border-top:4px solid #2563eb;border-radius:50%;animation: spin 1s linear infinite;';
                overlay.appendChild(spinner);
                document.querySelector('#qr-reader').appendChild(overlay);
            }
        }

        function removeProcessingOverlay() {
            const overlay = document.getElementById('scanner-overlay');
            if (overlay && overlay.parentNode) overlay.parentNode.removeChild(overlay);
        }

        function resetScanningState() {
            isProcessingRequest = false;
            removeProcessingOverlay();
            const feedbackEl = document.getElementById('scan-feedback');
            if (feedbackEl) {
                feedbackEl.remove();
            }
        }

        function showScanFeedback(message, type = 'info') {
            let feedbackEl = document.getElementById('scan-feedback');
            if (!feedbackEl) {
                feedbackEl = document.createElement('div');
                feedbackEl.id = 'scan-feedback';
                feedbackEl.style.cssText =
                    'position:absolute;top:12px;left:50%;transform:translateX(-50%);z-index:1000;padding:6px 12px;font-size:13px;box-shadow:0 6px 18px rgba(0,0,0,.12);';
                document.querySelector('#qr-reader').style.position = 'relative';
                document.querySelector('#qr-reader').appendChild(feedbackEl);
            }
            const colors = {
                info: ['#2563eb', '#fff'],
                success: ['#10b981', '#fff'],
                warning: ['#f59e0b', '#111827'],
                danger: ['#ef4444', '#fff']
            };
            const [bg, fg] = colors[type] || colors.info;
            feedbackEl.style.background = bg;
            feedbackEl.style.color = fg;
            feedbackEl.textContent = message;
            feedbackEl.style.borderRadius = '999px';
            if (type !== 'info') setTimeout(() => feedbackEl.remove(), 2500);
        }

        function showAlert(message, type) {
            const alertContainer = document.getElementById('alertContainer');
            const alertDiv = document.createElement('div');
            alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
            alertDiv.innerHTML = `${message} <button type="button" class="btn-close" data-bs-dismiss="alert"></button>`;
            alertContainer.appendChild(alertDiv);
            setTimeout(() => {
                if (alertDiv.parentNode) alertDiv.remove();
            }, 5000);
        }

        function showStudentInfo(student) {
            const infoDiv = document.getElementById('attendance-info');
            const detailsDiv = document.getElementById('student-details');
            detailsDiv.innerHTML = `<p><strong>اسم الطالب:</strong> ${student.name}</p>
                                    <p><strong>رقم الطالب:</strong> ${student.id_number}</p>
                                    <p><strong>وقت الحضور:</strong> ${student.check_in_time}</p>`;
            infoDiv.style.display = 'block';
            setTimeout(() => {
                infoDiv.style.display = 'none';
            }, 10000);
        }

        function markAttendanceByToken(token) {
            fetch('{{ route('scanner.mark.token') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        token
                    })
                })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        try {
                            soundSuccess.currentTime = 0;
                            soundSuccess.play();
                        } catch (e) {}
                        showScanFeedback('تم تسجيل الحضور ✓', 'success');
                        showAlert(data.message, 'success');
                        showStudentInfo(data.student);
                        if (enableFingerprintModal) {
                            showFingerprintModal(data.student);
                        }
                    } else {
                        try {
                            soundError.currentTime = 0;
                            soundError.play();
                        } catch (e) {}
                        showScanFeedback('تعذر التسجيل ✗', 'danger');
                        showAlert(data.message, 'warning');
                    }
                })
                .catch(() => {
                    try {
                        soundError.currentTime = 0;
                        soundError.play();
                    } catch (e) {}
                    showScanFeedback('خطأ في الاتصال ✗', 'danger');
                    showAlert('حدث خطأ أثناء تسجيل الحضور', 'danger');
                })
                .finally(() => {
                    resetScanningState();
                });
        }

        function markAttendanceById(studentId) {
            const submitBtn = document.querySelector('#manual-form button[type="submit"]');
            const originalText = submitBtn ? submitBtn.textContent : '';
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> جاري المعالجة...';
            }
            fetch('{{ route('scanner.mark.id') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        student_id: studentId
                    })
                })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        try {
                            soundSuccess.currentTime = 0;
                            soundSuccess.play();
                        } catch (e) {}
                        showAlert(data.message, 'success');
                        showStudentInfo(data.student);
                        if (enableFingerprintModal) {
                            showFingerprintModal(data.student);
                        }
                    } else {
                        try {
                            soundError.currentTime = 0;
                            soundError.play();
                        } catch (e) {}
                        showAlert(data.message, 'warning');
                    }
                })
                .catch(() => {
                    try {
                        soundError.currentTime = 0;
                        soundError.play();
                    } catch (e) {}
                    showAlert('حدث خطأ أثناء تسجيل الحضور', 'danger');
                })
                .finally(() => {
                    if (submitBtn) {
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = originalText;
                    }
                });
        }

        function showFingerprintModal(student) {
            if (!enableFingerprintModal) return;
            const modalEl = document.getElementById('fingerprintModal');
            if (!modalEl) return;
            if (!fingerprintModal) fingerprintModal = new bootstrap.Modal(modalEl);
            document.getElementById('modal-student-name').textContent = `الطالب: ${student.name}`;
            const canvas = document.getElementById('fingerprint-canvas');
            const spinner = document.getElementById('fingerprint-spinner');
            const instruction = document.getElementById('fingerprint-instruction');
            spinner.style.display = 'none';
            instruction.textContent = 'انقر في أي مكان على المستشعر لوضع بصمتك';
            const ctx = canvas.getContext('2d');
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            fingerprintModal.show();
        }

        function handleFingerprintClick(event) {
            const canvas = document.getElementById('fingerprint-canvas');
            const spinner = document.getElementById('fingerprint-spinner');
            const instruction = document.getElementById('fingerprint-instruction');
            const rect = canvas.getBoundingClientRect();
            const x = (event.clientX - rect.left) * (canvas.width / rect.width);
            const y = (event.clientY - rect.top) * (canvas.height / rect.height);
            spinner.style.display = 'block';
            instruction.textContent = 'جاري معالجة البصمة...';
            drawFingerprintOnCanvas(x, y);
            setTimeout(() => {
                spinner.style.display = 'none';
                instruction.textContent = 'تم التعرف على البصمة بنجاح!';
                instruction.style.color = '#10b981';
                setTimeout(() => {
                    if (fingerprintModal) fingerprintModal.hide();
                    instruction.style.color = '';
                }, 1400);
            }, 1800);
        }

        function drawFingerprintOnCanvas(x, y) {
            const canvas = document.getElementById('fingerprint-canvas');
            const ctx = canvas.getContext('2d');
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            const img = new Image();
            img.onload = function() {
                ctx.globalAlpha = 0.75;
                ctx.drawImage(img, x - 40, y - 40, 80, 80);
                ctx.globalAlpha = 1.0;
                ctx.strokeStyle = '#10b981';
                ctx.lineWidth = 2;
                ctx.beginPath();
                ctx.arc(x, y, 52, 0, Math.PI * 2);
                ctx.stroke();
                ctx.beginPath();
                ctx.arc(x, y, 32, 0, Math.PI * 2);
                ctx.stroke();
            };
            img.src = '{{ asset('img/fingerprint.webp') }}';
        }

        document.addEventListener('DOMContentLoaded', function() {
            initializeScanner();
            document.getElementById('start-scanner').addEventListener('click', startScanner);
            document.getElementById('stop-scanner').addEventListener('click', stopScanner);
            document.getElementById('switch-camera').addEventListener('click', switchCamera);
            document.getElementById('manual-form').addEventListener('submit', function(e) {
                e.preventDefault();
                const studentId = document.getElementById('student_id').value;
                if (studentId) {
                    markAttendanceById(studentId);
                    this.reset();
                }
            });
            if ({{ config('app.enable_fingerprint_modal') ? 'true' : 'false' }}) {
                const canvas = document.getElementById('fingerprint-canvas');
                if (canvas) canvas.addEventListener('click', handleFingerprintClick);
                const skipBtn = document.getElementById('skip-fingerprint');
                if (skipBtn) skipBtn.addEventListener('click', function() {
                    if (fingerprintModal) fingerprintModal.hide();
                });
            }
        });
    </script>
</body>

</html>
