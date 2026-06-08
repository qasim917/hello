<?php
// ============================================================
// career-roadmap.php - Dynamic Career Roadmap
// ============================================================
require_once 'includes/config.php';

$pageTitle = 'Career Roadmap';

if (!isLoggedIn()) {
    setFlash('error', 'Please log in to view your career roadmap.');
    redirect(SITE_URL . '/login.php');
}

$userId   = $_SESSION['user_id'];
$userName = $_SESSION['user_name'];

// Get latest guidance
$stmt = $conn->prepare("SELECT * FROM guidance WHERE user_id = ? ORDER BY created_at DESC LIMIT 1");
$stmt->bind_param('i', $userId);
$stmt->execute();
$result = $stmt->get_result();
$guidance = $result->num_rows > 0 ? $result->fetch_assoc() : null;
$stmt->close();

// Roadmap definitions by interest
$roadmaps = [
    'Technology' => [
        'degree'  => 'BS Computer Science / Software Engineering',
        'field'   => 'Technology & Software',
        'color'   => 'var(--accent)',
        'steps'   => [
            ['step' => 'Step 01', 'title' => 'Matric (Grade 10)', 'desc' => 'Complete Matric with Computer Science or Science group. Focus on Mathematics and Computer fundamentals. Aim for 75%+ marks.', 'duration' => '2 years', 'icon' => 'fas fa-school'],
            ['step' => 'Step 02', 'title' => 'Intermediate (Grade 11-12)', 'desc' => 'Enroll in FSc Pre-Engineering or ICS (Intermediate Computer Science). Study Physics, Mathematics, and Computer Science.', 'duration' => '2 years', 'icon' => 'fas fa-book-open'],
            ['step' => 'Step 03', 'title' => 'Entry Test Preparation', 'desc' => 'Prepare for NED, FAST, or UIT entrance exams. Practice algorithmic thinking and Mathematics.', 'duration' => '6 months', 'icon' => 'fas fa-pencil-alt'],
            ['step' => 'Step 04', 'title' => 'BS Computer Science / Software Engineering', 'desc' => 'Enroll in a 4-year BS program. Learn Programming (C++, Java, Python), Data Structures, Algorithms, Databases, and Web Development.', 'duration' => '4 years', 'icon' => 'fas fa-laptop-code'],
            ['step' => 'Step 05', 'title' => 'Internship & Projects', 'desc' => 'Work on real-world projects. Complete internships at tech companies. Build your GitHub portfolio. Learn industry-relevant frameworks.', 'duration' => '1-2 years', 'icon' => 'fas fa-briefcase'],
            ['step' => 'Step 06', 'title' => 'Junior Software Developer', 'desc' => 'Land your first job as Junior Developer, QA Engineer, or Frontend/Backend Developer. Expected salary: PKR 60,000–100,000/month.', 'duration' => '1-2 years', 'icon' => 'fas fa-code'],
            ['step' => 'Step 07', 'title' => 'Mid-Level Engineer', 'desc' => 'Grow to Mid-Level Engineer. Specialize in AI/ML, Cybersecurity, Cloud, or Mobile Development. Lead small teams.', 'duration' => '2-3 years', 'icon' => 'fas fa-cogs'],
            ['step' => 'Step 08', 'title' => 'Senior / Lead Engineer', 'desc' => 'Become a Senior Engineer, Tech Lead, or Architect. Mentor junior developers. Expected salary: PKR 300,000+/month or remote international.', 'duration' => 'Ongoing', 'icon' => 'fas fa-crown'],
        ]
    ],
    'Medical' => [
        'degree'  => 'MBBS / BDS',
        'field'   => 'Medical Sciences',
        'color'   => 'var(--accent-green)',
        'steps'   => [
            ['step' => 'Step 01', 'title' => 'Matric (Science)', 'desc' => 'Complete Matric with Science group (Biology, Chemistry, Physics). Aim for 80%+ marks for MBBS eligibility.', 'duration' => '2 years', 'icon' => 'fas fa-school'],
            ['step' => 'Step 02', 'title' => 'FSc Pre-Medical', 'desc' => 'Complete FSc with Biology, Chemistry, and Physics. Aim for 80%+ for MDCAT eligibility. Study from the beginning.', 'duration' => '2 years', 'icon' => 'fas fa-book-medical'],
            ['step' => 'Step 03', 'title' => 'MDCAT Preparation', 'desc' => 'Prepare intensively for MDCAT (Medical & Dental College Admission Test). Target score above 150/200 for top medical colleges.', 'duration' => '6 months', 'icon' => 'fas fa-stethoscope'],
            ['step' => 'Step 04', 'title' => 'MBBS Degree (5 Years)', 'desc' => 'Enroll in MBBS at Dow Medical College, JPMC, or Agha Khan. Study Anatomy, Physiology, Biochemistry, Pharmacology, and Clinical Medicine.', 'duration' => '5 years', 'icon' => 'fas fa-hospital'],
            ['step' => 'Step 05', 'title' => 'House Job (Internship)', 'desc' => 'Complete mandatory 1-year House Job at a teaching hospital. Rotate through Medicine, Surgery, Gynecology, and Pediatrics.', 'duration' => '1 year', 'icon' => 'fas fa-user-md'],
            ['step' => 'Step 06', 'title' => 'Registration & FCPS Part 1', 'desc' => 'Register with Pakistan Medical Council (PMDC). Decide on specialization and prepare for FCPS Part 1.', 'duration' => '1 year', 'icon' => 'fas fa-id-card'],
            ['step' => 'Step 07', 'title' => 'Specialization / Residency', 'desc' => 'Complete FCPS training in your chosen speciality (Surgery, Medicine, Pediatrics, etc). Train under senior consultants.', 'duration' => '4-5 years', 'icon' => 'fas fa-microscope'],
            ['step' => 'Step 08', 'title' => 'Consultant / Senior Doctor', 'desc' => 'Become a Consultant or Senior Specialist. Start private practice or join a teaching hospital. Expected income: PKR 500,000+/month.', 'duration' => 'Ongoing', 'icon' => 'fas fa-crown'],
        ]
    ],
    'Engineering' => [
        'degree'  => 'BE / BS Engineering',
        'field'   => 'Engineering',
        'color'   => 'var(--accent2)',
        'steps'   => [
            ['step' => 'Step 01', 'title' => 'Matric (Science)', 'desc' => 'Complete Matric with Science group. Focus on Physics, Chemistry, and Mathematics. Aim for 75%+ marks.', 'duration' => '2 years', 'icon' => 'fas fa-school'],
            ['step' => 'Step 02', 'title' => 'FSc Pre-Engineering', 'desc' => 'Complete FSc Pre-Engineering (Physics, Chemistry, Mathematics). Aim for 70%+ for NED or MUET entry test eligibility.', 'duration' => '2 years', 'icon' => 'fas fa-drafting-compass'],
            ['step' => 'Step 03', 'title' => 'Entry Test (ECAT/NED)', 'desc' => 'Prepare for ECAT or university-specific engineering entry tests. Focus on Physics, Mathematics, and English.', 'duration' => '6 months', 'icon' => 'fas fa-pencil-alt'],
            ['step' => 'Step 04', 'title' => 'BE / BS Engineering (4 Years)', 'desc' => 'Enroll in Civil, Mechanical, Electrical, or Software Engineering at NED, MUET, or Mehran University.', 'duration' => '4 years', 'icon' => 'fas fa-hard-hat'],
            ['step' => 'Step 05', 'title' => 'Engineering Internship', 'desc' => 'Complete internships at NESPAK, PTCL, K-Electric, or PSO. Gain hands-on field experience and professional exposure.', 'duration' => '6-12 months', 'icon' => 'fas fa-briefcase'],
            ['step' => 'Step 06', 'title' => 'Junior Engineer', 'desc' => 'Join as Junior or Graduate Engineer. Work on design, construction, maintenance, or electrical systems projects.', 'duration' => '2-3 years', 'icon' => 'fas fa-tools'],
            ['step' => 'Step 07', 'title' => 'Professional Engineer (PEng)', 'desc' => 'Register with Pakistan Engineering Council (PEC). Get PEng status. Lead engineering projects independently.', 'duration' => '3-5 years', 'icon' => 'fas fa-award'],
            ['step' => 'Step 08', 'title' => 'Senior Engineer / Director', 'desc' => 'Reach Senior Engineer, Project Manager, or Technical Director level. Expected salary: PKR 200,000–500,000/month.', 'duration' => 'Ongoing', 'icon' => 'fas fa-crown'],
        ]
    ],
    'Business' => [
        'degree'  => 'BBA / B.Com',
        'field'   => 'Business & Commerce',
        'color'   => 'var(--accent3)',
        'steps'   => [
            ['step' => 'Step 01', 'title' => 'Matric (Commerce or Science)', 'desc' => 'Complete Matric with Commerce or Science group. Focus on Mathematics, English, and Business concepts.', 'duration' => '2 years', 'icon' => 'fas fa-school'],
            ['step' => 'Step 02', 'title' => 'Intermediate (I.Com / FA)', 'desc' => 'Enroll in I.Com (Commerce) or FA (Arts). Study Accounting, Economics, and Business Studies.', 'duration' => '2 years', 'icon' => 'fas fa-book'],
            ['step' => 'Step 03', 'title' => 'BBA / B.Com Admission', 'desc' => 'Apply to IBA, LUMS, or UIT for BBA. Prepare for admission tests. Strong communication skills are key.', 'duration' => '6 months', 'icon' => 'fas fa-file-alt'],
            ['step' => 'Step 04', 'title' => 'BBA / B.Com (4 Years)', 'desc' => 'Study Marketing, Finance, Accounting, Human Resources, Supply Chain, and Business Strategy at an accredited university.', 'duration' => '4 years', 'icon' => 'fas fa-chart-line'],
            ['step' => 'Step 05', 'title' => 'MBA / Professional Certification', 'desc' => 'Pursue MBA or professional certifications like ACCA, CFA, or CIMA for advanced career prospects.', 'duration' => '2 years', 'icon' => 'fas fa-certificate'],
            ['step' => 'Step 06', 'title' => 'Business Analyst / Executive', 'desc' => 'Start as Business Analyst, Marketing Executive, Accountant, or HR Specialist. Build industry connections.', 'duration' => '2-3 years', 'icon' => 'fas fa-briefcase'],
            ['step' => 'Step 07', 'title' => 'Manager / Team Lead', 'desc' => 'Rise to Manager or Team Lead position. Lead departments, manage budgets, and develop business strategies.', 'duration' => '3-5 years', 'icon' => 'fas fa-user-tie'],
            ['step' => 'Step 08', 'title' => 'Director / C-Suite Executive', 'desc' => 'Reach Director, VP, or C-Level (CEO, CFO, CMO) position. Expected salary: PKR 500,000–2,000,000+/month.', 'duration' => 'Ongoing', 'icon' => 'fas fa-crown'],
        ]
    ],
    'default' => [
        'degree'  => 'Bachelor\'s Degree',
        'field'   => 'Your Chosen Field',
        'color'   => 'var(--accent)',
        'steps'   => [
            ['step' => 'Step 01', 'title' => 'Matric (Grade 10)', 'desc' => 'Complete your Matric examination in your chosen group. Build a strong foundation in your preferred subjects.', 'duration' => '2 years', 'icon' => 'fas fa-school'],
            ['step' => 'Step 02', 'title' => 'Intermediate (Grade 11-12)', 'desc' => 'Complete Intermediate (FSc/FA/I.Com/ICS) based on your chosen field. Maintain strong academic performance.', 'duration' => '2 years', 'icon' => 'fas fa-book-open'],
            ['step' => 'Step 03', 'title' => 'University Admission', 'desc' => 'Prepare for university entry tests and admissions. Research universities offering your desired programs.', 'duration' => '6 months', 'icon' => 'fas fa-pencil-alt'],
            ['step' => 'Step 04', 'title' => 'Bachelor\'s Degree (4 Years)', 'desc' => 'Complete your 4-year bachelor\'s degree program. Focus on academic excellence and building relevant skills.', 'duration' => '4 years', 'icon' => 'fas fa-graduation-cap'],
            ['step' => 'Step 05', 'title' => 'Internship & Experience', 'desc' => 'Gain practical experience through internships and part-time work. Build your professional network.', 'duration' => '1-2 years', 'icon' => 'fas fa-briefcase'],
            ['step' => 'Step 06', 'title' => 'Junior Position', 'desc' => 'Start your career in an entry-level position in your chosen field. Learn from experienced professionals.', 'duration' => '2-3 years', 'icon' => 'fas fa-user'],
            ['step' => 'Step 07', 'title' => 'Mid-Level Professional', 'desc' => 'Advance to a mid-level role with increased responsibilities. Consider postgraduate education or certifications.', 'duration' => '3-5 years', 'icon' => 'fas fa-chart-line'],
            ['step' => 'Step 08', 'title' => 'Senior Professional', 'desc' => 'Reach a senior position in your field. Lead teams, mentor juniors, and contribute to major projects.', 'duration' => 'Ongoing', 'icon' => 'fas fa-crown'],
        ]
    ],
];

