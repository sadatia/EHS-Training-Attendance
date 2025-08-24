<?php
// submit.php
require __DIR__ . '/config.php';

// Basic required fields
$training_type = $_POST['training_type'] ?? '';
$custom_training = trim($_POST['custom_training'] ?? '');
$full_name = trim($_POST['full_name'] ?? '');
$designation = trim($_POST['designation'] ?? '');
$company_name = trim($_POST['company_name'] ?? '');
$comments = trim($_POST['comments'] ?? '');
$signature_data = $_POST['signature_data'] ?? '';

if ($training_type === 'other') {
  if ($custom_training === '') {
    header('Location: attendance.php?err=' . urlencode('Please specify custom training type.'));
    exit;
  }
  $training_type_final = $custom_training;
} else {
  $training_type_final = $training_type;
}

if ($training_type_final === '' || $full_name === '' || $designation === '' || $company_name === '') {
  header('Location: attendance.php?err=' . urlencode('Please fill all required fields.'));
  exit;
}

// Save signature if present
$signature_path = null;
if (!empty($signature_data)) {
  if (preg_match('/^data:image\/png;base64,/', $signature_data)) {
    $signature_data = substr($signature_data, strpos($signature_data, ',') + 1);
    $decoded = base64_decode($signature_data, true);
    if ($decoded !== false) {
      $dir = __DIR__ . '/uploads/signatures';
      if (!is_dir($dir)) {
        @mkdir($dir, 0775, true);
      }
      $filename = 'sig_' . bin2hex(random_bytes(8)) . '.png';
      $filePath = $dir . '/' . $filename;
      if (file_put_contents($filePath, $decoded) !== false) {
        $signature_path = 'uploads/signatures/' . $filename;
      }
    }
  }
}

// Insert record
$sql = "INSERT INTO attendance (training_type, full_name, designation, company_name, comments, signature_path, created_at)
        VALUES (:training_type, :full_name, :designation, :company_name, :comments, :signature_path, :created_at)";
$stmt = $pdo->prepare($sql);
$stmt->execute([
  ':training_type' => $training_type_final,
  ':full_name' => $full_name,
  ':designation' => $designation,
  ':company_name' => $company_name,
  ':comments' => $comments !== '' ? $comments : null,
  ':signature_path' => $signature_path,
  ':created_at' => date('Y-m-d H:i:s'),
]);

header('Location: attendance.php?ok=1');
exit;
