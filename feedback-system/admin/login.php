<?php
require_once '../includes/config.php';

// Redirect if already logged in
if (!empty($_SESSION['admin_logged_in'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($password)) {
        $error = 'Please enter both username and password.';
    } else {
        $stmt = $conn->prepare("SELECT admin_id, username, password FROM admin WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $admin  = $result->fetch_assoc();
        $stmt->close();

        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username']  = $admin['username'];
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Invalid username or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login – Feedback System</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        body { display: flex; flex-direction: column; min-height: 100vh; }
        .login-wrap {
            flex: 1; display: flex; align-items: center;
            justify-content: center; padding: 2rem;
        }
        .login-box { width: 100%; max-width: 420px; }
        .login-header {
            text-align: center; margin-bottom: 2rem;
        }
        .login-header .lock-icon {
            width: 64px; height: 64px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.8rem; margin: 0 auto 1rem;
            box-shadow: 0 4px 16px rgba(37,99,235,0.35);
        }
        .login-header h1 { font-size: 1.6rem; }
        .login-header p  { color: var(--muted); font-size: 0.9rem; margin-top: 4px; }
    </style>
</head>
<body>

<header class="navbar">
    <a href="../index.php" class="brand">
        <div class="icon">💬</div>
        <span>Anonymous Feedback</span>
    </a>
    <nav>
        <a href="../index.php">← Back to Feedback</a>
    </nav>
</header>

<div class="login-wrap">
    <div class="login-box">
        <div class="login-header">
            <div class="lock-icon">🔑</div>
            <h1>Admin Login</h1>
            <p>Sign in to access the admin dashboard</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger">⚠️ <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="card">
            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" name="username" id="username" class="form-control"
                           placeholder="Enter admin username" autocomplete="username"
                           value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" class="form-control"
                           placeholder="Enter password" autocomplete="current-password" required>
                </div>
                <button type="submit" class="btn btn-primary btn-block" style="margin-top:0.5rem;">
                    🔓 Login to Dashboard
                </button>
            </form>
        </div>

        <div class="alert alert-info" style="font-size:0.85rem;">
            <strong>Default credentials:</strong><br>
            Username: <code>admin</code> &nbsp;|&nbsp; Password: <code>admin123</code><br>
            <em>Change these after first login.</em>
        </div>
    </div>
</div>

<footer class="footer">
    <p>Anonymous Feedback System &copy; <?= date('Y') ?> — Admin Area</p>
</footer>

</body>
</html>
