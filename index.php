<?php
require 'db.php';
$error = "";
$activeTab = $_GET['tab'] ?? ($_POST['active_tab'] ?? 'students');
// Official Sectors & Trades for CSAMZ TSS
$sectorTrades = [
'ICT and Multimedia' => [
'Software Development',
'Computer System and Architecture'
],
'Construction and Building Services' => [
'Building Construction',
'Plumbing Technology'
],
'Agriculture and Food Processing' => [
'Wood Technology'
]
];
$levels = ['L3', 'L4', 'L5'];
$moduleCategories = ['Specific Module', 'General Module', 'Complementary Module'];
function getSectorForTrade($trade, $sectorTrades) {
foreach ($sectorTrades as $sector => $trades) {
if (in_array($trade, $trades, true)) {
return $sector;
}
}
return '';
}
// ==========================================
// 1. DELETE ACTIONS (Student / Module / Teacher)
// ==========================================
if (isset($_GET['delete_student'])) {
$stmt = $pdo->prepare("DELETE FROM students WHERE id = ?");
$stmt->execute([$_GET['delete_student']]);
header("Location: index.php?tab=students&msg=Student record deleted successfully!");
exit;
}
if (isset($_GET['delete_module'])) {
$stmt = $pdo->prepare("DELETE FROM modules WHERE id = ?");
$stmt->execute([$_GET['delete_module']]);
header("Location: index.php?tab=modules&msg=Module removed successfully!");
exit;
}
if (isset($_GET['delete_teacher'])) {
$stmt = $pdo->prepare("DELETE FROM teachers WHERE id = ?");
$stmt->execute([$_GET['delete_teacher']]);
header("Location: index.php?tab=teachers&msg=Teacher removed successfully!");
exit;
}
// ==========================================
// 2. LOAD RECORDS FOR EDITING
// ==========================================
$editStudent = null;
if (isset($_GET['edit_student'])) {
$activeTab = 'students';
$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$_GET['edit_student']]);

