<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>توقيع النموذج</title>
    <style>
        body {
            font-family: 'Tajawal', Arial, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 20px;
            background-color: #f5f5f5;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            color: #333;
        }

        .student-info {
            margin-bottom: 20px;
            padding: 15px;
            background-color: #f9f9f9;
            border-radius: 4px;
        }

        .info-row {
            margin-bottom: 10px;
        }

        .info-label {
            font-weight: bold;
            display: inline-block;
            width: 100px;
        }

        .signature-pad-container {
            width: 100%;
            margin: 20px 0;
            position: relative;
        }

        #signature-pad {
            border: 1px solid #ccc;
            border-radius: 4px;
            width: 100%;
            height: 200px;
            background-color: #fff;
            cursor: pointer;
        }

        .fingerprint {
            position: absolute;
            width: 50px;
            height: 50px;
            transform: translate(-50%, -50%);
            pointer-events: none;
            z-index: 10;
            display: none;
        }

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .btn {
            flex: 1;
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            text-align: center;
        }

        .btn-clear {
            background-color: #f44336;
        }

        .btn-back {
            background-color: #6c757d;
        }

        .error-message {
            color: #f44336;
            margin-top: 10px;
            display: none;
        }

        .signature-type-toggle {
            display: flex;
            gap: 10px;
            margin-bottom: 10px;
        }

        .signature-type-toggle button {
            flex: 1;
            padding: 8px 16px;
            background-color: #e9e9e9;
            border: 1px solid #ccc;
            border-radius: 4px;
            cursor: pointer;
        }

        .signature-type-toggle button.active {
            background-color: #4CAF50;
            color: white;
            border-color: #4CAF50;
        }
    </style>
    <!-- Google Font: Tajawal -->
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800;900&display=swap"
        rel="stylesheet">
</head>

