<?php
// admin/index.php

require __DIR__ . '/../config.php';

// Ensure session is active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Auth guard
if (empty($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

// Timezone for display
if (!ini_get('date.timezone')) {
    date_default_timezone_set('Asia/Dhaka');
}

// Helpers
function isValidYmd(?string $date): bool {
    if (!$date) return false;
    $dt = DateTime::createFromFormat('Y-m-d', $date);
    return $dt && $dt->format('Y-m-d') === $date;
}
function h(?string $v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function pickKey(array $keys, array $candidates): ?string {
    foreach ($candidates as $c) if (in_array($c, $keys, true)) return $c;
    return null;
}

// Filters
$filterDate    = isset($_GET['date']) ? trim((string)$_GET['date']) : '';
$startDate     = isset($_GET['start_date']) ? trim((string)$_GET['start_date']) : '';
$endDate       = isset($_GET['end_date']) ? trim((string)$_GET['end_date']) : '';
$hasSingleDate = isValidYmd($filterDate);
$hasRange      = isValidYmd($startDate) && isValidYmd($endDate);

$where = [];
$params = [];
if ($hasRange) {
    $where[] = "DATE(created_at) BETWEEN :start_date AND :end_date";
    $params[':start_date'] = $startDate;
    $params[':end_date']   = $endDate;
} elseif ($hasSingleDate) {
    $where[] = "DATE(created_at) = :filter_date";
    $params[':filter_date'] = $filterDate;
}
$whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

// Fetch
$rows = [];
$errorMsg = '';
try {
    $sql = "SELECT * FROM attendance $whereSql ORDER BY created_at ASC, id ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $e) {
    $errorMsg = 'Could not load attendance records. Please try again or check database connection.';
}

// Column planning
$allKeys = !empty($rows) ? array_keys($rows[0]) : [];
$nameKey = pickKey($allKeys, ['full_name','name','employee_name','user_name','username','employee','staff_name']);
$companyKey = pickKey($allKeys, ['company_name','company','org','organization']);
$typeKey = pickKey($allKeys, ['training_type','type_of_training','type']);
$signKey = pickKey($allKeys, ['signature_path','signature','sign','signature_img','signature_image']);
$createdKey = pickKey($allKeys, ['created_at','timestamp','time','datetime','date_time','log_time']);
$commentsKey = pickKey($allKeys, ['comments','comment','remarks']);

// Define the exact order of columns to display
$displayColumns = [
    'SN',
    $nameKey,
    $companyKey,
    $typeKey,
    '__TIME__',
    '__DATE__',
    $signKey,
    $commentsKey
];

// Filter summary
$filterSummary = 'All records';
if ($hasRange) {
    $filterSummary = "From " . h($startDate) . " to " . h($endDate);
} elseif ($hasSingleDate) {
    $filterSummary = "For " . h($filterDate);
}

// Resolve an image src for signature values
function resolveSignatureSrc(string $val): string {
    $v = trim($val);
    if ($v === '') return '';
    if (preg_match('~^(data:image/|https?://|/|(\.\./))~i', $v)) {
        return $v;
    }
    return '../' . ltrim($v, '/');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin - Attendance Report</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
    :root {
        --bg: #f4f6f8;
        --card: #fff;
        --text: #333;
        --muted: #69707d;
        --primary: #0078d4;
        --primary-dark: #005a9e;
        --success: #28a745;
        --border: #e5e7eb;
        --table-head: #f0f2f5;
    }
    * { box-sizing: border-box; }
    body { font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; background: var(--bg); margin: 0; color: var(--text); }
    .container { max-width: 1200px; margin: 24px auto; background: var(--card); border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); padding: 20px; }
    header { display: flex; justify-content: center; align-items: center; gap: 12px; flex-wrap: wrap; }
    h1 { font-size: 1.25rem; margin: 0; }
    .subtitle { color: var(--muted); font-size: 0.95rem; }
    .actions { margin-top: 14px; display: flex; flex-wrap: wrap; gap: 10px; align-items: end; }
    .field { display: flex; flex-direction: column; gap: 6px; }
    label { font-weight: 600; font-size: 0.9rem; }
    input[type="date"] { padding: 8px 10px; border: 1px solid var(--border); border-radius: 6px; min-width: 180px; font-size: 0.95rem; }
    .btn { padding: 9px 14px; border: none; border-radius: 6px; background: var(--primary); color: #fff; cursor: pointer; text-decoration: none; font-weight: 600; font-size: 0.95rem; }
    .btn:hover { background: var(--primary-dark); }
    .btn.reset { background: #9aa0a6; }
    .btn.print { background: var(--success); }
    .summary { margin-top: 16px; color: var(--muted); font-size: 0.95rem; }
    table { width: 100%; border-collapse: collapse; margin-top: 12px; }
    th, td { padding: 10px 12px; border-bottom: 1px solid var(--border); text-align: left; font-size: 0.95rem; vertical-align: top; }
    th { background: var(--table-head); font-weight: 700; }
    .sig-img { max-height: 60px; max-width: 180px; display: block; }
    .empty { text-align: center; color: var(--muted); padding: 24px; }
    .error { background: #fdecea; color: #b1180a; border: 1px solid #f5c6cb; padding: 12px; border-radius: 6px; margin-top: 12px; }
    @media print {
        .actions, .subtitle { display: none; }
        body { background: #fff; }
        .container { box-shadow: none; border: none; margin: 0; border-radius: 0; }
        th { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    }
    .company-header {
    display: flex;
    align-items: center;
    gap: 15px;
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
    }
    .company-name {
        margin: 0;
        font-size: 1.4rem;
        font-weight: bold;
    }
    .project-name {
        margin: 2px 0 0;
        font-size: 1rem;
        color: var(--muted);
    }
    .center-text {
        text-align: center;
    }
</style>
</head>
<body>
<div class="container">
    <header>
        <div class="company-header">
            <img src="../assets/logo.png" alt="PTJV" class="company-logo">
            <div class="company-info">
                <h2 class="company-name">Penta-Ocean / TOA JV</h2>
                <p class="project-name">MPDP Phase 1</p>
            </div>
        </div>
        <div class="company-header">
            <h1>HSE Training Attendance Record</h1>
            <div class="subtitle">
                <?php echo h($filterSummary); ?>
                <?php if (!empty($rows)) { echo ' • ' . count($rows) . ' record(s)'; } ?>
            </div>
        </div>
    </header>
    <div class="company-header">
        <form method="get" class="actions" novalidate>
            <div class="field">
                <label for="date">Exact date</label>
                <input type="date" id="date" name="date" value="<?php echo h($hasSingleDate ? $filterDate : ''); ?>">
            </div>
            <div class="field">
                <label for="start_date">Start date</label>
                <input type="date" id="start_date" name="start_date" value="<?php echo h($hasRange ? $startDate : ''); ?>">
            </div>
            <div class="field">
                <label for="end_date">End date</label>
                <input type="date" id="end_date" name="end_date" value="<?php echo h($hasRange ? $endDate : ''); ?>">
            </div>
            <div class="field" style="gap:10px;">
                <label>&nbsp;</label>
                <div style="display:flex; gap:8px; flex-wrap:wrap;">
                    <button type="submit" class="btn">Filter</button>
                    <a href="index.php" class="btn reset">Reset</a>
                </div>
            </div>
            <div><button class="btn print" type="button" onclick="window.print()">Print</button></div>
        </form>
    </div>
    <?php if ($errorMsg): ?>
        <div class="error"><?php echo h($errorMsg); ?></div>
    <?php endif; ?>
    <table>
        <thead>
            <tr>
                <?php if (empty($rows)): ?>
                    <th>Info</th>
                <?php else: ?>
                    <th>SN</th>
                    <th>Name</th>
                    <th>Company Name</th>
                    <th>Training Name</th>
                    <th>Time</th>
                    <th>Date</th>
                    <th>Sign</th>
                    <th>Comments</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($rows)): ?>
                <tr><td class="empty" colspan="8">No records found</td></tr>
            <?php else: ?>
                <?php
                $sn = 1;
                foreach ($rows as $row):
                    $createdVal = $createdKey && !empty($row[$createdKey]) ? $row[$createdKey] : null;
                    $timeOut = $dateOut = '';
                    if ($createdVal) {
                        $ts = is_numeric($createdVal) ? (int)$createdVal : strtotime((string)$createdVal);
                        if ($ts) { $timeOut = date('H:i:s', $ts); $dateOut = date('Y-m-d', $ts); }
                    }
                ?>
                <tr>
                    <td class="center-text"><?php echo $sn++; ?></td>
                    <td><?php echo h($nameKey && isset($row[$nameKey]) ? $row[$nameKey] : ''); ?></td>
                    <td><?php echo h($companyKey && isset($row[$companyKey]) ? $row[$companyKey] : ''); ?></td>
                    <td><?php echo h($typeKey && isset($row[$typeKey]) ? $row[$typeKey] : ''); ?></td>
                    <td class="center-text"><?php echo h($timeOut); ?></td>
                    <td class="center-text"><?php echo h($dateOut); ?></td>
                    <td>
                        <?php
                        $val = $signKey && isset($row[$signKey]) ? (string)$row[$signKey] : '';
                        if ($val !== '') {
                            $src = resolveSignatureSrc($val);
                            echo '<img class="sig-img" src="'.h($src).'" alt="Signature">';
                        }
                        ?>
                    </td>
                    <td><?php echo h($commentsKey && isset($row[$commentsKey]) ? $row[$commentsKey] : ''); ?></td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>