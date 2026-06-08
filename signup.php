<?php
// ============================================================
// signup.php - Student Registration
// ============================================================
require_once 'includes/config.php';

$pageTitle = 'Sign Up';
$errors = [];
$success = '';

if (isLoggedIn()) {
    redirect(SITE_URL . '/dashboard.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = clean($_POST['name'] ?? '');
    $email = clean($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    // Server-side validation
    if (strlen($name) < 2) {
        $errors[] = 'Full name must be at least 2 characters.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    if (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters.';
    }

    if ($password !== $confirm) {
        $errors[] = 'Passwords do not match.';
    }

    // Check if email exists
    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errors[] = 'This email address is already registered. Please login instead.';
        }
        $stmt->close();
    }

    // Insert user
    if (empty($errors)) {
        $hashed = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param('sss', $name, $email, $hashed);
        if ($stmt->execute()) {
            $userId = $conn->insert_id;
            $_SESSION['user_id'] = $userId;
            $_SESSION['user_name'] = $name;
            $_SESSION['user_email'] = $email;
            setFlash('success', 'Welcome to AcadGuide, ' . $name . '! Your account has been created.');
            redirect(SITE_URL . '/dashboard.php');
        } else {
            $errors[] = 'Registration failed. Please try again.';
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
                    Acad<span class="accent" style="color:var(--accent);">Guide</span>
                </a>
            </div>
            <h2>Start Your Academic Journey Today</h2>
            <p>Join thousands of Pakistani students who have found their perfect career path with AcadGuide's intelligent guidance system.</p>
            <ul class="auth-feature-list">
                <li><i class="fas fa-check-circle"></i> AI-powered degree recommendations</li>
                <li><i class="fas fa-check-circle"></i> Personalized compatibility scores</li>
                <li><i class="fas fa-check-circle"></i> Visual career roadmaps</li>
                <li><i class="fas fa-check-circle"></i> University suggestions for Pakistan</li>
                <li><i class="fas fa-check-circle"></i> 100% free for all students</li>
            </ul>
        </div>

        <!-- Form Side -->
        <div class="auth-form-side">
            <h2 class="auth-form-title">Create Account</h2>
            <p class="auth-form-sub">Already have an account? <a href="<?php echo SITE_URL; ?>/login.php">Log in here</a></p>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-error" data-auto-dismiss>
                    <i class="fas fa-exclamation-circle"></i>
                    <div>
                        <?php foreach ($errors as $error): ?>
                            <div><?php echo $error; ?></div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <form id="signupForm" method="POST" action="">
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <div class="input-icon-wrap">
                        <i class="fas fa-user"></i>
                        <input type="text" id="name" name="name" class="form-control"
                               placeholder="Enter your full name"
                               value="<?php echo isset($_POST['name']) ? clean($_POST['name']) : ''; ?>"
                               autocomplete="name">
                    </div>
                </div>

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
                               placeholder="Minimum 6 characters"
                               autocomplete="new-password">
                        <button type="button" class="toggle-password" data-target="password">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <div class="password-toggle-wrap input-icon-wrap">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="confirm_password" name="confirm_password" class="form-control"
                               placeholder="Re-enter your password"
                               autocomplete="new-password">
                        <button type="button" class="toggle-password" data-target="confirm_password">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-block" style="margin-top:8px;">
                    <i class="fas fa-user-plus"></i> Create My Account
                </button>

                <div class="auth-divider">
                    <span>Already a member?</span>
                </div>

                <a href="<?php echo SITE_URL; ?>/login.php" class="btn btn-outline btn-block">
                    <i class="fas fa-sign-in-alt"></i> Log In Instead
                </a>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>