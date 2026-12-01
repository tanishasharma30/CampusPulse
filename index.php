<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = 'Overview';

$stats = $pdo->query("
    SELECT
      (SELECT COUNT(*) FROM students) AS total_students,
      (SELECT COUNT(*) FROM placements WHERE status = 'Placed') AS placed_students,
      (SELECT COUNT(DISTINCT company_name) FROM placements WHERE status = 'Placed') AS companies,
      (SELECT ROUND(AVG(package_lpa), 2) FROM placements WHERE status = 'Placed') AS avg_package,
      (SELECT MAX(package_lpa) FROM placements WHERE status = 'Placed') AS highest_package
")->fetch();

$total = (int)$stats['total_students'];
$placed = (int)$stats['placed_students'];
$rate = $total ? round(($placed / $total) * 100, 1) : 0;

$deptRows = $pdo->query("
    SELECT s.department,
           COUNT(DISTINCT s.id) AS total,
           COUNT(DISTINCT CASE WHEN p.status='Placed' THEN s.id END) AS placed
    FROM students s
    LEFT JOIN placements p ON p.student_id=s.id
    GROUP BY s.department ORDER BY s.department
")->fetchAll();

$companyRows = $pdo->query("
    SELECT company_name, COUNT(*) AS hires
    FROM placements WHERE status='Placed'
    GROUP BY company_name ORDER BY hires DESC, company_name LIMIT 6
")->fetchAll();

$yearRows = $pdo->query("
    SELECT academic_year,
           COUNT(DISTINCT student_id) AS placed
    FROM placements WHERE status='Placed'
    GROUP BY academic_year ORDER BY academic_year
")->fetchAll();

$recent = $pdo->query("
    SELECT s.student_name, s.department, p.company_name, p.role_title, p.package_lpa, p.academic_year
    FROM placements p JOIN students s ON s.id=p.student_id
    WHERE p.status='Placed'
    ORDER BY p.created_at DESC LIMIT 6
")->fetchAll();

require __DIR__ . '/includes/header.php';
?>
<section class="welcome-row">
    <div><h1>Placement overview</h1><p>Here's what's happening across your campus recruitment cycle.</p></div>
    <a class="button button-primary" href="records.php">＋ Manage records</a>
</section>

<section class="filter-strip">
    <div><span class="filter-label">REPORTING PERIOD</span><strong>All academic years</strong></div>
    <div class="filter-meta">Last updated <?= date('d M Y') ?></div>
</section>

<section class="stats-grid">
    <article class="stat-card"><div class="stat-top"><span>Total students</span><span class="stat-icon lavender">♙</span></div><div class="stat-value"><?= number_format($total) ?></div><div class="stat-foot">Students in the demo dataset</div></article>
    <article class="stat-card"><div class="stat-top"><span>Students placed</span><span class="stat-icon mint">✓</span></div><div class="stat-value"><?= number_format($placed) ?></div><div class="stat-foot"><span class="positive"><?= $rate ?>%</span> placement rate</div></article>
    <article class="stat-card"><div class="stat-top"><span>Hiring companies</span><span class="stat-icon peach">▣</span></div><div class="stat-value"><?= number_format((int)$stats['companies']) ?></div><div class="stat-foot">Unique recruiting organizations</div></article>
    <article class="stat-card"><div class="stat-top"><span>Average package</span><span class="stat-icon blue">₹</span></div><div class="stat-value"><?= $stats['avg_package'] !== null ? number_format((float)$stats['avg_package'], 2) : '0.00' ?><small> LPA</small></div><div class="stat-foot">Highest: <?= $stats['highest_package'] !== null ? number_format((float)$stats['highest_package'], 2) : '—' ?> LPA</div></article>
</section>

<section class="charts-grid">
    <article class="panel chart-panel"><div class="panel-heading"><div><h2>Department performance</h2><p>Placed students compared with total students</p></div><span class="panel-tag">BY DEPARTMENT</span></div><div class="chart-wrap"><canvas id="departmentChart"></canvas></div></article>
    <article class="panel chart-panel"><div class="panel-heading"><div><h2>Top hiring companies</h2><p>Number of students recruited</p></div><span class="panel-tag">TOP 6</span></div><div class="chart-wrap"><canvas id="companyChart"></canvas></div></article>
</section>

<section class="lower-grid">
    <article class="panel chart-panel"><div class="panel-heading"><div><h2>Placement trend</h2><p>Recruitment outcomes by academic year</p></div></div><div class="chart-wrap trend-wrap"><canvas id="trendChart"></canvas></div></article>
    <article class="panel"><div class="panel-heading"><div><h2>Placement snapshot</h2><p>Current dataset summary</p></div></div>
        <div class="snapshot-number"><?= $rate ?>%</div><div class="progress-track"><div class="progress-fill" style="width:<?= min(100, $rate) ?>%"></div></div>
        <div class="snapshot-row"><span>Placed</span><strong><?= $placed ?></strong></div>
        <div class="snapshot-row"><span>Not placed / seeking</span><strong><?= max(0, $total - $placed) ?></strong></div>
        <div class="snapshot-row"><span>Average package</span><strong><?= $stats['avg_package'] !== null ? number_format((float)$stats['avg_package'], 2) . ' LPA' : '—' ?></strong></div>
    </article>
</section>

<section class="panel recent-panel"><div class="panel-heading"><div><h2>Recent placements</h2><p>A quick look at recorded recruitment outcomes</p></div><a class="text-link" href="records.php">View all records →</a></div>
<div class="table-scroll"><table><thead><tr><th>STUDENT</th><th>DEPARTMENT</th><th>COMPANY</th><th>ROLE</th><th>PACKAGE</th><th>YEAR</th></tr></thead><tbody>
<?php foreach ($recent as $row): ?><tr><td class="student-cell"><?= htmlspecialchars($row['student_name']) ?></td><td><?= htmlspecialchars($row['department']) ?></td><td><?= htmlspecialchars($row['company_name']) ?></td><td><?= htmlspecialchars($row['role_title']) ?></td><td class="package-cell"><?= number_format((float)$row['package_lpa'], 2) ?> LPA</td><td><?= htmlspecialchars($row['academic_year']) ?></td></tr><?php endforeach; ?>
<?php if (!$recent): ?><tr><td colspan="6" class="empty-state">No placement records found. Add your first record.</td></tr><?php endif; ?>
</tbody></table></div></section>

<script>
window.campusPulseData = {
 departments: <?= json_encode($deptRows, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_AMP|JSON_HEX_QUOT) ?>,
 companies: <?= json_encode($companyRows, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_AMP|JSON_HEX_QUOT) ?>,
 years: <?= json_encode($yearRows, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_AMP|JSON_HEX_QUOT) ?>
};
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
