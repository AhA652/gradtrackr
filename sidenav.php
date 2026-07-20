<?php
//session_start();

/*if (!isset($_SESSION['user_email']) || $_SESSION['user_type'] != "student") {
    header("Location: login.php");
    exit();
}*/

include "database/conn.php";
$email = $_SESSION['user_email'];

// 2. Query Student Metadata Profile Records
$stmt = $conn->prepare("
    SELECT 
        student_id, name, email, phone, age, institution, 
        programme_taken, qualification_level, graduation_year, 
        location, career_goal, career_interest, preferred_industry, 
        skills, created_at 
    FROM student_profiles 
    WHERE email = ?
");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();
$stmt->close();

if (!$student) {
    die("Student profile record not found. Please contact administration.");
}

// 3. Handle Active Tab Routing Param Context (Defaults to 'profile')
$page = isset($_GET['page']) ? $_GET['page'] : 'profile';

// 4. Metric Calculations
$skills_count = !empty($student['skills']) ? count(explode(',', $student['skills'])) : 0;

// 5. Presentational Component Assets (Initials Fallback)
$studentName = $student['name'];
$name_parts = explode(' ', $studentName);
$avatar_initials = htmlspecialchars(strtoupper(substr($name_parts[0], 0, 1) . (isset($name_parts[1]) ? substr($name_parts[1], 0, 1) : '')));

// 6. Navigation Control Matrix Directory
$currentPage = basename($_SERVER['PHP_SELF']); 

$menuItems = [
    ['id' => 'student_dashboard2.php',      'label' => 'My Profile',             'icon' => '👤'],
    ['id' => 'raisec_result2.php',          'label' => 'RIASEC Result',          'icon' => '📊'],
    ['id' => 'career_recommendation2.php', 'label' => 'Career Recommendations', 'icon' => '💡'],
    ['id' => 'career_profile2.php',         'label' => 'Career Details',         'icon' => '🔍'],
    ['id' => 'skill_gap.php',              'label' => 'Skill Gap Analysis',     'icon' => '📉'],
    ['id' => 'resources.php',              'label' => 'Learning Resources',     'icon' => '📚'],
    ['id' => 'resume.php',                 'label' => 'Resume Builder',         'icon' => '📄'],
    ['id' => 'portfolio.php',              'label' => 'Portfolio',              'icon' => '💼'],
    ['id' => 'saved.php',                  'label' => 'Saved Careers',          'icon' => '❤️'],
    ['id' => 'report.php',                 'label' => 'Career Report',          'icon' => '📥'],
    ['id' => 'settings.php',               'label' => 'Settings',               'icon' => '⚙️'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GradTrackr Studio - Dashboard</title>
    <link rel="stylesheet" href="css/stylenav.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>

    </style>
</head>
<body>

    <!-- 1. VERTICAL LEFT SIDENAV SYSTEM PANEL -->
    <aside class="sidenav-panel">
        <div class="sidenav-brand">
            <h1 class="text-black fw-bold m-0"><i class="fa-solid fa-graduation-cap text-info me-2"></h1><h4></i>GradTrackr</h4>
        </div>

        <div class="sidenav-user-card">
            <div class="user-avatar-bubble"><?php echo $avatar_initials; ?></div>
            <div class="user-meta-info">
                <span class="user-meta-name"><?php echo htmlspecialchars($studentName); ?></span>
                <span class="user-meta-role"><?php echo htmlspecialchars($email); ?></span>
            </div>
        </div>

<nav class="sidenav-menu-tree">
    <?php foreach ($menuItems as $item): ?>
        <a href="<?php echo $item['id']; ?>" 
           class="sidenav-link <?php echo ($currentPage === $item['id']) ? 'active' : ''; ?>">
            <span><?php echo $item['icon']; ?></span>
            <span><?php echo $item['label']; ?></span>
        </a>
    <?php endforeach; ?>
</nav>

        <div class="sidenav-footer">
            <a href="logout.php" class="sidenav-link logout-link">
                <span>🚪</span>
                <span>Sign Out</span>
            </a>2
        </div>
    </aside>

</body>
</html>