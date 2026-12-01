<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = 'Placement Records';
$departments = $pdo->query("SELECT DISTINCT department FROM students ORDER BY department")->fetchAll(PDO::FETCH_COLUMN);
$records = $pdo->query("
 SELECT p.id, p.student_id, s.student_name, s.department, s.roll_number, p.company_name, p.role_title,
        p.package_lpa, p.status, p.academic_year
 FROM placements p JOIN students s ON s.id=p.student_id
 ORDER BY p.created_at DESC
")->fetchAll();
$students = $pdo->query("SELECT id, student_name, roll_number FROM students ORDER BY student_name")->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<section class="welcome-row"><div><h1>Placement records</h1><p>Manage student recruitment outcomes and package information.</p></div><button class="button button-primary" onclick="document.getElementById('recordModal').showModal()">＋ Add placement</button></section>
<?php if (isset($_GET['saved'])): ?><div class="alert success">Placement record saved successfully.</div><?php endif; ?>
<?php if (isset($_GET['deleted'])): ?><div class="alert success">Placement record deleted.</div><?php endif; ?>
<section class="panel records-panel">
 <div class="records-toolbar"><div><h2>All records</h2><p><?= count($records) ?> records in the dataset</p></div><input id="recordSearch" class="search-input" type="search" placeholder="Search student, company or role..."></div>
 <div class="table-scroll"><table id="recordsTable"><thead><tr><th>STUDENT</th><th>ROLL NO.</th><th>DEPARTMENT</th><th>COMPANY</th><th>ROLE</th><th>PACKAGE</th><th>STATUS</th><th>YEAR</th><th>ACTION</th></tr></thead><tbody>
 <?php foreach ($records as $r): ?><tr>
 <td class="student-cell"><?= htmlspecialchars($r['student_name']) ?></td><td><?= htmlspecialchars($r['roll_number']) ?></td><td><?= htmlspecialchars($r['department']) ?></td><td><?= htmlspecialchars($r['company_name']) ?></td><td><?= htmlspecialchars($r['role_title']) ?></td><td><?= number_format((float)$r['package_lpa'],2) ?> LPA</td>
 <td><span class="status-pill <?= $r['status']==='Placed'?'placed':'pending' ?>"><?= htmlspecialchars($r['status']) ?></span></td><td><?= htmlspecialchars($r['academic_year']) ?></td>
 <td><div class="action-group"><button class="icon-button" title="Edit" onclick='editRecord(<?= json_encode($r, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_AMP|JSON_HEX_QUOT) ?>)'>✎</button><form method="post" action="delete_record.php" onsubmit="return confirm('Delete this placement record?')"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="icon-button danger" title="Delete">×</button></form></div></td>
 </tr><?php endforeach; ?>
 <?php if (!$records): ?><tr><td colspan="9" class="empty-state">No records available.</td></tr><?php endif; ?>
 </tbody></table></div>
</section>

<dialog id="recordModal" class="modal"><form method="post" action="save_record.php" class="modal-form">
 <div class="modal-heading"><div><h2 id="modalTitle">Add placement record</h2><p>Enter the recruitment outcome below.</p></div><button type="button" class="close-button" onclick="document.getElementById('recordModal').close()">×</button></div>
 <input type="hidden" name="id" id="recordId">
 <label>Student<select name="student_id" id="studentId" required><option value="">Select student</option><?php foreach ($students as $s): ?><option value="<?= (int)$s['id'] ?>"><?= htmlspecialchars($s['student_name'] . ' (' . $s['roll_number'] . ')') ?></option><?php endforeach; ?></select></label>
 <div class="form-two"><label>Company<input name="company_name" id="companyName" maxlength="120" required></label><label>Job role<input name="role_title" id="roleTitle" maxlength="120" required></label></div>
 <div class="form-two"><label>Package (LPA)<input type="number" name="package_lpa" id="packageLpa" min="0" max="1000" step="0.01" value="0" required></label><label>Academic year<input name="academic_year" id="academicYear" placeholder="2026-27" pattern="[0-9]{4}-[0-9]{2}" required></label></div>
 <label>Status<select name="status" id="recordStatus"><option>Placed</option><option>In Progress</option><option>Not Placed</option></select></label>
 <div class="modal-actions"><button type="button" class="button button-ghost" onclick="document.getElementById('recordModal').close()">Cancel</button><button class="button button-primary" type="submit">Save record</button></div>
 </form></dialog>
<?php require __DIR__ . '/includes/footer.php'; ?>