$editStudent = $stmt->fetch(PDO::FETCH_ASSOC);
}
$editModule = null;
if (isset($_GET['edit_module'])) {
$activeTab = 'modules';
$stmt = $pdo->prepare("SELECT * FROM modules WHERE id = ?");
$stmt->execute([$_GET['edit_module']]);
$editModule = $stmt->fetch(PDO::FETCH_ASSOC);
}
$editTeacher = null;
if (isset($_GET['edit_teacher'])) {
$activeTab = 'teachers';
$stmt = $pdo->prepare("SELECT * FROM teachers WHERE id = ?");
$stmt->execute([$_GET['edit_teacher']]);
$editTeacher = $stmt->fetch(PDO::FETCH_ASSOC);
}
// ==========================================
// 3. HANDLE FORM SUBMISSIONS (POST)
// ==========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$formType = $_POST['form_type'] ?? '';
// A. SAVE OR UPDATE STUDENT
if ($formType === 'student') {
$activeTab = 'students';
$id = $_POST['id'] ?? '';
$reg_number = trim($_POST['reg_number'] ?? '');
$full_name = trim($_POST['full_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$trade = trim($_POST['trade'] ?? '');
$level = trim($_POST['level'] ?? '');
$sector = getSectorForTrade($trade, $sectorTrades);
if (empty($reg_number) || empty($full_name) || empty($email) || empty($trade) || empty($level) ||
empty($sector)) {

$error = "Please complete all required student fields.";
} else {
try {
if ($id) {
$stmt = $pdo->prepare("UPDATE students SET reg_number = ?, full_name = ?, email = ?, sector = ?,

trade = ?, level = ? WHERE id = ?");

$stmt->execute([$reg_number, $full_name, $email, $sector, $trade, $level, $id]);
header("Location: index.php?tab=students&msg=Student record updated successfully!");
} else {
$stmt = $pdo->prepare("INSERT INTO students (reg_number, full_name, email, sector, trade, level)

VALUES (?, ?, ?, ?, ?, ?)");

$stmt->execute([$reg_number, $full_name, $email, $sector, $trade, $level]);
header("Location: index.php?tab=students&msg=New student registered successfully!");
}
exit;
} catch (PDOException $e) {
$error = "Duplicate Entry: Student Registration Number or Email already exists!";
}
}
}
// B. SAVE OR UPDATE MODULE & ASSIGN TEACHER
if ($formType === 'module') {
$activeTab = 'modules';
$id = $_POST['id'] ?? '';
$module_code = trim($_POST['module_code'] ?? '');
$module_name = trim($_POST['module_name'] ?? '');
$category = trim($_POST['category'] ?? '');
$trade = trim($_POST['trade'] ?? '');

$level = trim($_POST['level'] ?? '');
$teacher_id = !empty($_POST['teacher_id']) ? (int)$_POST['teacher_id'] : null;
$sector = getSectorForTrade($trade, $sectorTrades);
if (empty($module_code) || empty($module_name) || empty($category) || empty($trade) || empty($level) ||
empty($sector)) {

$error = "Please fill in all required module fields.";
} else {
try {
if ($id) {
$stmt = $pdo->prepare("UPDATE modules SET module_code = ?, module_name = ?, category = ?, sector

= ?, trade = ?, level = ?, teacher_id = ? WHERE id = ?");

$stmt->execute([$module_code, $module_name, $category, $sector, $trade, $level, $teacher_id,

$id]);

header("Location: index.php?tab=modules&msg=Module and teacher assignment updated!");
} else {
$stmt = $pdo->prepare("INSERT INTO modules (module_code, module_name, category, sector, trade,

level, teacher_id) VALUES (?, ?, ?, ?, ?, ?, ?)");

$stmt->execute([$module_code, $module_name, $category, $sector, $trade, $level, $teacher_id]);
header("Location: index.php?tab=modules&msg=New module created and assigned!");
}
exit;
} catch (PDOException $e) {
$error = "Duplicate Entry: Module Code already exists!";
}
}
}
// C. SAVE OR UPDATE TEACHER
if ($formType === 'teacher') {
$activeTab = 'teachers';
$id = $_POST['id'] ?? '';
$staff_code = trim($_POST['staff_code'] ?? '');
$full_name = trim($_POST['full_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$qualification = trim($_POST['qualification'] ?? '');
if (empty($staff_code) || empty($full_name) || empty($email)) {
$error = "Staff Code, Full Name, and Email are required for teachers.";
} else {
try {
if ($id) {
$stmt = $pdo->prepare("UPDATE teachers SET staff_code = ?, full_name = ?, email = ?, phone = ?,

qualification = ? WHERE id = ?");

$stmt->execute([$staff_code, $full_name, $email, $phone, $qualification, $id]);
header("Location: index.php?tab=teachers&msg=Teacher profile updated!");
} else {
$stmt = $pdo->prepare("INSERT INTO teachers (staff_code, full_name, email, phone, qualification)

VALUES (?, ?, ?, ?, ?)");

$stmt->execute([$staff_code, $full_name, $email, $phone, $qualification]);
header("Location: index.php?tab=teachers&msg=New teacher added successfully!");
}
exit;
} catch (PDOException $e) {
$error = "Duplicate Entry: Staff Code or Teacher Email already exists!";
}
}
}
}
// ==========================================
// 4. FETCH DATA FOR ALL TABS
// ==========================================
$search = trim($_GET['search'] ?? '');
$filterLevel = trim($_GET['filter_level'] ?? '');

// Fetch Students
$studentQuery = "SELECT * FROM students WHERE 1=1";
$studentParams = [];
if ($search !== '' && $activeTab === 'students') {
$studentQuery .= " AND (reg_number LIKE ? OR full_name LIKE ? OR sector LIKE ? OR trade LIKE ?)";
$studentParams = array_merge($studentParams, ["%$search%", "%$search%", "%$search%", "%$search%"]);
}
if ($filterLevel !== '' && $activeTab === 'students') {
$studentQuery .= " AND level = ?";
$studentParams[] = $filterLevel;
}
$studentQuery .= " ORDER BY id DESC";
$stmt = $pdo->prepare($studentQuery);
$stmt->execute($studentParams);
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
// Fetch Modules with Assigned Teacher Info
$moduleQuery = "SELECT m.*, t.full_name AS teacher_name, t.staff_code AS teacher_code

FROM modules m
LEFT JOIN teachers t ON m.teacher_id = t.id
WHERE 1=1";
$moduleParams = [];
if ($search !== '' && $activeTab === 'modules') {
$moduleQuery .= " AND (m.module_code LIKE ? OR m.module_name LIKE ? OR m.trade LIKE ? OR m.category LIKE ? OR
t.full_name LIKE ?)";
$moduleParams = array_merge($moduleParams, ["%$search%", "%$search%", "%$search%", "%$search%", "%$search%"]);
}
if ($filterLevel !== '' && $activeTab === 'modules') {
$moduleQuery .= " AND m.level = ?";
$moduleParams[] = $filterLevel;
}
$moduleQuery .= " ORDER BY m.trade ASC, m.level ASC, m.category ASC";
$stmt = $pdo->prepare($moduleQuery);
$stmt->execute($moduleParams);
$modules = $stmt->fetchAll(PDO::FETCH_ASSOC);
// Fetch All Modules grouped by Trade+Level
$allModulesStmt = $pdo->query("SELECT m.*, t.full_name AS teacher_name FROM modules m LEFT JOIN teachers t ON
m.teacher_id = t.id ORDER BY FIELD(m.category, 'Specific Module', 'General Module', 'Complementary Module'),
m.module_code ASC");
$allModulesList = $allModulesStmt->fetchAll(PDO::FETCH_ASSOC);
$curriculumMap = [];
foreach ($allModulesList as $mod) {
$key = $mod['trade'] . '|' . $mod['level'];
$curriculumMap[$key][] = $mod;
}
// Fetch Teachers
$teachersStmt = $pdo->query("SELECT t.*, (SELECT COUNT(*) FROM modules m WHERE m.teacher_id = t.id) AS assigned_count
FROM teachers t ORDER BY t.full_name ASC");
$teachers = $teachersStmt->fetchAll(PDO::FETCH_ASSOC);
// Total Counts for Top Stats
$totalStudents = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
$totalModules = $pdo->query("SELECT COUNT(*) FROM modules")->fetchColumn();
$totalTeachers = $pdo->query("SELECT COUNT(*) FROM teachers")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CSAMZ TSS - Student &amp; Academic Management Portal</title>
<!-- Bootstrap 5.3.3 CSS & Bootstrap Icons 1.11.3 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
rel="stylesheet">
<style>
:root {
--brand-navy: #0a2540;
--brand-blue: #1d4ed8;
--brand-blue-dark: #1e3a8a;
--brand-gold: #f59e0b;
--surface-bg: #f1f5f9;
--card-bg: #ffffff;
--text-main: #0f172a;
--text-muted: #64748b;
--border-color: #e2e8f0;
}
body {
background-color: var(--surface-bg);
background-image: radial-gradient(#cbd5e1 0.6px, transparent 0.6px);
background-size: 20px 20px;
font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
color: var(--text-main);
min-height: 100vh;
display: flex;
flex-direction: column;
}
.navbar-custom {
background: linear-gradient(135deg, var(--brand-navy) 0%, var(--brand-blue) 100%);
padding: 1.1rem 0;
border-bottom: 4px solid var(--brand-gold);
box-shadow: 0 10px 25px -5px rgba(10, 37, 64, 0.2);
}
.brand-icon-box {
width: 48px;
height: 48px;
background: rgba(255, 255, 255, 0.14);
backdrop-filter: blur(8px);
border-radius: 14px;
display: flex;
align-items: center;
justify-content: center;
border: 1px solid rgba(255, 255, 255, 0.25);
}
.stat-pill {
background: rgba(255, 255, 255, 0.95);
color: var(--brand-navy);
font-weight: 700;
font-size: 0.82rem;
padding: 0.45rem 1rem;
border-radius: 50px;
box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
display: inline-flex;
align-items: center;
gap: 6px;
}
.portal-tabs {
background: #ffffff;
padding: 0.5rem;
border-radius: 16px;
border: 1px solid var(--border-color);
box-shadow: 0 4px 15px rgba(15, 23, 42, 0.04);
display: inline-flex;
gap: 0.5rem;

flex-wrap: wrap;
}
.portal-tabs .nav-link {
border-radius: 11px;
font-weight: 700;
font-size: 0.9rem;
color: var(--text-muted);
padding: 0.65rem 1.25rem;
transition: all 0.2s ease;
}
.portal-tabs .nav-link:hover {
color: var(--brand-navy);
background: #f8fafc;
}
.portal-tabs .nav-link.active {
background: linear-gradient(135deg, var(--brand-navy), var(--brand-blue));
color: #ffffff;
box-shadow: 0 4px 12px rgba(29, 78, 216, 0.25);
}
.card {
background: var(--card-bg);
border: 1px solid rgba(226, 232, 240, 0.9);
border-radius: 18px;
box-shadow: 0 10px 30px -5px rgba(15, 23, 42, 0.06);
overflow: hidden;
}
.card-header-custom {
padding: 1.15rem 1.5rem;
border-bottom: 1px solid var(--border-color);
}
.card-header-register {
background: linear-gradient(135deg, var(--brand-navy), var(--brand-blue));
color: #ffffff;
}
.card-header-edit {
background: linear-gradient(135deg, #b45309, #f59e0b);
color: #ffffff;
}
.form-label {
font-size: 0.75rem;
font-weight: 700;
text-transform: uppercase;
letter-spacing: 0.5px;
color: var(--text-muted);
margin-bottom: 0.4rem;
}
.input-group-text {
background-color: #f8fafc;
border: 1.5px solid #cbd5e1;
border-right: none;
color: var(--brand-blue);
border-radius: 11px 0 0 11px;
padding: 0.6rem 0.9rem;
}
.form-control, .form-select {
border: 1.5px solid #cbd5e1;
border-radius: 0 11px 11px 0;

padding: 0.6rem 0.9rem;
font-size: 0.9rem;
font-weight: 500;
color: var(--text-main);
}
.form-control:focus, .form-select:focus {
border-color: var(--brand-blue);
box-shadow: 0 0 0 4px rgba(29, 78, 216, 0.12);
}
.btn {
border-radius: 11px;
font-weight: 600;
padding: 0.6rem 1.15rem;
font-size: 0.9rem;
transition: all 0.2s ease;
}
.btn-primary {
background: linear-gradient(135deg, var(--brand-blue), var(--brand-blue-dark));
border: none;
}
.btn-warning {
background: linear-gradient(135deg, #f59e0b, #d97706);
border: none;
color: #ffffff;
}
.table {
margin-bottom: 0;
vertical-align: middle;
}
.table thead th {
background-color: #f8fafc;
color: var(--text-muted);
font-weight: 700;
text-transform: uppercase;
font-size: 0.72rem;
letter-spacing: 0.7px;
padding: 0.95rem 1.2rem;
border-bottom: 1.5px solid var(--border-color);
white-space: nowrap;
}
.table tbody td {
padding: 0.95rem 1.2rem;
font-size: 0.88rem;
border-bottom: 1px solid #f1f5f9;
}
.reg-badge {
font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
font-size: 0.8rem;
font-weight: 700;
background-color: #f1f5f9;
color: var(--brand-navy);
padding: 0.3rem 0.6rem;
border-radius: 7px;
border: 1px solid #cbd5e1;
display: inline-block;
}
.level-badge {
font-weight: 800;

font-size: 0.75rem;
padding: 0.25rem 0.6rem;
border-radius: 6px;
background-color: var(--brand-navy);
color: #ffffff;
display: inline-block;
}
.trade-pill {
display: inline-flex;
align-items: center;
font-size: 0.75rem;
font-weight: 700;
padding: 0.3rem 0.75rem;
border-radius: 50px;
}
.sector-ict { background-color: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }
.sector-const { background-color: #fef3c7; color: #b45309; border: 1px solid #fde68a; }
.sector-agri { background-color: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
.cat-specific { background-color: #eef2ff; color: #4338ca; border: 1px solid #c7d2fe; }
.cat-general { background-color: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0; }
.cat-comp { background-color: #fff7ed; color: #c2410c; border: 1px solid #fed7aa; }
.btn-action {
width: 33px;
height: 33px;
padding: 0;
display: inline-flex;
align-items: center;
justify-content: center;
border-radius: 8px;
}
footer {
margin-top: auto;
background-color: #ffffff;
border-top: 1px solid var(--border-color);
font-size: 0.85rem;
color: var(--text-muted);
}
</style>
</head>
<body>
<nav class="navbar navbar-dark navbar-custom mb-4">
<div class="container">
<a class="navbar-brand d-flex align-items-center gap-3" href="index.php">
<div class="brand-icon-box">
<i class="bi bi-mortarboard-fill fs-4 text-white"></i>
</div>
<div>
<span class="fw-bold d-block lh-sm fs-5">Collegio Santo Antonio Maria Zaccaria TSS</span>
<small class="text-white-50" style="font-size: 0.8rem;">Student, Trade Level (L3-L5), Module &amp;

Teacher Portal</small>
</div>
</a>
<div class="d-flex flex-wrap gap-2 mt-2 mt-md-0">
<span class="stat-pill"><i class="bi bi-people-fill text-primary"></i> Students: <?=

(int)$totalStudents ?></span>

<span class="stat-pill"><i class="bi bi-journal-code text-success"></i> Modules: <?=

(int)$totalModules ?></span>

<span class="stat-pill"><i class="bi bi-person-workspace text-warning"></i> Teachers: <?=

(int)$totalTeachers ?></span>
</div>
</div>

</nav>
<div class="container pb-5">
<!-- MODULE NAVIGATION TABS -->
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
<div class="portal-tabs nav">
<a class="nav-link <?= $activeTab === 'students' ? 'active' : '' ?>" href="index.php?tab=students">
<i class="bi bi-people-fill me-1"></i> Students &amp; Levels (L3-L5)
</a>
<a class="nav-link <?= $activeTab === 'modules' ? 'active' : '' ?>" href="index.php?tab=modules">
<i class="bi bi-journals me-1"></i> Modules &amp; Teacher Assignment
</a>
<a class="nav-link <?= $activeTab === 'teachers' ? 'active' : '' ?>" href="index.php?tab=teachers">
<i class="bi bi-person-badge-fill me-1"></i> Teachers Directory
</a>
</div>
</div>
<!-- ALERTS -->
<?php if (isset($_GET['msg'])): ?>
<div class="alert alert-success alert-dismissible fade show shadow-sm d-flex align-items-center mb-4"
role="alert">

<i class="bi bi-check-circle-fill me-2 fs-5"></i>
<div><?= htmlspecialchars($_GET['msg']) ?></div>
<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>
<?php if ($error): ?>
<div class="alert alert-danger alert-dismissible fade show shadow-sm d-flex align-items-center mb-4"
role="alert">

<i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
<div><?= htmlspecialchars($error) ?></div>
<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>
<!-- TAB 1: STUDENTS MANAGEMENT -->
<?php if ($activeTab === 'students'): ?>
<div class="row g-4">
<div class="col-lg-4">
<div class="card">

<div class="card-header-custom <?= $editStudent ? 'card-header-edit' : 'card-header-
register' ?>">

<h6 class="mb-0 fw-bold">
<i class="bi <?= $editStudent ? 'bi-pencil-square' : 'bi-person-plus-fill' ?> me-2"></i>
<?= $editStudent ? 'Edit Student Record' : 'Register New Student' ?>
</h6>
</div>
<div class="card-body p-4">
<form method="POST" action="index.php?tab=students">
<input type="hidden" name="form_type" value="student">
<input type="hidden" name="active_tab" value="students">
<input type="hidden" name="id" value="<?= htmlspecialchars($editStudent['id'] ?? '') ?>">
<div class="mb-3">
<label class="form-label">Registration Number</label>
<div class="input-group">
<span class="input-group-text"><i class="bi bi-hash"></i></span>

<input type="text" name="reg_number" class="form-control" placeholder="CSAMZ-
2026-06" value="<?= htmlspecialchars($editStudent['reg_number'] ?? '') ?>" required>

</div>
</div>
<div class="mb-3">
<label class="form-label">Full Name</label>

<div class="input-group">
<span class="input-group-text"><i class="bi bi-person"></i></span>
<input type="text" name="full_name" class="form-control" placeholder="Enter
student full name" value="<?= htmlspecialchars($editStudent['full_name'] ?? '') ?>" required>

</div>
</div>
<div class="mb-3">
<label class="form-label">Email Address</label>
<div class="input-group">
<span class="input-group-text"><i class="bi bi-envelope"></i></span>
<input type="email" name="email" class="form-control"

placeholder="student@csamz.edu.rw" value="<?= htmlspecialchars($editStudent['email'] ?? '') ?>" required>

</div>
</div>
<div class="mb-3">
<label class="form-label">Sector &amp; Trade</label>
<div class="input-group">
<span class="input-group-text"><i class="bi bi-diagram-3"></i></span>
<select name="trade" class="form-select" required>
<option value="">-- Select Sector &amp; Trade --</option>
<?php
$selTrade = $editStudent['trade'] ?? '';
foreach ($sectorTrades as $sectorName => $trades):
?>
<optgroup label="Sector: <?= htmlspecialchars($sectorName) ?>">
<?php foreach ($trades as $t): ?>
<option value="<?= htmlspecialchars($t) ?>" <?= ($selTrade ===

$t) ? 'selected' : '' ?>>

<?= htmlspecialchars($t) ?>
</option>
<?php endforeach; ?>
</optgroup>
<?php endforeach; ?>
</select>
</div>
</div>
<div class="mb-4">
<label class="form-label">Trade Level (L3, L4, L5)</label>
<div class="input-group">
<span class="input-group-text"><i class="bi bi-layers"></i></span>
<select name="level" class="form-select" required>
<option value="">-- Select Level --</option>
<?php
$selLevel = $editStudent['level'] ?? '';
foreach ($levels as $lvl):
?>
<option value="<?= $lvl ?>" <?= ($selLevel === $lvl) ? 'selected' :

'' ?>>

Level <?= substr($lvl, 1) ?> (<?= $lvl ?>)
</option>
<?php endforeach; ?>
</select>
</div>
</div>
<div class="d-grid gap-2">

<button type="submit" class="btn <?= $editStudent ? 'btn-warning' : 'btn-
primary' ?>">

<i class="bi <?= $editStudent ? 'bi-check2-circle' : 'bi-save' ?> me-1"></i>
<?= $editStudent ? 'Update Student' : 'Save Student' ?>
</button>
<?php if ($editStudent): ?>
<a href="index.php?tab=students" class="btn btn-outline-secondary">Cancel

Edit</a>

<?php endif; ?>
</div>
</form>
</div>
</div>
</div>
<div class="col-lg-8">
<div class="card">
<div class="card-header-custom bg-white d-flex flex-column flex-md-row justify-content-between

align-items-md-center gap-2">

<h6 class="mb-0 fw-bold">
<i class="bi bi-people text-primary me-2"></i>Enrolled Students &amp; Level Curriculum
</h6>
<form method="GET" action="index.php" class="d-flex gap-2">
<input type="hidden" name="tab" value="students">
<select name="filter_level" class="form-select form-select-sm" style="border-radius:

10px; width: 110px;">

<option value="">All Levels</option>
<?php foreach ($levels as $lvl): ?>
<option value="<?= $lvl ?>" <?= ($filterLevel === $lvl) ? 'selected' : '' ?>><?=

$lvl ?></option>

<?php endforeach; ?>
</select>

<input type="text" name="search" class="form-control form-control-sm" style="border-
radius: 10px;" placeholder="Search student or trade..." value="<?= htmlspecialchars($search) ?>">

<button type="submit" class="btn btn-primary btn-sm px-3"><i class="bi bi-
search"></i></button>

<?php if ($search !== '' || $filterLevel !== ''): ?>
<a href="index.php?tab=students" class="btn btn-outline-secondary btn-sm"><i

class="bi bi-x-lg"></i></a>

<?php endif; ?>
</form>
</div>
<div class="table-responsive">
<table class="table table-hover">
<thead>
<tr>
<th>Reg # / Level</th>
<th>Student Details</th>
<th>Sector &amp; Trade</th>
<th>Learning Modules &amp; Teachers</th>
<th class="text-end">Actions</th>
</tr>
</thead>
<tbody>
<?php if (count($students) > 0): ?>
<?php foreach ($students as $student): ?>
<?php
$sector = $student['sector'];
$badgeClass = 'sector-ict';

if ($sector === 'Construction and Building Services') $badgeClass = 'sector-
const';

elseif ($sector === 'Agriculture and Food Processing') $badgeClass = 'sector-
agri';

$currKey = $student['trade'] . '|' . $student['level'];
$studentMods = $curriculumMap[$currKey] ?? [];
?>
<tr>
<td>
<div class="reg-badge mb-1"><?=

htmlspecialchars($student['reg_number']) ?></div>

<div><span class="level-badge"><?=

htmlspecialchars($student['level']) ?></span></div>

</td>
<td>
<div class="fw-bold text-dark"><?=

htmlspecialchars($student['full_name']) ?></div>

<small class="text-muted"><?=

htmlspecialchars($student['email']) ?></small>
</td>
<td>
<span class="trade-pill <?= $badgeClass ?>"><?=

htmlspecialchars($student['trade']) ?></span>

<div class="small text-muted mt-1"><?=

htmlspecialchars($sector) ?></div>
</td>
<td>
<?php if (count($studentMods) > 0): ?>
<div class="d-flex flex-column gap-1">
<?php foreach ($studentMods as $sm): ?>
<div class="small bg-light px-2 py-1 rounded border">
<span class="fw-bold text-dark"><?=

htmlspecialchars($sm['module_code']) ?>:</span>

<?= htmlspecialchars($sm['module_name']) ?>
<span class="badge bg-secondary ms-1"><?=

htmlspecialchars(str_replace(' Module', '', $sm['category'])) ?></span>

<div class="text-primary" style="font-size:

0.74rem;">

<i class="bi bi-person-check-fill"></i>
Teacher: <?=

htmlspecialchars($sm['teacher_name'] ?? 'Unassigned') ?>
</div>
</div>
<?php endforeach; ?>
</div>
<?php else: ?>
<span class="small text-muted fst-italic">No modules added for

<?= htmlspecialchars($student['trade']) ?> (<?= htmlspecialchars($student['level']) ?>) yet.</span>

<?php endif; ?>
</td>
<td class="text-end text-nowrap">
<a href="index.php?tab=students&edit_student=<?=
(int)$student['id'] ?>" class="btn btn-sm btn-outline-primary btn-action me-1" title="Edit">

<i class="bi bi-pencil-fill"></i>
</a>
<a href="index.php?tab=students&delete_student=<?=
(int)$student['id'] ?>" class="btn btn-sm btn-outline-danger btn-action" title="Delete" onclick="return
confirm('Delete this student record?');">

<i class="bi bi-trash-fill"></i>
</a>
</td>
</tr>
<?php endforeach; ?>
<?php else: ?>
<tr><td colspan="5" class="text-center py-5 text-muted">No student records

found.</td></tr>

<?php endif; ?>
</tbody>
</table>
</div>
</div>
</div>
</div>
<!-- TAB 2: MODULES & TEACHER ASSIGNMENT -->
<?php elseif ($activeTab === 'modules'): ?>
<div class="row g-4">
<div class="col-lg-4">
<div class="card">
<div class="card-header-custom <?= $editModule ? 'card-header-edit' : 'card-header-register' ?>">

<h6 class="mb-0 fw-bold">
<i class="bi <?= $editModule ? 'bi-pencil-square' : 'bi-journal-plus' ?> me-2"></i>
<?= $editModule ? 'Edit Module & Teacher' : 'Add Module & Assign Teacher' ?>
</h6>
</div>
<div class="card-body p-4">
<form method="POST" action="index.php?tab=modules">
<input type="hidden" name="form_type" value="module">
<input type="hidden" name="active_tab" value="modules">
<input type="hidden" name="id" value="<?= htmlspecialchars($editModule['id'] ?? '') ?>">
<div class="mb-3">
<label class="form-label">Module Code</label>
<div class="input-group">
<span class="input-group-text"><i class="bi bi-upc"></i></span>
<input type="text" name="module_code" class="form-control" placeholder="e.g.,

SWD-L4-04" value="<?= htmlspecialchars($editModule['module_code'] ?? '') ?>" required>

</div>
</div>
<div class="mb-3">
<label class="form-label">Module Title</label>
<div class="input-group">
<span class="input-group-text"><i class="bi bi-book"></i></span>
<input type="text" name="module_name" class="form-control" placeholder="e.g.,
Database Design & SQL" value="<?= htmlspecialchars($editModule['module_name'] ?? '') ?>" required>

</div>
</div>
<div class="mb-3">
<label class="form-label">Module Category</label>
<div class="input-group">
<span class="input-group-text"><i class="bi bi-tags"></i></span>
<select name="category" class="form-select" required>
<option value="">-- Select Category --</option>
<?php
$selCat = $editModule['category'] ?? '';
foreach ($moduleCategories as $cat):
?>
<option value="<?= htmlspecialchars($cat) ?>" <?= ($selCat === $cat) ?

'selected' : '' ?>>

<?= htmlspecialchars($cat) ?>
</option>
<?php endforeach; ?>
</select>
</div>
</div>
<div class="mb-3">
<label class="form-label">Trade</label>
<div class="input-group">
<span class="input-group-text"><i class="bi bi-diagram-3"></i></span>
<select name="trade" class="form-select" required>
<option value="">-- Select Trade --</option>
<?php
$selModTrade = $editModule['trade'] ?? '';
foreach ($sectorTrades as $sectorName => $trades):
?>
<optgroup label="Sector: <?= htmlspecialchars($sectorName) ?>">
<?php foreach ($trades as $t): ?>
<option value="<?= htmlspecialchars($t) ?>" <?= ($selModTrade ===

$t) ? 'selected' : '' ?>>

<?= htmlspecialchars($t) ?>
</option>
<?php endforeach; ?>
</optgroup>
<?php endforeach; ?>

</select>
</div>
</div>
<div class="mb-3">
<label class="form-label">Level (L3, L4, L5)</label>
<div class="input-group">
<span class="input-group-text"><i class="bi bi-layers"></i></span>
<select name="level" class="form-select" required>
<option value="">-- Select Level --</option>
<?php
$selModLevel = $editModule['level'] ?? '';
foreach ($levels as $lvl):
?>
<option value="<?= $lvl ?>" <?= ($selModLevel === $lvl) ? 'selected' :

'' ?>>

Level <?= substr($lvl, 1) ?> (<?= $lvl ?>)
</option>
<?php endforeach; ?>
</select>
</div>
</div>
<div class="mb-4">
<label class="form-label">Assign Teacher</label>
<div class="input-group">
<span class="input-group-text"><i class="bi bi-person-workspace"></i></span>
<select name="teacher_id" class="form-select">
<option value="">-- Select Assigned Teacher --</option>
<?php
$selTeacherId = $editModule['teacher_id'] ?? '';
foreach ($teachers as $tch):
?>
<option value="<?= (int)$tch['id'] ?>" <?= ((string)$selTeacherId ===

(string)$tch['id']) ? 'selected' : '' ?>>

<?= htmlspecialchars($tch['full_name']) ?> (<?=

htmlspecialchars($tch['staff_code']) ?>)
</option>
<?php endforeach; ?>
</select>
</div>
</div>
<div class="d-grid gap-2">
<button type="submit" class="btn <?= $editModule ? 'btn-warning' : 'btn-primary' ?>">
<i class="bi bi-save me-1"></i>
<?= $editModule ? 'Update Module' : 'Save Module' ?>
</button>
<?php if ($editModule): ?>
<a href="index.php?tab=modules" class="btn btn-outline-secondary">Cancel Edit</a>
<?php endif; ?>
</div>
</form>
</div>
</div>
</div>
<div class="col-lg-8">
<div class="card">
<div class="card-header-custom bg-white d-flex flex-column flex-md-row justify-content-between

align-items-md-center gap-2">

<h6 class="mb-0 fw-bold">
<i class="bi bi-journals text-primary me-2"></i>Modules Catalog by Trade, Level &amp;

Category

</h6>
<form method="GET" action="index.php" class="d-flex gap-2">

<input type="hidden" name="tab" value="modules">
<select name="filter_level" class="form-select form-select-sm" style="border-radius:

10px; width: 110px;">

<option value="">All Levels</option>
<?php foreach ($levels as $lvl): ?>
<option value="<?= $lvl ?>" <?= ($filterLevel === $lvl) ? 'selected' : '' ?>><?=

$lvl ?></option>

<?php endforeach; ?>
</select>

<input type="text" name="search" class="form-control form-control-sm" style="border-
radius: 10px;" placeholder="Search module, category, teacher..." value="<?= htmlspecialchars($search) ?>">

<button type="submit" class="btn btn-primary btn-sm px-3"><i class="bi bi-
search"></i></button>

<?php if ($search !== '' || $filterLevel !== ''): ?>
<a href="index.php?tab=modules" class="btn btn-outline-secondary btn-sm"><i class="bi

bi-x-lg"></i></a>

<?php endif; ?>
</form>
</div>
<div class="table-responsive">
<table class="table table-hover">
<thead>
<tr>
<th>Code &amp; Level</th>
<th>Module &amp; Category</th>
<th>Trade &amp; Sector</th>
<th>Assigned Teacher</th>
<th class="text-end">Actions</th>
</tr>
</thead>
<tbody>
<?php if (count($modules) > 0): ?>
<?php foreach ($modules as $mod): ?>
<?php
$catClass = 'cat-specific';
if ($mod['category'] === 'General Module') $catClass = 'cat-general';
elseif ($mod['category'] === 'Complementary Module') $catClass = 'cat-comp';
?>
<tr>
<td>
<div class="reg-badge mb-1"><?=

htmlspecialchars($mod['module_code']) ?></div>

<div><span class="level-badge"><?=

htmlspecialchars($mod['level']) ?></span></div>
</td>
<td>
<div class="fw-bold text-dark"><?=

htmlspecialchars($mod['module_name']) ?></div>

<span class="trade-pill <?= $catClass ?> mt-1"><?=

htmlspecialchars($mod['category']) ?></span>
</td>
<td>
<div class="fw-semibold text-dark"><?=

htmlspecialchars($mod['trade']) ?></div>

<small class="text-muted"><?=

htmlspecialchars($mod['sector']) ?></small>
</td>
<td>
<?php if (!empty($mod['teacher_name'])): ?>
<div class="fw-bold text-primary">
<i class="bi bi-person-badge me-1"></i><?=

htmlspecialchars($mod['teacher_name']) ?>
</div>
<small class="text-muted"><?=

htmlspecialchars($mod['teacher_code']) ?></small>

<?php else: ?>

<span class="badge bg-warning text-dark">Unassigned</span>
<?php endif; ?>
</td>
<td class="text-end text-nowrap">
<a href="index.php?tab=modules&edit_module=<?= (int)$mod['id'] ?>"

class="btn btn-sm btn-outline-primary btn-action me-1" title="Edit Module">
<i class="bi bi-pencil-fill"></i>
</a>
<a href="index.php?tab=modules&delete_module=<?= (int)$mod['id'] ?>"
class="btn btn-sm btn-outline-danger btn-action" title="Delete Module" onclick="return confirm('Delete this
module?');">

<i class="bi bi-trash-fill"></i>
</a>
</td>
</tr>
<?php endforeach; ?>
<?php else: ?>
<tr><td colspan="5" class="text-center py-5 text-muted">No modules

found.</td></tr>

<?php endif; ?>
</tbody>
</table>
</div>
</div>
</div>
</div>
<!-- TAB 3: TEACHERS DIRECTORY -->
<?php elseif ($activeTab === 'teachers'): ?>
<div class="row g-4">
<div class="col-lg-4">
<div class="card">

<div class="card-header-custom <?= $editTeacher ? 'card-header-edit' : 'card-header-
register' ?>">

<h6 class="mb-0 fw-bold">
<i class="bi <?= $editTeacher ? 'bi-pencil-square' : 'bi-person-plus-fill' ?> me-2"></i>
<?= $editTeacher ? 'Edit Teacher Profile' : 'Register New Teacher' ?>
</h6>
</div>
<div class="card-body p-4">
<form method="POST" action="index.php?tab=teachers">
<input type="hidden" name="form_type" value="teacher">
<input type="hidden" name="active_tab" value="teachers">
<input type="hidden" name="id" value="<?= htmlspecialchars($editTeacher['id'] ?? '') ?>">
<div class="mb-3">
<label class="form-label">Staff Code</label>
<div class="input-group">
<span class="input-group-text"><i class="bi bi-hash"></i></span>
<input type="text" name="staff_code" class="form-control" placeholder="TCH-005"

value="<?= htmlspecialchars($editTeacher['staff_code'] ?? '') ?>" required>

</div>
</div>
<div class="mb-3">
<label class="form-label">Full Name</label>
<div class="input-group">
<span class="input-group-text"><i class="bi bi-person"></i></span>
<input type="text" name="full_name" class="form-control" placeholder="Enter
teacher full name" value="<?= htmlspecialchars($editTeacher['full_name'] ?? '') ?>" required>

</div>
</div>
<div class="mb-3">
<label class="form-label">Email Address</label>
<div class="input-group">
<span class="input-group-text"><i class="bi bi-envelope"></i></span>

<input type="email" name="email" class="form-control"

placeholder="teacher@csamz.edu.rw" value="<?= htmlspecialchars($editTeacher['email'] ?? '') ?>" required>

</div>
</div>
<div class="mb-3">
<label class="form-label">Phone Number</label>
<div class="input-group">
<span class="input-group-text"><i class="bi bi-telephone"></i></span>
<input type="text" name="phone" class="form-control" placeholder="0788..."

value="<?= htmlspecialchars($editTeacher['phone'] ?? '') ?>">

</div>
</div>
<div class="mb-4">
<label class="form-label">Qualification / Specialization</label>
<div class="input-group">
<span class="input-group-text"><i class="bi bi-award"></i></span>
<input type="text" name="qualification" class="form-control" placeholder="e.g.,
BSc. Civil Engineering" value="<?= htmlspecialchars($editTeacher['qualification'] ?? '') ?>">

</div>
</div>
<div class="d-grid gap-2">

<button type="submit" class="btn <?= $editTeacher ? 'btn-warning' : 'btn-
primary' ?>">

<i class="bi bi-save me-1"></i>
<?= $editTeacher ? 'Update Teacher' : 'Save Teacher' ?>
</button>
<?php if ($editTeacher): ?>
<a href="index.php?tab=teachers" class="btn btn-outline-secondary">Cancel

Edit</a>

<?php endif; ?>
</div>
</form>
</div>
</div>
</div>
<div class="col-lg-8">
<div class="card">
<div class="card-header-custom bg-white">
<h6 class="mb-0 fw-bold">
<i class="bi bi-person-workspace text-primary me-2"></i>Teaching Staff &amp; Module Load
</h6>
</div>
<div class="table-responsive">
<table class="table table-hover">
<thead>
<tr>
<th>Staff Code</th>
<th>Teacher Details</th>
<th>Qualification</th>
<th>Assigned Modules</th>
<th class="text-end">Actions</th>
</tr>
</thead>
<tbody>
<?php if (count($teachers) > 0): ?>
<?php foreach ($teachers as $tch): ?>
<tr>
<td><span class="reg-badge"><?=

htmlspecialchars($tch['staff_code']) ?></span></td>
<td>
<div class="fw-bold text-dark"><?=

htmlspecialchars($tch['full_name']) ?></div>

<small class="text-muted"><?= htmlspecialchars($tch['email']) ?> <?=

$tch['phone'] ? ' | ' . htmlspecialchars($tch['phone']) : '' ?></small>

</td>
<td><?= htmlspecialchars($tch['qualification']) ?></td>
<td>
<span class="badge bg-primary rounded-pill px-3 py-2">
<?= (int)$tch['assigned_count'] ?> Module(s)
</span>
</td>
<td class="text-end text-nowrap">
<a href="index.php?tab=teachers&edit_teacher=<?= (int)$tch['id'] ?>"

class="btn btn-sm btn-outline-primary btn-action me-1" title="Edit Teacher">
<i class="bi bi-pencil-fill"></i>
</a>
<a href="index.php?tab=teachers&delete_teacher=<?=

(int)$tch['id'] ?>" class="btn btn-sm btn-outline-danger btn-action" title="Delete Teacher" onclick="return
confirm('Delete this teacher? Their modules will remain unassigned.');">
<i class="bi bi-trash-fill"></i>
</a>
</td>
</tr>
<?php endforeach; ?>
<?php else: ?>
<tr><td colspan="5" class="text-center py-5 text-muted">No teachers registered

yet.</td></tr>

<?php endif; ?>
</tbody>
</table>
</div>
</div>
</div>
</div>
<?php endif; ?>
</div>
<footer class="py-3 text-center">
<div class="container">
&copy; <?= date('Y') ?> <strong>Collegio Santo Antonio Maria Zaccaria TSS</strong> &mdash; Academic &amp;
Student Management System
</div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>