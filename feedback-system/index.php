<?php
require_once 'includes/config.php';

$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category = trim($_POST['category'] ?? '');
    $subject  = trim($_POST['subject']  ?? '');
    $rating   = intval($_POST['rating'] ?? 0);
    $comments = trim($_POST['comments'] ?? '');

    // Validation
    if (empty($category) || empty($subject) || $rating < 1 || $rating > 5) {
        $error = 'Please fill in all required fields and select a rating.';
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO feedback (category, subject, rating, comments) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssis", $category, $subject, $rating, $comments);

        if ($stmt->execute()) {
            $success = 'Thank you! Your anonymous feedback has been submitted successfully.';
        } else {
            $error = 'Something went wrong. Please try again.';
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anonymous Feedback System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- NAVBAR -->
<header class="navbar">
    <a href="index.php" class="brand">
        <div class="icon">💬</div>
        <span>Anonymous Feedback</span>
    </a>
    <nav>
        <a href="index.php">Submit</a>
        <a href="admin/login.php">Admin</a>
    </nav>
</header>

<!-- HERO -->
<section class="hero">
    <div class="badge-anon">🔒 100% Anonymous — No identity stored</div>
    <h1>Share Your Honest Feedback</h1>
    <p>Your feedback helps improve the quality of education and campus life. We never collect any personal information.</p>
</section>

<!-- FEATURES -->
<div class="features">
    <div class="feature-card">
        <div class="icon">🔐</div>
        <h3>Fully Anonymous</h3>
        <p>No name, email, or identity is recorded at any point.</p>
    </div>
    <div class="feature-card">
        <div class="icon">📊</div>
        <h3>Drives Change</h3>
        <p>Your feedback is analyzed by administrators to make improvements.</p>
    </div>
    <div class="feature-card">
        <div class="icon">⚡</div>
        <h3>Instant Submission</h3>
        <p>Simple form — takes less than a minute to complete.</p>
    </div>
    <div class="feature-card">
        <div class="icon">🛡️</div>
        <h3>Secure Storage</h3>
        <p>All data is stored securely in an encrypted database.</p>
    </div>
</div>

<!-- FEEDBACK FORM -->
<div class="container">
    <?php if ($success): ?>
        <div class="alert alert-success">✅ <?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-danger">⚠️ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-title">📝 Submit Your Feedback</div>

        <form method="POST" action="" id="feedbackForm" novalidate>

            <div class="form-group">
                <label for="category">Category <span class="req">*</span></label>
                <select name="category" id="category" class="form-control" required>
                    <option value="">-- Select a category --</option>
                    <option value="Faculty"        <?= ($_POST['category'] ?? '') === 'Faculty'        ? 'selected' : '' ?>>👨‍🏫 Faculty / Teacher</option>
                    <option value="Course"         <?= ($_POST['category'] ?? '') === 'Course'         ? 'selected' : '' ?>>📚 Course / Curriculum</option>
                    <option value="Infrastructure" <?= ($_POST['category'] ?? '') === 'Infrastructure' ? 'selected' : '' ?>>🏫 Infrastructure / Facilities</option>
                    <option value="Other"          <?= ($_POST['category'] ?? '') === 'Other'          ? 'selected' : '' ?>>💡 Other</option>
                </select>
            </div>

            <div class="form-group">
                <label for="subject">Subject / Faculty Name / Topic <span class="req">*</span></label>
                <input type="text" name="subject" id="subject" class="form-control"
                       placeholder="e.g. Mathematics, Computer Lab, Library..."
                       value="<?= htmlspecialchars($_POST['subject'] ?? '') ?>" required maxlength="255">
            </div>

            <div class="form-group">
                <label>Rating <span class="req">*</span></label>
                <div class="star-rating" id="starRating">
                    <?php for ($i = 5; $i >= 1; $i--): ?>
                        <input type="radio" name="rating" id="star<?= $i ?>" value="<?= $i ?>"
                               <?= (isset($_POST['rating']) && intval($_POST['rating']) === $i) ? 'checked' : '' ?>>
                        <label for="star<?= $i ?>" title="<?= $i ?> star<?= $i > 1 ? 's' : '' ?>">★</label>
                    <?php endfor; ?>
                </div>
                <small id="ratingText" style="color:var(--muted);font-size:0.82rem;margin-top:4px;display:block;"></small>
            </div>

            <div class="form-group">
                <label for="comments">Comments / Suggestions <span style="color:var(--muted);font-weight:400;">(optional)</span></label>
                <textarea name="comments" id="comments" class="form-control"
                          placeholder="Share any specific thoughts or suggestions..."
                          maxlength="1000"><?= htmlspecialchars($_POST['comments'] ?? '') ?></textarea>
                <small id="charCount" style="color:var(--muted);font-size:0.82rem;">0 / 1000</small>
            </div>

            <div class="alert alert-info" style="margin-bottom:1.25rem;">
                🔒 <strong>Privacy Notice:</strong> This form is completely anonymous. No personal information is collected or stored.
            </div>

            <button type="submit" class="btn btn-primary btn-block">
                🚀 Submit Anonymous Feedback
            </button>

        </form>
    </div>
</div>

<footer class="footer">
    <p>Anonymous Feedback System &copy; <?= date('Y') ?> &mdash; BCA Final Year Project</p>
    <p style="margin-top:4px;">Your identity is never disclosed. Feedback is purely anonymous.</p>
</footer>

<script src="js/main.js"></script>
</body>
</html>
