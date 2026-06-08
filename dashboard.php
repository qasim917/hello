<?php
// ============================================================
// dashboard.php - Student Dashboard + Guidance Form
// ============================================================
require_once 'includes/config.php';

$pageTitle = 'Dashboard';

if (!isLoggedIn()) {
    setFlash('error', 'Please log in to access your dashboard.');
    redirect(SITE_URL . '/login.php');
}

$userId    = $_SESSION['user_id'];
$userName  = $_SESSION['user_name'];
$userEmail = $_SESSION['user_email'];

$error   = '';
$success = '';
$recommendation = null;

// ============================================================
// RECOMMENDATION ENGINE
// ============================================================
function calculateRecommendation($subject, $interest, $matricField, $marks) {
    $score = 0;
    $programs = [];
    $fieldName = '';

    // --- Subject Match (30 pts) ---
    $subjectMap = [
        'Computer Science' => ['Technology', 'Engineering'],
        'Mathematics'      => ['Engineering', 'Technology', 'Research'],
        'Physics'          => ['Engineering', 'Research'],
        'Chemistry'        => ['Medical', 'Research'],
        'Biology'          => ['Medical', 'Research'],
        'English'          => ['Education', 'Arts & Design'],
        'Economics'        => ['Business', 'Research'],
        'Business Studies' => ['Business'],
    ];

    if (isset($subjectMap[$subject]) && in_array($interest, $subjectMap[$subject])) {
        $score += 30;
    } elseif (isset($subjectMap[$subject])) {
        $score += 10;
    }

    // --- Interest Match Programs (40 pts) ---
    $interestPrograms = [
        'Technology'    => ['BS Computer Science', 'Software Engineering', 'Artificial Intelligence', 'Cyber Security', 'Data Science'],
        'Medical'       => ['MBBS', 'BDS', 'Pharmacy', 'Nursing', 'Biomedical Sciences'],
        'Engineering'   => ['Civil Engineering', 'Mechanical Engineering', 'Electrical Engineering', 'Software Engineering', 'Chemical Engineering'],
        'Business'      => ['BBA', 'Accounting & Finance', 'Economics', 'Marketing', 'Supply Chain Management'],
        'Education'     => ['BS Education', 'B.Ed', 'Language Teaching', 'Educational Psychology'],
        'Research'      => ['BS Mathematics', 'BS Physics', 'BS Chemistry', 'BS Biology', 'Statistics'],
        'Arts & Design' => ['Fine Arts', 'Graphic Design', 'Architecture', 'Interior Design', 'Fashion Design'],
    ];

    if (isset($interestPrograms[$interest])) {
        $score += 40;
        $programs  = $interestPrograms[$interest];
        $fieldName = $interest;
    }

    // --- Matric Background Match (20 pts) ---
    $matricMatch = [
        'Science'          => ['Medical', 'Engineering', 'Research'],
        'Computer Science' => ['Technology', 'Engineering'],
        'Commerce'         => ['Business'],
        'Arts'             => ['Education', 'Arts & Design'],
    ];

    if (isset($matricMatch[$matricField]) && in_array($interest, $matricMatch[$matricField])) {
        $score += 20;
    } elseif ($matricField === 'Science' && $interest === 'Technology') {
        $score += 15;
    } else {
        $score += 5;
    }

    // --- Marks Score (10 pts) ---
    if ($marks >= 80)      { $score += 10; }
    elseif ($marks >= 65)  { $score += 7;  }
    elseif ($marks >= 50)  { $score += 4;  }
    else                   { $score += 1;  }

    $score = min(100, $score);

    if      ($score >= 80) { $status = 'Highly Recommended';    $statusClass = 'highly';      }
    elseif  ($score >= 60) { $status = 'Recommended';           $statusClass = 'recommended'; }
    elseif  ($score >= 40) { $status = 'Consider This Field';   $statusClass = 'consider';    }
    else                   { $status = 'Explore Other Options'; $statusClass = 'explore';     }

    return [
        'score'       => $score,
        'status'      => $status,
        'statusClass' => $statusClass,
        'programs'    => $programs,
        'fieldName'   => $fieldName,
    ];
}

