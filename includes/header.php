<?php
$pageTitle = $pageTitle ?? 'CampusPulse';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> | CampusPulse</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <a class="brand" href="index.php"><span class="brand-mark">C</span><span>Campus<span class="brand-light">Pulse</span></span></a>
        <div class="side-label">WORKSPACE</div>
        <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : '' ?>" href="index.php"><span>▦</span> Overview</a>
        <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'records.php' ? 'active' : '' ?>" href="records.php"><span>▤</span> Placement Records</a>
        <div class="sidebar-note"><div class="note-icon">✦</div><strong>Placement insights</strong><p>Turn recruitment data into meaningful campus outcomes.</p></div>
        <!-- <div class="sidebar-bottom"><span class="status-dot"></span> Demo environment</div> -->
    </aside>
    <main class="main-content">
        <header class="topbar">
            <div><div class="eyebrow">CAMPUS PLACEMENT INTELLIGENCE</div><div class="topbar-title"><?= htmlspecialchars($pageTitle) ?></div></div>
            <div class="topbar-right"><span class="live-dot"></span><span>Academic year <?= date('Y') - 1 ?>–<?= date('Y') ?></span><div class="avatar">CP</div></div>
        </header>
