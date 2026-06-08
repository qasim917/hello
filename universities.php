<?php
// ============================================================
// universities.php - Matching Universities in Pakistan
// ============================================================
require_once 'includes/config.php';

$pageTitle = 'Universities';

if (!isLoggedIn()) {
    setFlash('error', 'Please log in to view matching universities.');
    redirect(SITE_URL . '/login.php');
}

$userId   = $_SESSION['user_id'];
$userName = $_SESSION['user_name'];

// Get latest guidance record
$stmt = $conn->prepare("SELECT * FROM guidance WHERE user_id = ? ORDER BY created_at DESC LIMIT 1");
$stmt->bind_param('i', $userId);
$stmt->execute();
$result   = $stmt->get_result();
$guidance = $result->num_rows > 0 ? $result->fetch_assoc() : null;
$stmt->close();

// Universities data
$universities = [
    // Technology
    ['name' => 'FAST NUCES', 'location' => 'Karachi, Islamabad, Lahore, Peshawar', 'category' => 'Technology', 'programs' => ['BS Computer Science', 'Software Engineering', 'Artificial Intelligence', 'Cyber Security', 'Data Science'], 'rating' => '4.8', 'type' => 'Private', 'icon' => 'fas fa-laptop-code'],
    ['name' => 'COMSATS University', 'location' => 'Islamabad, Lahore, Abbottabad', 'category' => 'Technology', 'programs' => ['BS Computer Science', 'Software Engineering', 'Data Science', 'Information Technology'], 'rating' => '4.6', 'type' => 'Public', 'icon' => 'fas fa-server'],
    ['name' => 'ITU – Information Technology University', 'location' => 'Lahore, Punjab', 'category' => 'Technology', 'programs' => ['BS Computer Science', 'Software Engineering', 'Artificial Intelligence'], 'rating' => '4.5', 'type' => 'Public', 'icon' => 'fas fa-brain'],

    // Engineering
    ['name' => 'NUST – National University of Sciences & Tech', 'location' => 'Islamabad, Rawalpindi, Karachi', 'category' => 'Engineering', 'programs' => ['Mechanical Engineering', 'Electrical Engineering', 'Civil Engineering', 'Software Engineering'], 'rating' => '4.8', 'type' => 'Public', 'icon' => 'fas fa-drafting-compass'],
    ['name' => 'NED University of Engineering & Technology', 'location' => 'Karachi, Sindh', 'category' => 'Engineering', 'programs' => ['Civil Engineering', 'Mechanical Engineering', 'Electrical Engineering', 'Chemical Engineering'], 'rating' => '4.6', 'type' => 'Public', 'icon' => 'fas fa-tools'],
    ['name' => 'UET Lahore', 'location' => 'Lahore, Punjab', 'category' => 'Engineering', 'programs' => ['Electrical Engineering', 'Mechanical Engineering', 'Civil Engineering', 'Mechatronics'], 'rating' => '4.5', 'type' => 'Public', 'icon' => 'fas fa-cog'],

    // Medical
    ['name' => 'Aga Khan University (AKU)', 'location' => 'Karachi, Sindh', 'category' => 'Medical', 'programs' => ['MBBS', 'BDS', 'BSc Nursing', 'Biomedical Sciences'], 'rating' => '4.9', 'type' => 'Private', 'icon' => 'fas fa-hospital'],
    ['name' => 'Dow University of Health Sciences (DUHS)', 'location' => 'Karachi, Sindh', 'category' => 'Medical', 'programs' => ['MBBS', 'BDS', 'Doctor of Pharmacy (Pharm-D)', 'Nursing'], 'rating' => '4.7', 'type' => 'Public', 'icon' => 'fas fa-stethoscope'],
    ['name' => 'King Edward Medical University', 'location' => 'Lahore, Punjab', 'category' => 'Medical', 'programs' => ['MBBS', 'BDS', 'Doctor of Physiotherapy (DPT)'], 'rating' => '4.8', 'type' => 'Public', 'icon' => 'fas fa-heartbeat'],

    // Business
    ['name' => 'IBA Karachi', 'location' => 'Karachi, Sindh', 'category' => 'Business', 'programs' => ['BBA', 'BS Accounting & Finance', 'BS Social Sciences', 'BS Economics'], 'rating' => '4.8', 'type' => 'Public', 'icon' => 'fas fa-chart-line'],
    ['name' => 'LUMS – Lahore University of Management Sciences', 'location' => 'Lahore, Punjab', 'category' => 'Business', 'programs' => ['BBA (Hons)', 'BS Economics', 'BS Management Science', 'Accounting & Finance'], 'rating' => '4.9', 'type' => 'Private', 'icon' => 'fas fa-briefcase'],
    ['name' => 'SZABIST', 'location' => 'Karachi, Islamabad, Larkana', 'category' => 'Business', 'programs' => ['BBA', 'BS Accounting & Finance', 'BS Entrepreneurship'], 'rating' => '4.3', 'type' => 'Private', 'icon' => 'fas fa-user-tie'],

    // Arts & Design
    ['name' => 'Indus Valley School of Art & Architecture', 'location' => 'Karachi, Sindh', 'category' => 'Arts & Design', 'programs' => ['Fine Arts', 'Graphic Design', 'Architecture', 'Interior Design', 'Fashion Design'], 'rating' => '4.7', 'type' => 'Private', 'icon' => 'fas fa-palette'],
    ['name' => 'NCA – National College of Arts', 'location' => 'Lahore, Rawalpindi', 'category' => 'Arts & Design', 'programs' => ['Fine Arts', 'Graphic Design', 'Architecture', 'Textile Design', 'Product Design'], 'rating' => '4.8', 'type' => 'Public', 'icon' => 'fas fa-paint-brush'],
    ['name' => 'University of Karachi – Visual Studies', 'location' => 'Karachi, Sindh', 'category' => 'Arts & Design', 'programs' => ['Graphic Design', 'Fine Arts', 'Industrial Design', 'Architecture'], 'rating' => '4.2', 'type' => 'Public', 'icon' => 'fas fa-pen-nib'],
];