// ============================================================
// HANDLE FORM SUBMISSION
// ============================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_guidance'])) {
    $subject     = clean($_POST['favorite_subject'] ?? '');
    $interest    = clean($_POST['area_of_interest']  ?? '');
    $matricField = clean($_POST['matric_field']       ?? '');
    $marks       = floatval($_POST['marks_percentage'] ?? 0);
    $skills      = clean($_POST['skills']              ?? '');
    $careerGoal  = clean($_POST['career_goal']         ?? '');

    if (empty($subject) || empty($interest) || empty($matricField) || $marks <= 0) {
        $error = 'Please fill in all required fields.';
    } elseif ($marks < 0 || $marks > 100) {
        $error = 'Marks percentage must be between 0 and 100.';
    } else {
        $rec    = calculateRecommendation($subject, $interest, $matricField, $marks);
        $recStr = implode(',', $rec['programs']);
        $compScore = $rec['score'];

        // FIX: type string 'isssdssdi' matches 9 params exactly:
        // i=user_id, s=subject, s=interest, s=matric_field,
        // d=marks_percentage, s=skills, s=career_goal,
        // s=recommendation, i=compatibility_score
        $stmt = $conn->prepare(
            "INSERT INTO guidance
             (user_id, favorite_subject, area_of_interest, matric_field, marks_percentage, skills, career_goal, recommendation, compatibility_score)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param('isssdsssi', $userId, $subject, $interest, $matricField, $marks, $skills, $careerGoal, $recStr, $compScore);

        if ($stmt->execute()) {
            $success = 'Your guidance form has been submitted successfully!';
            $recommendation = $rec;
            $recommendation['subject']     = $subject;
            $recommendation['interest']    = $interest;
            $recommendation['matricField'] = $matricField;
            $recommendation['marks']       = $marks;
        } else {
            $error = 'Failed to save your guidance data. Please try again. (' . $conn->error . ')';
        }
        $stmt->close();
    }
}

// Get latest guidance record
$latestGuidance = null;
$stmt = $conn->prepare("SELECT * FROM guidance WHERE user_id = ? ORDER BY created_at DESC LIMIT 1");
$stmt->bind_param('i', $userId);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows > 0) {
    $latestGuidance = $result->fetch_assoc();
}
$stmt->close();

// Total submissions
$stmt = $conn->prepare("SELECT COUNT(*) AS total FROM guidance WHERE user_id = ?");
$stmt->bind_param('i', $userId);
$stmt->execute();
$countRes         = $stmt->get_result()->fetch_assoc();
$totalSubmissions = $countRes['total'];
$stmt->close();

$flash = getFlash();

include 'includes/header.php';
?>

