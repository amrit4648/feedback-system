<?php
require_once '../includes/config.php';

// Auth check
if (empty($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

// Handle delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $del = intval($_POST['delete_id']);
    $conn->prepare("DELETE FROM feedback WHERE feedback_id = ?")->execute([$del] + []) ;
    $stmt = $conn->prepare("DELETE FROM feedback WHERE feedback_id = ?");
    $stmt->bind_param("i", $del);
    $stmt->execute();
    header('Location: dashboard.php?deleted=1');
    exit;
}

// Filters
$filter_cat    = $_GET['category'] ?? '';
$filter_rating = $_GET['rating']   ?? '';
$filter_search = trim($_GET['search'] ?? '');

$where = [];
$params = [];
$types  = '';
if ($filter_cat)    { $where[] = "category = ?";       $types .= 's'; $params[] = $filter_cat; }
if ($filter_rating) { $where[] = "rating = ?";          $types .= 'i'; $params[] = intval($filter_rating); }
if ($filter_search) { $where[] = "(subject LIKE ? OR comments LIKE ?)"; $types .= 'ss';
                      $params[] = "%$filter_search%"; $params[] = "%$filter_search%"; }

$whereSQL = $where ? "WHERE " . implode(" AND ", $where) : "";

// Stats
$total_res  = $conn->query("SELECT COUNT(*) as c FROM feedback $whereSQL");
$total      = 0;
if ($types) {
    $s = $conn->prepare("SELECT COUNT(*) as c FROM feedback $whereSQL");
    $s->bind_param($types, ...$params); $s->execute();
    $total = $s->get_result()->fetch_assoc()['c'];
} else {
    $total = $conn->query("SELECT COUNT(*) as c FROM feedback")->fetch_assoc()['c'];
}

$avg_row = $conn->query("SELECT ROUND(AVG(rating),1) as avg FROM feedback")->fetch_assoc();
$avg_rating = $avg_row['avg'] ?? 0;

// Category counts for chart
$cat_res = $conn->query("SELECT category, COUNT(*) as cnt FROM feedback GROUP BY category");
$cat_data = [];
while ($r = $cat_res->fetch_assoc()) $cat_data[$r['category']] = $r['cnt'];

// Rating distribution for chart
$rat_res = $conn->query("SELECT rating, COUNT(*) as cnt FROM feedback GROUP BY rating ORDER BY rating");
$rat_data = array_fill(1, 5, 0);
while ($r = $rat_res->fetch_assoc()) $rat_data[$r['rating']] = $r['cnt'];

// Feedback list
$feedbacks = [];
if ($types) {
    $stmt = $conn->prepare("SELECT * FROM feedback $whereSQL ORDER BY submitted_at DESC");
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $res = $stmt->get_result();
} else {
    $res = $conn->query("SELECT * FROM feedback ORDER BY submitted_at DESC");
}
while ($row = $res->fetch_assoc()) $feedbacks[] = $row;

// Export CSV
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="feedback_export_' . date('Ymd_His') . '.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['ID', 'Category', 'Subject', 'Rating', 'Comments', 'Submitted At']);
    foreach ($feedbacks as $f) {
        fputcsv($out, [$f['feedback_id'], $f['category'], $f['subject'],
                       $f['rating'], $f['comments'], $f['submitted_at']]);
    }
    fclose($out);
    exit;
}

function starHtml($r) {
    return str_repeat('★', $r) . str_repeat('☆', 5 - $r);
}
function badgeClass($cat) {
    return match($cat) {
        'Faculty' => 'badge-faculty', 'Course' => 'badge-course',
        'Infrastructure' => 'badge-infra', default => 'badge-other'
    };
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard – Feedback System</title>
    <link rel="stylesheet" href="../css/style.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
    <style>
        .charts-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; margin-bottom: 1.5rem; }
        @media (max-width: 640px) { .charts-grid { grid-template-columns: 1fr; } }
        .admin-sidebar { display: flex; align-items: center; gap: 12px; }
        .admin-sidebar span { font-size: 0.88rem; color: rgba(255,255,255,0.8); }
        canvas { max-height: 220px; }
        .comment-cell { max-width: 240px; word-break: break-word; font-size: 0.85rem; color: var(--muted); }
        .confirm-del { display: none; }
    </style>
</head>
<body>

<header class="navbar">
    <a href="../index.php" class="brand">
        <div class="icon">💬</div>
        <span>Anonymous Feedback</span>
    </a>
    <div class="admin-sidebar">
        <span>👤 <?= htmlspecialchars($_SESSION['admin_username']) ?></span>
        <a href="logout.php" class="btn btn-outline btn-sm" style="color:#fff;border-color:rgba(255,255,255,0.5);">Logout</a>
    </div>
</header>

