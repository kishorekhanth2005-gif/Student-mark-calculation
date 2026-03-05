<?php
// view_marks.php
// Configure DB credentials
$host = '127.0.0.1';
$db   = 'markcalculation';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

try {
    $pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
} catch (PDOException $e) {
    http_response_code(500);
    echo 'Database connection failed.';
    exit;
}

$rows = [];
if (!empty($_GET['roll_number'])) {
    $roll = $_GET['roll_number'];
    $stmt = $pdo->prepare('SELECT * FROM students WHERE roll_number = :roll LIMIT 1');
    $stmt->execute([':roll' => $roll]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
} elseif (!empty($_GET['class_section'])) {
    $class = $_GET['class_section'];
    $stmt = $pdo->prepare('SELECT * FROM students WHERE class_section = :class ORDER BY percentage DESC');
    $stmt->execute([':class' => $class]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    echo 'No filter provided.';
    exit;
}

if (!$rows) {
    echo 'No records found.';
    exit;
}

function h($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

// Output simple HTML table with colors
echo '<table style="width:100%;border-collapse:collapse;font-family:Arial,sans-serif;">';
echo '<thead><tr style="background-color:#0b5ea8;color:#fff;">' .
     '<th style="padding:12px;border:1px solid #0a4a7a;text-transform:uppercase;font-size:13px;font-weight:bold;">Roll</th>' .
     '<th style="padding:12px;border:1px solid #0a4a7a;text-transform:uppercase;font-size:13px;font-weight:bold;">Name</th>' .
     '<th style="padding:12px;border:1px solid #0a4a7a;text-transform:uppercase;font-size:13px;font-weight:bold;">Class</th>' .
     '<th style="padding:12px;border:1px solid #0a4a7a;text-transform:uppercase;font-size:13px;font-weight:bold;">Tamil</th>' .
     '<th style="padding:12px;border:1px solid #0a4a7a;text-transform:uppercase;font-size:13px;font-weight:bold;">English</th>' .
     '<th style="padding:12px;border:1px solid #0a4a7a;text-transform:uppercase;font-size:13px;font-weight:bold;">Maths</th>' .
     '<th style="padding:12px;border:1px solid #0a4a7a;text-transform:uppercase;font-size:13px;font-weight:bold;">Science</th>' .
     '<th style="padding:12px;border:1px solid #0a4a7a;text-transform:uppercase;font-size:13px;font-weight:bold;">Social</th>' .
     '<th style="padding:12px;border:1px solid #0a4a7a;text-transform:uppercase;font-size:13px;font-weight:bold;">Total</th>' .
     '<th style="padding:12px;border:1px solid #0a4a7a;text-transform:uppercase;font-size:13px;font-weight:bold;">%</th>' .
     '<th style="padding:12px;border:1px solid #0a4a7a;text-transform:uppercase;font-size:13px;font-weight:bold;">Grade</th>' .
     '<th style="padding:12px;border:1px solid #0a4a7a;text-transform:uppercase;font-size:13px;font-weight:bold;">Status</th>' .
     '</tr></thead><tbody>';

$rowNum = 0;
foreach ($rows as $r) {
    $rowNum++;
    $bgColor = ($rowNum % 2 === 0) ? '#f9fbff' : '#ffffff';
    $statusBg = ($r['status'] === 'Pass') ? '#28a745' : '#dc3545';
    echo '<tr style="background-color:' . $bgColor . ';">' .
    '<td style="padding:10px;border:1px solid #e0e0e0;color:#222;">' . h($r['roll_number']) . '</td>' .
    '<td style="padding:10px;border:1px solid #e0e0e0;color:#222;">' . h($r['name']) . '</td>' .
    '<td style="padding:10px;border:1px solid #e0e0e0;color:#222;">' . h($r['class_section']) . '</td>' .
    '<td style="padding:10px;border:1px solid #e0e0e0;color:#222;">' . h($r['tamil']) . '</td>' .
    '<td style="padding:10px;border:1px solid #e0e0e0;color:#222;">' . h($r['english']) . '</td>' .
    '<td style="padding:10px;border:1px solid #e0e0e0;color:#222;">' . h($r['maths']) . '</td>' .
    '<td style="padding:10px;border:1px solid #e0e0e0;color:#222;">' . h($r['science']) . '</td>' .
    '<td style="padding:10px;border:1px solid #e0e0e0;color:#222;">' . h($r['social_science']) . '</td>' .
    '<td style="padding:10px;border:1px solid #e0e0e0;color:#222;font-weight:bold;">' . h($r['total']) . '</td>' .
    '<td style="padding:10px;border:1px solid #e0e0e0;color:#222;font-weight:bold;">' . h($r['percentage']) . '%</td>' .
    '<td style="padding:10px;border:1px solid #e0e0e0;color:#222;font-weight:bold;">' . h($r['grade']) . '</td>' .
    '<td style="padding:10px;border:1px solid #e0e0e0;"><span style="background-color:' . $statusBg . ';color:#fff;padding:6px 10px;border-radius:4px;display:inline-block;font-weight:600;">' . h($r['status']) . '</span></td>' .
    '</tr>';
}

echo '</tbody></table>';
