<?php
require_once 'db_connect.php';

// Fetch Statistics
$reg_stmt = $pdo->query("SELECT COUNT(*) FROM students");
$reg_count = $reg_stmt->fetchColumn();

$active_stmt = $pdo->query("SELECT COUNT(*) FROM sitin_records WHERE status='Active'");
$active_count = $active_stmt->fetchColumn();

$total_stmt = $pdo->query("SELECT COUNT(*) FROM sitin_records");
$total_count = $total_stmt->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="edit_profile.css">
    <title>Admin Dashboard - UC CCS</title>
</head>
<body class="dashboard-container edit-page-container">
    <aside class="sticky-panel">
        <div class="info-panel">
            <div class="panel-header">Statistics</div>
            <div class="profile-card">
                <div class="info-list">
                    <div class="info-item">
                        <span class="label">Students Registered</span>
                        <span class="val"><?php echo $reg_count; ?></span>
                    </div>
                    <div class="info-item">
                        <span class="label">Currently Sit-in</span>
                        <span class="val"><?php echo $active_count; ?></span>
                    </div>
                    <div class="info-item">
                        <span class="label">Total Sit-in</span>
                        <span class="val"><?php echo $total_count; ?></span>
                    </div>
                </div>
            </div>
        </div>
    </aside>

    <main class="main-form-panel">
        <div class="panel-header">Posted Announcements</div>
        <div class="form-content">
            <form action="post_announcement.php" method="POST" class="presentable-form">
                <div class="form-section">
                    <div class="form-section-title">New Announcement</div>
                    <div class="field">
                        <label>Announcement Detail</label>
                        <input type="text" name="content" placeholder="What's happening?">
                    </div>
                    <button type="submit" class="btn-primary">Submit Announcement</button>
                </div>
            </form>

            <div class="form-section">
                <div class="form-section-title">Recent Updates</div>
                <div class="alert alert-success">
                    <strong>CCS Admin | 2026-Feb-11:</strong> New lab rules posted.
                </div>
            </div>
        </div>
    </main>
</body>
</html>