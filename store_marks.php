<?php
// store_marks.php
// Configure these DB credentials before use
$host = '127.0.0.1';
$db   = 'markcalculation';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
header('Content-Type: application/json; charset=utf-8');

try {
    $pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}

// Read and validate input
$roll = isset($_POST['roll_number']) ? trim($_POST['roll_number']) : '';
$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$class = isset($_POST['class_section']) ? trim($_POST['class_section']) : '';
$tamil = isset($_POST['tamil']) ? (int)$_POST['tamil'] : null;
$english = isset($_POST['english']) ? (int)$_POST['english'] : null;
$maths = isset($_POST['maths']) ? (int)$_POST['maths'] : null;
$science = isset($_POST['science']) ? (int)$_POST['science'] : null;
$social = isset($_POST['social_science']) ? (int)$_POST['social_science'] : null;

// Basic server-side validation
if (!preg_match('/^\d{5}$/', $roll)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid roll number']);
    exit;
}
if ($name === '' || strlen($name) > 100) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid name']);
    exit;
}
$subjects = [$tamil, $english, $maths, $science, $social];
foreach ($subjects as $s) {
    if (!is_int($s) || $s < 0 || $s > 100) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid marks (0-100 expected)']);
        exit;
    }
}

// Compute totals
$total = $tamil + $english + $maths + $science + $social;
$percentage = ($total / 500) * 100.0;
$percentage = round($percentage, 2);

if ($percentage >= 90) $grade = 'A+';
elseif ($percentage >= 80) $grade = 'A';
elseif ($percentage >= 70) $grade = 'B+';
elseif ($percentage >= 60) $grade = 'B';
elseif ($percentage >= 50) $grade = 'C';
else $grade = 'F';
$status = ($grade === 'F') ? 'Fail' : 'Pass';

try {
    $sql = "INSERT INTO students (roll_number, name, class_section, tamil, english, maths, science, social_science, total, percentage, grade, status)
            VALUES (:roll, :name, :class, :tamil, :english, :maths, :science, :social, :total, :percentage, :grade, :status)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':roll' => $roll,
        ':name' => $name,
        ':class' => $class,
        ':tamil' => $tamil,
        ':english' => $english,
        ':maths' => $maths,
        ':science' => $science,
        ':social' => $social,
        ':total' => $total,
        ':percentage' => $percentage,
        ':grade' => $grade,
        ':status' => $status,
    ]);

    http_response_code(200);
    echo json_encode(['status' => 'ok', 'message' => 'Record saved']);
} catch (PDOException $e) {
    // duplicate roll number? detect and return friendly message
    if ($e->errorInfo[1] == 1062) {
        http_response_code(409);
        echo json_encode(['error' => 'Roll number already exists']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Database error']);
    }
}
