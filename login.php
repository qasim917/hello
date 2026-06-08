
<?php
// ============================================================
// login.php - Student Login
// ============================================================
require_once 'includes/config.php';

$pageTitle = 'Login';
$error = '';

if (isLoggedIn()) {
    redirect(SITE_URL . '/dashboard.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = clean($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Please enter both email and password.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        $stmt = $conn->prepare("SELECT id, name, email, password FROM users WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id']    = $user['id'];
                $_SESSION['user_name']  = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                setFlash('success', 'Welcome back, ' . $user['name'] . '!');
                redirect(SITE_URL . '/dashboard.php');
            } else {
                $error = 'Incorrect password. Please try again.';
            }
        } else {
            $error = 'No account found with that email address.';
        }
        $stmt->close();
    }
}

include 'includes/header.php';
?>

<div class="auth-page">
    <div class="auth-wrap">
        <!-- Side Panel -->
        <div class="auth-side">
            <div class="auth-side-logo">
                <a href="<?php echo SITE_URL; ?>/index.php">
                    <span class="logo-icon"><i class="fas fa-graduation-cap"></i></span>
                    Acad<span style="color:var(--accent);">Guide</span>
                </a>
            </div>
            <h2>Welcome Back to AcadGuide</h2>
            <p>Log back in to access your personalized academic recommendations, career roadmap, and university suggestions.</p>
            <ul class="auth-feature-list">
                <li><i class="fas fa-check-circle"></i> View your guidance results</li>
                <li><i class="fas fa-check-circle"></i> Update your academic profile</li>
                <li><i class="fas fa-check-circle"></i> Explore career roadmaps</li>
                <li><i class="fas fa-check-circle"></i> Discover new university options</li>
            </ul>
        </div>

        <!-- Form Side -->
        <div class="auth-form-side">
            <h2 class="auth-form-title">Log In</h2>
            <p class="auth-form-sub">Don't have an account? <a href="<?php echo SITE_URL; ?>/signup.php">Sign up free</a></p>

            <?php if (!empty($error)): ?>
                <div class="alert alert-error" data-auto-dismiss>
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <?php
            $flash = getFlash();
            if ($flash): ?>
                <div class="alert alert-<?php echo $flash['type']; ?>" data-auto-dismiss>
                    <i class="fas fa-info-circle"></i>
                    <?php echo $flash['message']; ?>
                </div>
            <?php endif; ?>

            <form id="loginForm" method="POST" action="">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <div class="input-icon-wrap">
                        <i class="fas fa-envelope"></i>
                        <input type="email" id="email" name="email" class="form-control"
                               placeholder="you@email.com"
                               value="<?php echo isset($_POST['email']) ? clean($_POST['email']) : ''; ?>"
                               autocomplete="email">
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="password-toggle-wrap input-icon-wrap">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="password" name="password" class="form-control"
                               placeholder="Your password"
                               autocomplete="current-password">
                        <button type="button" class="toggle-password" data-target="password">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-block" style="margin-top:8px;">
                    <i class="fas fa-sign-in-alt"></i> Log In to Dashboard
                </button>

                <div class="auth-divider">
                    <span>New student?</span>
                </div>

                <a href="<?php echo SITE_URL; ?>/signup.php" class="btn btn-outline btn-block">
                    <i class="fas fa-user-plus"></i> Create Free Account
                </a>

                <div style="text-align:center;margin-top:20px;">
                    <a href="<?php echo SITE_URL; ?>/index.php" style="color:var(--text-muted);font-size:0.85rem;">
                        <i class="fas fa-arrow-left"></i> Back to Home
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>