$interest = $guidance ? $guidance['area_of_interest'] : 'default';
$roadmap  = isset($roadmaps[$interest]) ? $roadmaps[$interest] : $roadmaps['default'];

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
            <a href="<?php echo SITE_URL; ?>/dashboard.php">
                <i class="fas fa-th-large"></i> Dashboard
            </a>
            <div class="sidebar-section-title">Guidance</div>
            <a href="<?php echo SITE_URL; ?>/dashboard.php#guidanceForm">
                <i class="fas fa-clipboard-list"></i> Guidance Form
            </a>
            <a href="<?php echo SITE_URL; ?>/dashboard.php#recommendationResult">
                <i class="fas fa-star"></i> Recommendations
            </a>
            <div class="sidebar-section-title">Explore</div>
            <a href="<?php echo SITE_URL; ?>/career-roadmap.php" class="active">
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

    <!-- Main Content -->
    <main class="dashboard-main">
        <div class="dashboard-topbar">
            <h1><i class="fas fa-road" style="color:<?php echo $roadmap['color']; ?>;margin-right:10px;"></i>Career Roadmap</h1>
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

        <?php if (!$guidance): ?>
        <div style="text-align:center;padding:60px 20px;background:var(--bg-card);border:1px solid var(--border-glass);border-radius:var(--radius-xl);backdrop-filter:blur(16px);">
            <i class="fas fa-clipboard-list" style="font-size:3rem;color:var(--text-muted);opacity:0.4;margin-bottom:20px;display:block;"></i>
            <h3 style="color:var(--text-white);margin-bottom:12px;">No Guidance Data Found</h3>
            <p style="color:var(--text-muted);margin-bottom:24px;">Fill out the guidance form first to generate your personalized career roadmap.</p>
            <a href="<?php echo SITE_URL; ?>/dashboard.php#guidanceForm" class="btn btn-primary">
                <i class="fas fa-clipboard-list"></i> Fill Guidance Form
            </a>
        </div>
        <?php else: ?>

        <!-- Field Info Card -->
        <div style="background:linear-gradient(135deg,rgba(15,52,96,0.5),rgba(0,0,0,0.3));border:1px solid var(--border-glass);border-radius:var(--radius-lg);padding:28px 32px;margin-bottom:48px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:20px;backdrop-filter:blur(16px);">
            <div>
                <div style="font-family:var(--font-mono);font-size:0.75rem;color:<?php echo $roadmap['color']; ?>;text-transform:uppercase;letter-spacing:1.5px;margin-bottom:8px;">Recommended Field</div>
                <h2 style="color:var(--text-white);font-size:1.4rem;font-weight:800;"><?php echo clean($roadmap['field']); ?></h2>
                <p style="color:var(--text-muted);font-size:0.88rem;margin-top:4px;"><?php echo clean($roadmap['degree']); ?></p>
            </div>
            <div style="display:flex;gap:24px;flex-wrap:wrap;">
                <div style="text-align:center;">
                    <div style="color:var(--text-white);font-size:1.4rem;font-weight:800;font-family:var(--font-mono);"><?php echo count($roadmap['steps']); ?></div>
                    <div style="color:var(--text-muted);font-size:0.78rem;text-transform:uppercase;letter-spacing:0.5px;">Career Steps</div>
                </div>
                <div style="text-align:center;">
                    <div style="color:var(--text-white);font-size:1.4rem;font-weight:800;font-family:var(--font-mono);"><?php echo $guidance['compatibility_score']; ?>%</div>
                    <div style="color:var(--text-muted);font-size:0.78rem;text-transform:uppercase;letter-spacing:0.5px;">Compatibility</div>
                </div>
                <div style="text-align:center;">
                    <div style="color:var(--text-white);font-size:1.4rem;font-weight:800;font-family:var(--font-mono);">~15</div>
                    <div style="color:var(--text-muted);font-size:0.78rem;text-transform:uppercase;letter-spacing:0.5px;">Years Journey</div>
                </div>
            </div>
        </div>

        <!-- Timeline -->
        <div class="roadmap-timeline">
            <?php foreach ($roadmap['steps'] as $idx => $step): ?>
            <div class="roadmap-item">
                <div class="roadmap-item-content">
                    <div class="roadmap-step-tag"><?php echo $step['step']; ?></div>
                    <h3>
                        <i class="<?php echo $step['icon']; ?>" style="color:<?php echo $roadmap['color']; ?>;margin-right:8px;"></i>
                        <?php echo clean($step['title']); ?>
                    </h3>
                    <p><?php echo clean($step['desc']); ?></p>
                    <span class="duration">
                        <i class="fas fa-clock"></i>
                        <?php echo clean($step['duration']); ?>
                    </span>
                </div>
                <div class="roadmap-dot" style="background:<?php echo ($idx % 2 === 0) ? 'var(--gradient-accent)' : 'var(--gradient-blue)'; ?>;">
                    <?php echo $idx + 1; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Actions -->
        <div style="text-align:center;margin-top:60px;">
            <a href="<?php echo SITE_URL; ?>/universities.php" class="btn btn-secondary btn-lg">
                <i class="fas fa-university"></i> Find Universities for This Path
            </a>
            <a href="<?php echo SITE_URL; ?>/dashboard.php" class="btn btn-outline btn-lg" style="margin-left:16px;">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>

        <?php endif; ?>
        </div>
    </main>
</div>

<button class="sidebar-toggle-btn" id="sidebarToggle"><i class="fas fa-bars"></i></button>

<?php include 'includes/footer.php'; ?>