// Determine default filter
$activeFilter = 'all';
$recField     = '';
$recMatched   = false;

if ($guidance) {
    $recField = $guidance['area_of_interest'];
    $validCategories = ['Technology', 'Medical', 'Engineering', 'Business', 'Arts & Design'];
    if (in_array($recField, $validCategories)) {
        $activeFilter = $recField;
        $recMatched   = true;
    }
}

include 'includes/header.php';
?>

<div class="dashboard-layout">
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
            <a href="<?php echo SITE_URL; ?>/dashboard.php"><i class="fas fa-th-large"></i> Dashboard</a>
            <div class="sidebar-section-title">Guidance</div>
            <a href="<?php echo SITE_URL; ?>/dashboard.php#guidanceForm"><i class="fas fa-clipboard-list"></i> Guidance Form</a>
            <a href="<?php echo SITE_URL; ?>/dashboard.php#recommendationResult"><i class="fas fa-star"></i> Recommendations</a>
            <div class="sidebar-section-title">Explore</div>
            <a href="<?php echo SITE_URL; ?>/career-roadmap.php"><i class="fas fa-road"></i> Career Roadmap</a>
            <a href="<?php echo SITE_URL; ?>/universities.php" class="active"><i class="fas fa-university"></i> Universities</a>
        </nav>
        <div class="sidebar-footer">
            <a href="<?php echo SITE_URL; ?>/logout.php"><i class="fas fa-sign-out-alt"></i> Log Out</a>
        </div>
    </aside>

    <div class="overlay" id="sidebarOverlay"></div>

    <main class="dashboard-main">
        <div class="dashboard-topbar">
            <h1><i class="fas fa-university" style="color:var(--accent2);margin-right:10px;"></i>Universities</h1>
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

            <?php if ($recMatched): ?>
            <div style="background:linear-gradient(135deg,rgba(15,52,96,0.5),rgba(0,180,216,0.1));border:1px solid var(--border-glass);border-radius:var(--radius-md);padding:20px 24px;margin-bottom:28px;display:flex;align-items:center;gap:16px;backdrop-filter:blur(16px);">
                <div style="width:48px;height:48px;background:rgba(0,180,216,0.15);border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--accent2);font-size:1.2rem;flex-shrink:0;">
                    <i class="fas fa-magic"></i>
                </div>
                <div>
                    <h4 style="color:var(--text-white);font-size:0.95rem;font-weight:700;margin-bottom:4px;">Guidance Match Active</h4>
                    <p style="color:var(--text-muted);font-size:0.85rem;">Based on your guidance form, your recommended area is <strong style="color:var(--accent2);"><?php echo clean($recField); ?></strong>. We've pre-filtered matching universities for you.</p>
                </div>
            </div>
            <?php endif; ?>

            <!-- Filter Bar -->
            <!-- PHP sets data-active-filter; JS reads it on load and applies the initial filter -->
            <div class="filter-bar" id="filterBar" data-active="<?php echo htmlspecialchars($activeFilter); ?>">
                <?php
                $categories = [
                    'all'           => 'All Fields',
                    'Technology'    => 'Technology & CS',
                    'Medical'       => 'Medical Sciences',
                    'Engineering'   => 'Engineering',
                    'Business'      => 'Business & Commerce',
                    'Arts & Design' => 'Arts & Design',
                ];
                foreach ($categories as $catKey => $catLabel) {
                    $activeClass = ($activeFilter === $catKey) ? 'active' : '';
                    echo '<button class="filter-btn ' . $activeClass . '" data-filter="' . htmlspecialchars($catKey) . '">' . htmlspecialchars($catLabel) . '</button>';
                }
                ?>
            </div>

            <!-- Universities Grid – ALL cards rendered; JS handles show/hide via .hidden -->
            <div class="universities-grid" id="universitiesGrid">
                <?php foreach ($universities as $uni): ?>
                <div class="uni-card" data-category="<?php echo htmlspecialchars($uni['category']); ?>">
                    <div class="uni-card-header">
                        <div class="uni-logo">
                            <i class="<?php echo $uni['icon']; ?>"></i>
                        </div>
                        <div class="uni-info">
                            <h3><?php echo clean($uni['name']); ?></h3>
                            <div class="uni-location">
                                <i class="fas fa-map-marker-alt"></i>
                                <span><?php echo clean($uni['location']); ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="uni-programs-title">Key Programs:</div>
                    <div class="uni-program-tags">
                        <?php foreach ($uni['programs'] as $prog): ?>
                            <span class="uni-program-tag"><?php echo clean($prog); ?></span>
                        <?php endforeach; ?>
                    </div>
                    <div class="uni-card-footer">
                        <div class="uni-rating">
                            <i class="fas fa-star"></i>
                            <span><?php echo $uni['rating']; ?> / 5.0</span>
                        </div>
                        <span class="uni-type-badge"><?php echo clean($uni['type']); ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <div style="text-align:center;margin-top:48px;">
                <a href="<?php echo SITE_URL; ?>/dashboard.php" class="btn btn-outline">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </a>
            </div>

        </div>
    </main>
</div>

<button class="sidebar-toggle-btn" id="sidebarToggle"><i class="fas fa-bars"></i></button>

<?php include 'includes/footer.php'; ?>