<div class="container-wide">

    <?php if (isset($_GET['deleted'])): ?>
        <div class="alert alert-success">🗑️ Feedback entry deleted successfully.</div>
    <?php endif; ?>

    <h2 style="margin-bottom:1rem;font-size:1.5rem;">📊 Admin Dashboard</h2>

    <!-- STATS -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="val"><?= $total ?></div>
            <div class="lbl">Total Submissions</div>
        </div>
        <div class="stat-card" style="border-color:var(--accent)">
            <div class="val" style="color:var(--accent);"><?= $avg_rating ?></div>
            <div class="lbl">Average Rating / 5</div>
        </div>
        <div class="stat-card" style="border-color:var(--success)">
            <div class="val" style="color:var(--success);"><?= $cat_data['Faculty'] ?? 0 ?></div>
            <div class="lbl">Faculty Feedback</div>
        </div>
        <div class="stat-card" style="border-color:var(--warning)">
            <div class="val" style="color:var(--warning);"><?= $cat_data['Infrastructure'] ?? 0 ?></div>
            <div class="lbl">Infrastructure Feedback</div>
        </div>
    </div>

    <!-- CHARTS -->
    <div class="charts-grid">
        <div class="card">
            <div class="card-title">📁 Feedback by Category</div>
            <canvas id="catChart"></canvas>
        </div>
        <div class="card">
            <div class="card-title">⭐ Rating Distribution</div>
            <canvas id="ratChart"></canvas>
        </div>
    </div>

    <!-- FILTER + EXPORT -->
    <div class="card">
        <div class="card-title">📋 All Feedback Entries</div>

        <form method="GET" action="">
            <div class="filter-bar">
                <select name="category">
                    <option value="">All Categories</option>
                    <?php foreach (['Faculty','Course','Infrastructure','Other'] as $c): ?>
                        <option value="<?= $c ?>" <?= $filter_cat === $c ? 'selected' : '' ?>><?= $c ?></option>
                    <?php endforeach; ?>
                </select>
                <select name="rating">
                    <option value="">All Ratings</option>
                    <?php for ($i = 5; $i >= 1; $i--): ?>
                        <option value="<?= $i ?>" <?= $filter_rating == $i ? 'selected' : '' ?>><?= $i ?> Star<?= $i > 1 ? 's' : '' ?></option>
                    <?php endfor; ?>
                </select>
                <input type="text" name="search" value="<?= htmlspecialchars($filter_search) ?>"
                       placeholder="Search subject or comments..." style="flex:1;min-width:180px;">
                <button type="submit" class="btn btn-primary btn-sm">🔍 Filter</button>
                <a href="dashboard.php" class="btn btn-outline btn-sm">Clear</a>
                <a href="dashboard.php?export=csv&category=<?= urlencode($filter_cat) ?>&rating=<?= urlencode($filter_rating) ?>&search=<?= urlencode($filter_search) ?>"
                   class="btn btn-success btn-sm">⬇️ Export CSV</a>
            </div>
        </form>

        <?php if (empty($feedbacks)): ?>
            <div class="alert alert-info">No feedback found for the selected filters.</div>
        <?php else: ?>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Category</th>
                        <th>Subject</th>
                        <th>Rating</th>
                        <th>Comments</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($feedbacks as $f): ?>
                    <tr>
                        <td><?= $f['feedback_id'] ?></td>
                        <td><span class="badge <?= badgeClass($f['category']) ?>"><?= htmlspecialchars($f['category']) ?></span></td>
                        <td><strong><?= htmlspecialchars($f['subject']) ?></strong></td>
                        <td>
                            <span class="stars-display"><?= starHtml($f['rating']) ?></span>
                            <span style="font-size:0.8rem;color:var(--muted);"> <?= $f['rating'] ?>/5</span>
                        </td>
                        <td class="comment-cell">
                            <?= $f['comments'] ? htmlspecialchars(mb_substr($f['comments'], 0, 120)) . (mb_strlen($f['comments']) > 120 ? '…' : '') : '<em style="color:var(--muted)">No comment</em>' ?>
                        </td>
                        <td style="font-size:0.82rem;color:var(--muted);white-space:nowrap;">
                            <?= date('d M Y', strtotime($f['submitted_at'])) ?><br>
                            <?= date('h:i A', strtotime($f['submitted_at'])) ?>
                        </td>
                        <td>
                            <form method="POST" action=""
                                  onsubmit="return confirm('Delete this feedback entry? This cannot be undone.');">
                                <input type="hidden" name="delete_id" value="<?= $f['feedback_id'] ?>">
                                <button type="submit" class="btn btn-danger btn-sm">🗑️</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <p style="font-size:0.83rem;color:var(--muted);margin-top:0.75rem;">
            Showing <?= count($feedbacks) ?> entr<?= count($feedbacks) === 1 ? 'y' : 'ies' ?>
        </p>
        <?php endif; ?>
    </div>

</div>

<footer class="footer">
    <p>Anonymous Feedback System &copy; <?= date('Y') ?> — Admin Dashboard</p>
</footer>

<script>
// Category Chart
const catCtx = document.getElementById('catChart').getContext('2d');
new Chart(catCtx, {
    type: 'doughnut',
    data: {
        labels: <?= json_encode(array_keys($cat_data)) ?>,
        datasets: [{
            data: <?= json_encode(array_values($cat_data)) ?>,
            backgroundColor: ['#2563eb','#7c3aed','#16a34a','#d97706'],
            borderWidth: 0, hoverOffset: 6
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom', labels: { font: { family: 'Segoe UI' }, padding: 12 } } }
    }
});

// Rating Chart
const ratCtx = document.getElementById('ratChart').getContext('2d');
new Chart(ratCtx, {
    type: 'bar',
    data: {
        labels: ['1 ★','2 ★','3 ★','4 ★','5 ★'],
        datasets: [{
            label: 'Responses',
            data: <?= json_encode(array_values($rat_data)) ?>,
            backgroundColor: ['#dc2626','#d97706','#ca8a04','#16a34a','#2563eb'],
            borderRadius: 6, borderSkipped: false
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, ticks: { stepSize: 1 },
                 grid: { color: '#f1f5f9' } },
            x: { grid: { display: false } }
        }
    }
});
</script>
</body>
</html>
