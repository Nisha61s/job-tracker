<?php
require __DIR__ . '/config/db.php';
require __DIR__ . '/includes/auth.php';
require_login();

$pageTitle = 'Dashboard';

$extraScripts = '<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script src="assets/js/dashboard.js"></script>';

require __DIR__ . '/includes/header.php';
?>

<h1>Welcome, <?= e($_SESSION['full_name']) ?></h1>

<p class="alert alert-error" id="dashError" hidden>Could not load your statistics. Please refresh the page.</p>

<section class="stats">
    <div class="stat-card">
        <span class="stat-number" id="statTotal">0</span>
        <span class="stat-label">Total applications</span>
    </div>
    <div class="stat-card">
        <span class="stat-number" id="statResponse">0%</span>
        <span class="stat-label">Response rate</span>
    </div>
    <div class="stat-card">
        <span class="stat-number" id="statInterview">0</span>
        <span class="stat-label">Interviews</span>
    </div>
    <div class="stat-card">
        <span class="stat-number" id="statOffer">0</span>
        <span class="stat-label">Offers</span>
    </div>
</section>

<section class="charts">
    <div class="panel">
        <h2>Status breakdown</h2>
        <div class="chart-box"><canvas id="statusChart"></canvas></div>
    </div>
    <div class="panel">
        <h2>Applications per week</h2>
        <div class="chart-box"><canvas id="weeklyChart"></canvas></div>
    </div>
</section>

<p><a href="applications.php">Go to my applications &rarr;</a></p>

<?php require __DIR__ . '/includes/footer.php'; ?>