<div class="dashboard-layout">
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo">
                <span class="logo-icon"><i class="fas fa-graduation-cap"></i></span>
                Acad<span style="color:var(--accent);">Guide</span>
            </div>
        </div>
        <div class="sidebar-user-info">
            <div class="user-avatar"><?php echo strtoupper(substr($userName, 0, 1)); ?></div>
            <div class="user-meta">
                <h5><?php echo clean($userName); ?></h5>
                <span>Student</span>
            </div>
        </div>
        <nav class="sidebar-nav">
            <div class="sidebar-section-title">Main</div>
            <a href="<?php echo SITE_URL; ?>/dashboard.php" class="active">
                <i class="fas fa-th-large"></i> Dashboard
            </a>
            <div class="sidebar-section-title">Guidance</div>
            <a href="#guidanceForm">
                <i class="fas fa-clipboard-list"></i> Guidance Form
            </a>
            <a href="#recommendationResult">
                <i class="fas fa-star"></i> Recommendations
            </a>
            <div class="sidebar-section-title">Explore</div>
            <a href="<?php echo SITE_URL; ?>/career-roadmap.php">
                <i class="fas fa-road"></i> Career Roadmap
            </a>
            <a href="<?php echo SITE_URL; ?>/universities.php">
                <i class="fas fa-university"></i> Universities
            </a>
        </nav>
        <div class="sidebar-footer">
            <a href="<?php echo SITE_URL; ?>/logout.php">
                <i class="fas fa-sign-out-alt"></i> Log Out
            </a>
        </div>
    </aside>

    <div class="overlay" id="sidebarOverlay"></div>

    <main class="dashboard-main">
        <div class="dashboard-topbar">
            <h1><i class="fas fa-th-large" style="color:var(--accent);margin-right:10px;"></i>Student Dashboard</h1>
            <div class="topbar-right">
                <div class="topbar-badge">
                    <span class="dot"></span>
                    <?php echo clean($userName); ?>
                </div>
                <a href="<?php echo SITE_URL; ?>/logout.php" class="btn btn-sm btn-outline">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>

        <div class="dashboard-content">

            <!-- Flash / Alerts -->
            <?php if ($flash): ?>
                <div class="alert alert-<?php echo $flash['type']; ?>" data-auto-dismiss>
                    <i class="fas fa-info-circle"></i> <?php echo $flash['message']; ?>
                </div>
            <?php endif; ?>
            <?php if (!empty($error)): ?>
                <div class="alert alert-error" data-auto-dismiss>
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>
            <?php if (!empty($success)): ?>
                <div class="alert alert-success" data-auto-dismiss>
                    <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                </div>
            <?php endif; ?>

            <!-- Welcome Banner -->
            <div style="background:linear-gradient(135deg,rgba(15,52,96,0.6),rgba(233,69,96,0.15));border:1px solid var(--border-glass);border-radius:var(--radius-lg);padding:28px 32px;margin-bottom:28px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:20px;">
                <div>
                    <h2 style="color:var(--text-white);font-size:1.4rem;font-weight:800;margin-bottom:6px;">
                        Welcome back, <?php echo clean($userName); ?>! 👋
                    </h2>
                    <p style="color:var(--text-muted);font-size:0.9rem;">
                        <?php if ($latestGuidance): ?>
                            Your last recommendation was for <strong style="color:var(--accent2);"><?php echo clean($latestGuidance['area_of_interest']); ?></strong> with a <strong style="color:var(--accent);"><?php echo $latestGuidance['compatibility_score']; ?>%</strong> compatibility score.
                        <?php else: ?>
                            Fill out the guidance form below to get your personalized academic recommendations.
                        <?php endif; ?>
                    </p>
                </div>
                <a href="<?php echo SITE_URL; ?>/career-roadmap.php" class="btn btn-secondary">
                    <i class="fas fa-road"></i> View Roadmap
                </a>
            </div>

            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-card-icon red"><i class="fas fa-clipboard-list"></i></div>
                    <div class="stat-card-info">
                        <h3><?php echo $totalSubmissions; ?></h3>
                        <p>Guidance Submissions</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-card-icon blue"><i class="fas fa-percentage"></i></div>
                    <div class="stat-card-info">
                        <h3><?php echo $latestGuidance ? $latestGuidance['compatibility_score'] . '%' : '--'; ?></h3>
                        <p>Compatibility Score</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-card-icon gold"><i class="fas fa-star"></i></div>
                    <div class="stat-card-info">
                        <h3><?php echo $latestGuidance ? clean($latestGuidance['area_of_interest']) : '--'; ?></h3>
                        <p>Recommended Field</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-card-icon green"><i class="fas fa-university"></i></div>
                    <div class="stat-card-info">
                        <h3>5+</h3>
                        <p>Matching Universities</p>
                    </div>
                </div>
            </div>

            <!-- GUIDANCE FORM -->
            <div class="guidance-form-wrap" id="guidanceForm">
                <h2><i class="fas fa-clipboard-list"></i> Academic Guidance Form</h2>
                <p>Fill in your academic details to receive personalized program recommendations with a compatibility score.</p>

                <form method="POST" action="" id="guidanceFormEl">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="favorite_subject">Favorite Subject <span style="color:var(--accent)">*</span></label>
                            <select id="favorite_subject" name="favorite_subject" class="form-control" required>
                                <option value="">-- Select Subject --</option>
                                <?php
                                $subjects = ['Computer Science','Mathematics','Physics','Chemistry','Biology','English','Economics','Business Studies'];
                                $prevSubject = isset($_POST['favorite_subject']) ? clean($_POST['favorite_subject']) : ($latestGuidance ? $latestGuidance['favorite_subject'] : '');
                                foreach ($subjects as $s) {
                                    $sel = ($prevSubject === $s) ? 'selected' : '';
                                    echo "<option value=\"" . htmlspecialchars($s) . "\" $sel>" . htmlspecialchars($s) . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="area_of_interest">Area of Interest <span style="color:var(--accent)">*</span></label>
                            <select id="area_of_interest" name="area_of_interest" class="form-control" required>
                                <option value="">-- Select Interest --</option>
                                <?php
                                $interests = ['Technology','Medical','Engineering','Business','Education','Research','Arts & Design'];
                                $prevInterest = isset($_POST['area_of_interest']) ? clean($_POST['area_of_interest']) : ($latestGuidance ? $latestGuidance['area_of_interest'] : '');
                                foreach ($interests as $in) {
                                    $sel = ($prevInterest === $in) ? 'selected' : '';
                                    echo "<option value=\"" . htmlspecialchars($in) . "\" $sel>" . htmlspecialchars($in) . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="matric_field">Matric Background <span style="color:var(--accent)">*</span></label>
                            <select id="matric_field" name="matric_field" class="form-control" required>
                                <option value="">-- Select Matric Field --</option>
                                <?php
                                $fields = ['Science','Computer Science','Commerce','Arts'];
                                $prevField = isset($_POST['matric_field']) ? clean($_POST['matric_field']) : ($latestGuidance ? $latestGuidance['matric_field'] : '');
                                foreach ($fields as $f) {
                                    $sel = ($prevField === $f) ? 'selected' : '';
                                    echo "<option value=\"" . htmlspecialchars($f) . "\" $sel>" . htmlspecialchars($f) . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="marks_percentage">Matric Marks % <span style="color:var(--accent)">*</span></label>
                            <div class="input-icon-wrap">
                                <i class="fas fa-percent"></i>
                                <input type="number" id="marks_percentage" name="marks_percentage"
                                       class="form-control" placeholder="e.g. 85.5"
                                       min="0" max="100" step="0.01"
                                       value="<?php echo isset($_POST['marks_percentage']) ? clean($_POST['marks_percentage']) : ($latestGuidance ? $latestGuidance['marks_percentage'] : ''); ?>"
                                       required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="skills">Your Skills</label>
                        <div class="input-icon-wrap">
                            <i class="fas fa-tools"></i>
                            <input type="text" id="skills" name="skills" class="form-control"
                                   placeholder="e.g. Programming, Drawing, Communication, Problem Solving"
                                   value="<?php echo isset($_POST['skills']) ? clean($_POST['skills']) : ($latestGuidance ? clean($latestGuidance['skills']) : ''); ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="career_goal">Career Goal</label>
                        <textarea id="career_goal" name="career_goal" class="form-control"
                                  placeholder="Describe your career goal. E.g. 'I want to become a software engineer at a multinational company...'"><?php echo isset($_POST['career_goal']) ? clean($_POST['career_goal']) : ($latestGuidance ? clean($latestGuidance['career_goal']) : ''); ?></textarea>
                    </div>

                    <button type="submit" name="submit_guidance" class="btn btn-primary btn-lg">
                        <i class="fas fa-magic"></i> Get My Recommendations
                    </button>
                </form>
            </div>

            <!-- RECOMMENDATION RESULTS -->
            <?php
            $showRec = $recommendation;
            if (!$showRec && $latestGuidance) {
                $programs = array_values(array_filter(array_map('trim', explode(',', $latestGuidance['recommendation']))));
                $score    = (int)$latestGuidance['compatibility_score'];
                if      ($score >= 80) { $statusLabel = 'Highly Recommended';    $statusClass = 'highly';      }
                elseif  ($score >= 60) { $statusLabel = 'Recommended';           $statusClass = 'recommended'; }
                elseif  ($score >= 40) { $statusLabel = 'Consider This Field';   $statusClass = 'consider';    }
                else                   { $statusLabel = 'Explore Other Options'; $statusClass = 'explore';     }

                $showRec = [
                    'score'       => $score,
                    'status'      => $statusLabel,
                    'statusClass' => $statusClass,
                    'programs'    => $programs,
                    'fieldName'   => $latestGuidance['area_of_interest'],
                    'subject'     => $latestGuidance['favorite_subject'],
                    'interest'    => $latestGuidance['area_of_interest'],
                    'matricField' => $latestGuidance['matric_field'],
                    'marks'       => (float)$latestGuidance['marks_percentage'],
                ];
            }
            ?>

            <?php if ($showRec): ?>
            <div class="recommendation-wrap" id="recommendationResult">
                <div class="recommendation-header">
                    <h2><i class="fas fa-star" style="color:var(--accent3);margin-right:10px;"></i>Your Recommendations</h2>
                    <div class="score-display">
                        <div class="score-circle"><?php echo $showRec['score']; ?>%</div>
                        <div class="score-detail">
                            <h4>Compatibility Score</h4>
                            <p>Based on your profile</p>
                        </div>
                    </div>
                </div>

                <div class="progress-wrap">
                    <div class="progress-label">
                        <span>Overall Compatibility</span>
                        <span style="color:var(--text-white);font-weight:700;"><?php echo $showRec['score']; ?>/100</span>
                    </div>
                    <div class="progress-bar-bg">
                        <div class="progress-bar-fill" data-width="<?php echo $showRec['score']; ?>" style="width:0%"></div>
                    </div>
                </div>

                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:12px;margin-bottom:24px;">
                    <div style="background:var(--bg-glass);border:1px solid var(--border-glass);border-radius:var(--radius-sm);padding:12px 16px;">
                        <div class="progress-label" style="margin-bottom:6px;"><span style="font-size:0.8rem;">Subject Match</span><span style="font-size:0.8rem;color:var(--text-white);">30 pts</span></div>
                        <div class="progress-bar-bg"><div class="progress-bar-fill" data-width="100" style="width:0%;background:var(--gradient-blue);"></div></div>
                    </div>
                    <div style="background:var(--bg-glass);border:1px solid var(--border-glass);border-radius:var(--radius-sm);padding:12px 16px;">
                        <div class="progress-label" style="margin-bottom:6px;"><span style="font-size:0.8rem;">Interest Match</span><span style="font-size:0.8rem;color:var(--text-white);">40 pts</span></div>
                        <div class="progress-bar-bg"><div class="progress-bar-fill" data-width="100" style="width:0%;background:var(--gradient-gold);"></div></div>
                    </div>
                    <div style="background:var(--bg-glass);border:1px solid var(--border-glass);border-radius:var(--radius-sm);padding:12px 16px;">
                        <div class="progress-label" style="margin-bottom:6px;"><span style="font-size:0.8rem;">Matric Match</span><span style="font-size:0.8rem;color:var(--text-white);">20 pts</span></div>
                        <div class="progress-bar-bg"><div class="progress-bar-fill" data-width="100" style="width:0%;"></div></div>
                    </div>
                    <div style="background:var(--bg-glass);border:1px solid var(--border-glass);border-radius:var(--radius-sm);padding:12px 16px;">
                        <div class="progress-label" style="margin-bottom:6px;"><span style="font-size:0.8rem;">Marks Bonus</span><span style="font-size:0.8rem;color:var(--text-white);">10 pts</span></div>
                        <div class="progress-bar-bg"><div class="progress-bar-fill" data-width="<?php echo $showRec['marks'] >= 80 ? 100 : ($showRec['marks'] >= 65 ? 70 : 40); ?>" style="width:0%;background:linear-gradient(135deg,#2ecc71,#27ae60);"></div></div>
                    </div>
                </div>

                <div class="status-badge <?php echo $showRec['statusClass']; ?>">
                    <i class="fas fa-circle" style="font-size:0.5rem;"></i>
                    <?php echo $showRec['status']; ?>
                </div>

                <p class="rec-programs-title">
                    <i class="fas fa-graduation-cap" style="color:var(--accent2);margin-right:8px;"></i>
                    Recommended Programs for <strong style="color:var(--text-white);"><?php echo clean($showRec['fieldName']); ?></strong>
                </p>

                <div class="programs-grid">
                    <?php foreach ($showRec['programs'] as $prog): ?>
                    <div class="program-card">
                        <i class="fas fa-chevron-right"></i>
                        <span><?php echo clean(trim($prog)); ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div style="margin-top:24px;padding-top:20px;border-top:1px solid var(--border-glass);display:flex;gap:12px;flex-wrap:wrap;">
                    <a href="<?php echo SITE_URL; ?>/career-roadmap.php" class="btn btn-secondary">
                        <i class="fas fa-road"></i> View Career Roadmap
                    </a>
                    <a href="<?php echo SITE_URL; ?>/universities.php" class="btn btn-outline">
                        <i class="fas fa-university"></i> Find Universities
                    </a>
                </div>
            </div>
            <?php endif; ?>

        </div>
    </main>
</div>

<button class="sidebar-toggle-btn" id="sidebarToggle"><i class="fas fa-bars"></i></button>

<?php include 'includes/footer.php'; ?>