<body>
    <div class="container">
        <h1>توقيع النموذج</h1>

        <div class="student-info">
            <div class="info-row">
                <span class="info-label">الاسم:</span>
                <span>{{ $student->name_en }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">الرقم:</span>
                <span>{{ $student->card_id }}</span>
            </div>
        </div>

        <p>يرجى التوقيع في المساحة أدناه:</p>

        <div class="signature-type-toggle">
            <button id="signature-btn" class="active">توقيع يدوي</button>
            <button id="fingerprint-btn">بصمة الإصبع</button>
        </div>

        <div class="signature-pad-container">
            <canvas id="signature-pad"></canvas>
            <div id="fingerprint" class="fingerprint">
                <img src="{{ asset('img/fingerprint.webp') }}" alt="Fingerprint" style="width: 128px; height: 128px;">
            </div>
        </div>

        <div class="error-message" id="signature-error">
            يرجى التوقيع أو البصمة قبل الإرسال.
        </div>

        <form id="signature-form" action="{{ route('signatures.store', $student->id) }}" method="POST">
            <input type="hidden" name="signature" id="signature-data">
            <input type="hidden" name="signature_type" id="signature-type" value="manual">
            <input type="hidden" name="fingerprint_position" id="fingerprint-position" value="">

            <div class="buttons">
                <button type="button" class="btn btn-clear" id="clear-button">مسح</button>
                <button type="button" class="btn btn-back"
                    onclick="window.location.href='{{ route('signatures.lookup') }}'">رجوع</button>
                <button type="submit" class="btn" id="submit-button">إرسال التوقيع</button>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const canvas = document.getElementById('signature-pad');
            const signatureData = document.getElementById('signature-data');
            const fingerprintElement = document.getElementById('fingerprint');
            const signatureTypeInput = document.getElementById('signature-type');
            const fingerprintPositionInput = document.getElementById('fingerprint-position');
            const form = document.getElementById('signature-form');
            const clearButton = document.getElementById('clear-button');
            const submitButton = document.getElementById('submit-button');
            const errorMessage = document.getElementById('signature-error');
            const signatureBtn = document.getElementById('signature-btn');
            const fingerprintBtn = document.getElementById('fingerprint-btn');

            let mode = 'signature'; // Default mode is signature

            // Initialize SignaturePad
            const signaturePad = new SignaturePad(canvas, {
                minWidth: 1,
                maxWidth: 3,
                backgroundColor: 'rgba(255, 255, 255, 0)'
            });

            // Resize canvas to fill parent
            function resizeCanvas() {
                const ratio = Math.max(window.devicePixelRatio || 1, 1);
                canvas.width = canvas.offsetWidth * ratio;
                canvas.height = canvas.offsetHeight * ratio;
                canvas.getContext("2d").scale(ratio, ratio);
                signaturePad.clear(); // Clear the canvas
            }

            // Set canvas dimensions on page load
            resizeCanvas();

            // Adjust canvas dimensions when window resizes
            window.addEventListener('resize', resizeCanvas);

            // Toggle between signature and fingerprint modes
            signatureBtn.addEventListener('click', function() {
                setMode('signature');
            });

            fingerprintBtn.addEventListener('click', function() {
                setMode('fingerprint');
            });

            function setMode(newMode) {
                mode = newMode;
                signatureTypeInput.value = mode;

                // Update UI based on selected mode
                if (mode === 'signature') {
                    signatureBtn.classList.add('active');
                    fingerprintBtn.classList.remove('active');
                    signaturePad.on();
                    fingerprintElement.style.display = 'none';
                    canvas.style.cursor = 'default';
                } else {
                    fingerprintBtn.classList.add('active');
                    signatureBtn.classList.remove('active');
                    signaturePad.off();
                    canvas.style.cursor = 'pointer';
                }

                // Clear canvas and errors
                clearSignature();
            }

            // Handle canvas click for fingerprint placement
            canvas.addEventListener('click', function(event) {
                if (mode === 'fingerprint') {
                    const rect = canvas.getBoundingClientRect();
                    const x = event.clientX - rect.left;
                    const y = event.clientY - rect.top;

                    // Position fingerprint at click location
                    fingerprintElement.style.left = x + 'px';
                    fingerprintElement.style.top = y + 'px';
                    fingerprintElement.style.display = 'block';

                    // Store fingerprint position for submission
                    const xPercent = (x / canvas.offsetWidth * 100).toFixed(2);
                    const yPercent = (y / canvas.offsetHeight * 100).toFixed(2);
                    fingerprintPositionInput.value = `${xPercent},${yPercent}`;

                    // Create a canvas representation of the fingerprint
                    drawFingerprintOnCanvas(x, y);

                    // Hide error message if shown
                    errorMessage.style.display = 'none';
                }
            });

            // Draw fingerprint on canvas
            function drawFingerprintOnCanvas(x, y) {
                const ctx = canvas.getContext('2d');
                signaturePad.clear();

                // Create a new image
                const img = new Image();
                img.onload = function() {
                    // Draw the image to the canvas
                    ctx.drawImage(img, x - 25, y - 25, 50, 50);
                    // Update signature data
                    signatureData.value = canvas.toDataURL();
                };

                // Convert SVG to data URL
                // const svgElement = fingerprintElement.querySelector('svg');
                // const svgData = new XMLSerializer().serializeToString(svgElement);
                // const svgURL = 'data:image/svg+xml;base64,' + btoa(svgData);
                // img.src = svgURL;
            }

            // Clear signature
            function clearSignature() {
                signaturePad.clear();
                fingerprintElement.style.display = 'none';
                fingerprintPositionInput.value = '';
                errorMessage.style.display = 'none';
            }

            clearButton.addEventListener('click', clearSignature);

            // Handle form submission
            form.addEventListener('submit', function(event) {
                if (mode === 'signature' && signaturePad.isEmpty()) {
                    // event.preventDefault();
                    // errorMessage.style.display = 'block';
                } else if (mode === 'fingerprint' && fingerprintPositionInput.value === '') {
                    event.preventDefault();
                    errorMessage.style.display = 'block';
                } else if (mode === 'signature') {
                    signatureData.value = signaturePad.toDataURL();
                }
            });

            // Initialize with signature mode
            setMode('signature');
        });
    </script>
</body>

</html>
