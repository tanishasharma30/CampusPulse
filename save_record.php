<?php
require_once __DIR__ . '/config/db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: records.php'); exit; }

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: null;
$studentId = filter_input(INPUT_POST, 'student_id', FILTER_VALIDATE_INT);
$company = trim($_POST['company_name'] ?? '');
$role = trim($_POST['role_title'] ?? '');
$package = filter_input(INPUT_POST, 'package_lpa', FILTER_VALIDATE_FLOAT);
$year = trim($_POST['academic_year'] ?? '');
$status = $_POST['status'] ?? '';

$allowed = ['Placed', 'In Progress', 'Not Placed'];
if (!$studentId || $company === '' || $role === '' || $package === false || $package === null || $package < 0 || !preg_match('/^\d{4}-\d{2}$/', $year) || !in_array($status, $allowed, true)) {
    http_response_code(400); exit('Invalid form data. Go back and check all fields.');
}

if ($id) {
    $stmt = $pdo->prepare("UPDATE placements SET student_id=?, company_name=?, role_title=?, package_lpa=?, status=?, academic_year=? WHERE id=?");
    $stmt->execute([$studentId, $company, $role, $package, $status, $year, $id]);
} else {
    $stmt = $pdo->prepare("INSERT INTO placements (student_id, company_name, role_title, package_lpa, status, academic_year) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$studentId, $company, $role, $package, $status, $year]);
}
header('Location: records.php?saved=1'); exit;
