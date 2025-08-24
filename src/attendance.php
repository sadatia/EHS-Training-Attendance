<?php require __DIR__ . '/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>HSE Training Attendance Record </title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
    body {
        font-family: 'Segoe UI', Arial, sans-serif;
        background: linear-gradient(135deg, #4facfe, #00f2fe);
        margin: 0;
        padding: 0;
        display: flex;
        justify-content: center;
        align-items: flex-start;
        min-height: 100vh;
    }
    .container {
        background: #fff;
        margin: 40px 20px;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        max-width: 600px;
        width: 100%;
        animation: fadeIn 0.6s ease-out;
    }
    h2 {
        text-align: center;
        margin-bottom: 20px;
        color: #333;
    }
    label {
        font-weight: 600;
        margin-top: 12px;
        display: block;
        color: #444;
    }
    input[type=text], select, textarea {
        width: 100%;
        padding: 10px;
        margin-top: 6px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 14px;
    }
    textarea { min-height: 80px; }
    canvas {
        border: 1px solid #ccc;
        border-radius: 6px;
        margin-top: 6px;
        width: 100%;
        height: 160px;
    }
    .btn {
        display: inline-block;
        background: #4facfe;
        color: #fff;
        padding: 10px 16px;
        border: none;
        border-radius: 6px;
        margin-top: 16px;
        cursor: pointer;
        font-size: 15px;
        transition: background 0.3s;
    }
    .btn:hover { background: #3a8dde; }
    .success, .error {
        padding: 10px;
        border-radius: 6px;
        margin-bottom: 15px;
        font-size: 14px;
    }
    .success { background: #e6ffed; color: #256029; }
    .error { background: #ffecec; color: #a33; }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(15px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .company-header {
        /*
        * To center the logo, we'll use flexbox and align it in the center.
        * This is a cleaner approach than text-align for containers.
        */
        display: flex;
        flex-direction: column;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 10px;
    }
    .company-logo {
        height: 60px;
        width: auto;
    }
    .company-info {
        display: flex;
        flex-direction: column;
        align-items: center; /* Also center the text info */
    }
    .company-name {
        margin: 0;
        font-size: 1.4rem;
        font-weight: bold;
        text-align: center;
    }
    .project-name {
        margin: 2px 0 0;
        font-size: 1rem;
        color: #69707d; /* Assuming --muted is a variable */
        text-align: center;
    }
</style>
</head>
<body>
<div class="container">
    
    <div class="company-header">
        <img src="../assets/logo.png" alt="PTJV" class="company-logo">
        <div class="company-info">
            <h2 class="company-name">Penta-Ocean / TOA JV</h2>
            <h2 class="project-name">MPDP Phase 1</h2>
        </div>
    </div>
    
    <h2>HSE Training Attendance Record</h2>

    <?php if (isset($_GET['ok'])): ?>
        <div class="success">Attendance recorded successfully.</div>
    <?php elseif (isset($_GET['err'])): ?>
        <div class="error"><?php echo e($_GET['err']); ?></div>
    <?php endif; ?>

    <form id="attendanceForm" method="post" action="submit.php">
        <label>Training Type</label>
        <select id="trainingType" name="training_type" required>
            <option value="">-- Select --</option>
            <option value="RA & SWP Training">RA & SWP Training</option>
            <option value="In-House Training">In-House Training</option>
            <option value="Re-Training">Re-Training</option>
            <option value="Awareness Training">Awareness Training</option>
            <option value="other">Others</option>
        </select>

        <div id="customTypeWrap" style="display:none;">
            <label>Specify training type</label>
            <input type="text" id="customTraining" name="custom_training" maxlength="100">
        </div>

        <label>Full Name</label>
        <input type="text" name="full_name" required>

        <label>Designation</label>
        <input type="text" name="designation" required>

        <label>Company Name</label>
        <input type="text" name="company_name" required>

        <label>Comments</label>
        <textarea name="comments"></textarea>

        <label>Signature (optional)</label>
        <canvas id="signaturePad"></canvas>
        <button type="button" class="btn" id="clearSignature">Clear Signature</button>

        <input type="hidden" name="signature_data" id="signatureData">
        <button type="submit" class="btn">Submit</button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>
<script>
    const trainingType = document.getElementById('trainingType');
    const customWrap = document.getElementById('customTypeWrap');
    const customInput = document.getElementById('customTraining');
    trainingType.addEventListener('change', () => {
        customWrap.style.display = trainingType.value === 'other' ? 'block' : 'none';
        customInput.required = trainingType.value === 'other';
    });

    const canvas = document.getElementById('signaturePad');
    function resizeCanvas() {
        const ratio = Math.max(window.devicePixelRatio || 1, 1);
        canvas.width = canvas.offsetWidth * ratio;
        canvas.height = 160 * ratio;
        canvas.getContext("2d").scale(ratio, ratio);
    }
    window.addEventListener("resize", resizeCanvas);
    resizeCanvas();
    const signaturePad = new SignaturePad(canvas, { backgroundColor: 'rgb(255,255,255)' });
    document.getElementById('clearSignature').addEventListener('click', () => signaturePad.clear());

    document.getElementById('attendanceForm').addEventListener('submit', () => {
        document.getElementById('signatureData').value = signaturePad.isEmpty() ? '' : signaturePad.toDataURL();
    });
</script>
</body>
</html>