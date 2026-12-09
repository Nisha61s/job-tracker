<?php
require __DIR__ . '/config/db.php';
require __DIR__ . '/includes/auth.php';
require_login();

$pageTitle = 'Applications';

$extraHead = '<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">';
$extraScripts = '<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="assets/js/applications.js"></script>';

require __DIR__ . '/includes/header.php';
?>

<h1>My Applications</h1>

<section class="panel">
    <h2 id="formTitle">Add application</h2>
    <p class="alert" id="formMessage" hidden></p>

    <form id="applicationForm" class="form-grid" novalidate>
                <?= csrf_field() ?>
        <div>
            <label for="company">Company *</label>
            <input type="text" id="company" name="company" required>
        </div>
        <div>
            <label for="job_title">Job title *</label>
            <input type="text" id="job_title" name="job_title" required>
        </div>
        <div>
            <label for="location">Location</label>
            <input type="hidden" id="app_id" name="id" value="">
            <input type="text" id="location" name="location">
        </div>
        <div>
            <label for="job_url">Job URL</label>
            <input type="url" id="job_url" name="job_url" placeholder="https://...">
        </div>
        <div>
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="applied">Applied</option>
                <option value="interview">Interview</option>
                <option value="offer">Offer</option>
                <option value="rejected">Rejected</option>
            </select>
        </div>
        <div>
            <label for="applied_on">Applied on *</label>
            <input type="date" id="applied_on" name="applied_on" required>
        </div>
        <div class="full-width">
            <label for="notes">Notes</label>
            <textarea id="notes" name="notes" rows="2"></textarea>
        </div>
                <div class="full-width">
            <button type="submit" id="submitBtn">Add application</button>
            <button type="button" id="cancelEdit" class="btn-secondary" hidden>Cancel edit</button>
        </div>
    </form>
</section>

<section class="panel">
    <div class="table-wrap">
        <table id="applicationsTable" class="display" style="width:100%">
            <thead>
                <tr>
                    <th>Company</th>
                    <th>Job title</th>
                    <th>Location</th>
                    <th>Status</th>
                    <th>Applied on</th>
                    <th>Notes</th>
                    <th>Actions</th>
                </tr>
            </thead>
        </table>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>