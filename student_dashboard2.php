<?php
session_start();

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

include "database/conn.php";
$email = $_SESSION['user_email'];

// 1. GET STUDENT PROFILE & RIASEC SCORE VIA INNER JOIN
$stmt = $conn->prepare("
    SELECT 
        sp.student_id, 
        sp.name, 
        sp.programme_taken, 
        sp.skills, 
        sp.institution, 
        sp.career_interest, 
        rr.investigative AS score_investigative 
    FROM student_profiles sp
    LEFT JOIN riasec_results rr ON sp.email = rr.student_email 
    WHERE sp.email = ?
");
$stmt->bind_param("s", $email);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

if (!$row) {
    die("Student profile not found");
}

$student_id = $row['student_id'];

// Parse Name Initials for Avatar
$name_parts = explode(' ', $row['name']);
$avatar_initials = htmlspecialchars(strtoupper(substr($name_parts[0], 0, 1) . (isset($name_parts[1]) ? substr($name_parts[1], 0, 1) : '')));

// 2. Set Status Readout Conditions (Now correctly maps to the joined table value)
$profile_completion_ok   = true; 
$skills_assessment_ok     = (isset($row['score_investigative']) && $row['score_investigative'] > 0) ? true : false;
$course_progress_percent  = 60; 
$industry_connections_ok  = false;

// 3. Compute Real-time Career Readiness Metric
$readiness_score = 0;
if ($profile_completion_ok)   $readiness_score += 25;
if ($skills_assessment_ok)     $readiness_score += 25;
if ($course_progress_percent)  $readiness_score += ($course_progress_percent / 100) * 25;
if ($industry_connections_ok)  $readiness_score += 25;
$readiness_score = round($readiness_score);

// Determine User Choice Parameter
$selected_interest = !empty($row['interest_field']) ? $row['interest_field'] : 'Software Engineering';

// Initialize container array
$recommended_courses = [];

// Prepare query using the selected interest path
$course_stmt = $conn->prepare("SELECT title, description as `desc`, duration as timeline, level, icon, icon_bg as bg FROM micro_courses WHERE target_trait = ? LIMIT 4");
$course_stmt->bind_param("s", $selected_interest);
$course_stmt->execute();
$courses_result = $course_stmt->get_result();

if ($courses_result && $courses_result->num_rows > 0) {
    while($course = $courses_result->fetch_assoc()) {
        $course['time'] = $course['timeline'] . " &bull; " . $course['level'];
        $recommended_courses[] = $course;
    }
} else {
    // Fallback if table data isn't loaded completely yet
    $recommended_courses = [
        ['title' => 'Full-Stack Web Engineering', 'desc' => 'Build responsive structural applications using modern tech.', 'time' => '8 weeks &bull; Beginner', 'icon' => '💻', 'bg' => 'icon-bg-cyan'],
        ['title' => 'Microservices Architecture', 'desc' => 'Learn containerization, Docker orchestration, and REST API pipelines.', 'time' => '6 weeks &bull; Intermediate', 'icon' => '🌐', 'bg' => 'icon-bg-green']
    ];
}
$course_stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - GradTrackr</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-slate: #f8fafc;
            --card-bg: #ffffff;
            --text-main: #0f172a;
            --text-secondary: #64748b;
            --border-ui: #f1f5f9;
            --primary-teal: #02a9cb;
            --accent-purple: #a21caf;
            --badge-green: #22c55e;
            --badge-blue: #3b82f6;
            --badge-orange: #f97316;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--bg-slate);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

/* 1. Parent Wrapper: Set fixed viewport restrictions */
.app-layout-wrapper {
    display: flex;
    width: 100vw;
    height: 100vh;      /* Lock the outer wrapper to the screen height */
    overflow: hidden;    /* Prevent the entire page/window from scrolling double */
}

/* 2. Sidenav: Keep it locked inside the viewport */
/* (Adjust this class name if your sidebar wrapper uses a different name) */
.sidenav-container {
    width: 260px;        /* Or whatever your current sidebar width is */
    height: 100%;
    flex-shrink: 0;      /* Don't let the main view squash the sidebar */
}

/* 3. The Main Workspace: Force independent scrolling */
.main-workspace-view {
    flex-grow: 1;        /* Take up all remaining horizontal space */
    height: 100%;        /* Match the parent wrapper height */
    overflow-y: auto;    /* <-- THIS IS THE MAGIC: Enables vertical scrolling inside main only */
    overflow-x: hidden;  /* Prevent unwanted horizontal shifting */
    
    /* Optional: Optional design polish */
    padding: 2rem;
    background-color: #f8fafc; 
}


.main-workspace-view p, 
.main-workspace-view .student-meta {
    margin-bottom: 1rem; /* Gives breathing room between text sections */
}


        .navbar {
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 1rem 4rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo-area {
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }

        .logo-icon {
            width: 24px;
            height: 24px;
            background-color: var(--primary-teal);
            border-radius: 6px;
        }

        .logo-text {
            font-weight: 700;
            font-size: 1.2rem;
            color: #0f172a;
        }

        .back-home {
            color: #475569;
            text-decoration: none;
            font-size: 0.85rem;
        }

        .dashboard-container {
            max-width: 1140px;
            width: 100%;
            margin: 2.5rem auto;
            padding: 0 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }

        .dashboard-title {
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--text-main);
        }

        .top-row-grid {
            display: grid;
            grid-template-columns: 1.1fr 1fr 1fr;
            gap: 1.5rem;
        }

        @media (max-width: 900px) {
            .top-row-grid {
                grid-template-columns: 1fr;
            }
        }

        .ui-card {
            background-color: var(--card-bg);
            border-radius: 20px;
            padding: 1.75rem;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.015);
            border: 1px solid var(--border-ui);
            display: flex;
            flex-direction: column;
        }

        .card-heading {
            font-size: 1rem;
            font-weight: 600;
            color: var(--text-main);
            margin-bottom: 1.25rem;
        }

        .profile-identity-block {
            align-items: center;
            text-align: center;
        }

        .avatar-circle {
            width: 64px;
            height: 64px;
            background-color: #00acc1;
            color: #ffffff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 1.35rem;
            margin-bottom: 1rem;
        }

        .student-name {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 0.25rem;
        }

        .student-meta {
            font-size: 0.85rem;
            color: var(--text-secondary);
            line-height: 1.4;
        }

        .badges-wrapper {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            justify-content: center;
            margin-top: 1.25rem;
            width: 100%;
        }

        .badge-item {
            font-size: 0.75rem;
            font-weight: 500;
            padding: 0.35rem 0.65rem;
            border-radius: 999px;
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }
        .bg-teal { background-color: #e0f7fa; color: #006064; }
        .bg-blue { background-color: #e8f0fe; color: #1a73e8; }
        .bg-green { background-color: #e8f5e9; color: #2e7d32; }

        .readiness-percentage-hero {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary-teal);
            text-align: center;
            margin: 0.5rem 0;
        }

        .readiness-track {
            background-color: #f1f5f9;
            height: 8px;
            border-radius: 999px;
            width: 100%;
            overflow: hidden;
            margin-bottom: 1rem;
        }

        .readiness-fill {
            height: 100%;
            background-color: var(--primary-teal);
            border-radius: 999px;
        }

        .readiness-helper-text {
            font-size: 0.8rem;
            color: var(--text-secondary);
            text-align: center;
            margin-bottom: 1.25rem;
        }

        .metrics-checklist {
            display: flex;
            flex-direction: column;
            gap: 0.65rem;
        }

        .checklist-row {
            display: flex;
            justify-content: space-between;
            font-size: 0.85rem;
            color: var(--text-main);
        }

        .checklist-label {
            color: #1e293b;
            font-weight: 400;
        }

        .checklist-status {
            font-weight: 500;
        }
        .status-ok { color: var(--badge-green); }
        .status-pending { color: #94a3b8; }
        .status-warn { color: #eab308; }

        .actions-stack {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .action-item-card {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 0.9rem 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
            color: var(--text-main);
            transition: background-color 0.15s ease;
        }

        .action-item-card:hover {
            background-color: var(--bg-slate);
        }

        .action-icon-bubble {
            font-size: 1.1rem;
        }

        .action-info {
            display: flex;
            flex-direction: column;
        }

        .action-main-title {
            font-size: 0.85rem;
            font-weight: 600;
            color: #1e293b;
        }

        .action-desc-meta {
            font-size: 0.75rem;
            color: var(--text-secondary);
            margin-top: 0.1rem;
        }

        .section-wrapper {
            display: flex;
            flex-direction: column;
        }

        .courses-row-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.25rem;
            margin-top: 1rem;
        }

        .course-card-item {
            border: 1px solid var(--border-ui);
            border-radius: 16px;
            padding: 1.5rem;
            background-color: #ffffff;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.005);
        }

        .course-card-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            margin-bottom: 0.25rem;
        }
        .icon-bg-cyan { background-color: #e0f7fa; color: #00b8d4; }
        .icon-bg-green { background-color: #e8f5e9; color: #00c853; }
        .icon-bg-orange { background-color: #fff3e0; color: #ff6d00; }
        .icon-bg-purple { background-color: #f3e5f5; color: #aa00ff; }

        .course-card-title {
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--text-main);
        }

        .course-card-desc {
            font-size: 0.8rem;
            color: var(--text-secondary);
            line-height: 1.4;
        }

        .course-card-timeline {
            font-size: 0.75rem;
            color: #94a3b8;
            margin-top: 0.5rem;
            font-weight: 500;
        }

        .upsell-marketing-banners {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            margin-top: 1rem;
        }

        .marketing-banner-card {
            border-radius: 16px;
            padding: 1.5rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #ffffff;
        }

        .banner-teal { background-color: var(--primary-teal); }
        .banner-purple { background-color: #b91c1c; background: linear-gradient(135deg, #d946ef 0%, #a21caf 100%); }

        .banner-info-block {
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
        }

        .banner-emblem-title {
            font-size: 1.1rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .banner-pitch-text {
            font-size: 0.85rem;
            opacity: 0.9;
        }

        .banner-bullets-readout {
            font-size: 0.8rem;
            opacity: 0.85;
            word-spacing: 0.1rem;
        }

        .banner-pricing-action {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 0.5rem;
        }

        .price-tag-display {
            text-align: right;
        }

        .price-currency {
            font-size: 1.35rem;
            font-weight: 700;
        }

        .price-period {
            font-size: 0.75rem;
            opacity: 0.8;
        }

        .btn-upgrade-action {
            background-color: #ffffff;
            color: var(--text-main);
            border: none;
            padding: 0.5rem 1.25rem;
            font-size: 0.85rem;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            transition: opacity 0.15s ease;
        }

        .btn-upgrade-action:hover {
            opacity: 0.95;
        }
    </style>
</head>
<body>

    <div class="app-layout-wrapper">
        
        <!-- SIDENAV STRUCTURAL INCLUSION -->
        <?php include "sidenav.php"; ?>

        <!-- WORKSPACE PANEL CONTENT WINDOW -->
        <main class="main-workspace-view">
            <h1 class="dashboard-title" style="color:#00a8cc;" >My Profile</h1>     

                <div class="top-row-grid">
                    
                    <div class="ui-card profile-identity-block">
                        <div class="avatar-circle"><?php echo $avatar_initials; ?></div>
                        <h2 class="student-name"><?php echo htmlspecialchars($row['name']); ?></h2>
                        <p class="student-meta"><?php echo htmlspecialchars($row['programme_taken']); ?></p>
                        <p class="student-meta"><?php echo isset($row['institution']) ? htmlspecialchars($row['institution']) : ''; ?></p>
                        
                        <div class="badges-wrapper">
                            <?php if ($profile_completion_ok): ?><span class="badge-item bg-teal">📜 Profile Complete</span><?php endif; ?>
                            <?php if ($skills_assessment_ok): ?><span class="badge-item bg-blue">📊 Assessment Done</span><?php endif; ?>
                            <?php if ($course_progress_percent > 0): ?><span class="badge-item bg-green">🚀 Course Started</span><?php endif; ?>
                        </div>
                    </div>

                    <div class="ui-card">
                        <h3 class="card-heading">Career Readiness</h3>
                        <div class="readiness-percentage-hero"><?php echo $readiness_score; ?>%</div>
                        
                        <div class="readiness-track">
                            <div class="readiness-fill" style="width: <?php echo $readiness_score; ?>%;"></div>
                        </div>
                        
                        <p class="readiness-helper-text">Good progress! Complete 2 more courses to reach 85%</p>
                        
                        <div class="metrics-checklist">
                            <div class="checklist-row">
                                <span class="checklist-label">Profile Completion</span>
                                <span class="checklist-status status-ok">&#10003; 100%</span>
                            </div>
                            <div class="checklist-row">
                                <span class="checklist-label">Skills Assessment</span>
                                <span class="checklist-status status-ok">&#10003; 100%</span>
                            </div>
                            <div class="checklist-row">
                                <span class="checklist-label">Course Progress</span>
                                <span class="checklist-status status-warn">&#9203; <?php echo $course_progress_percent; ?>%</span>
                            </div>
                            <div class="checklist-row">
                                <span class="checklist-label">Industry Connections</span>
                                <span class="checklist-status status-pending">&#9675; 0%</span>
                            </div>
                        </div>
                    </div>

                    <div class="ui-card">
                        <h3 class="card-heading">Quick Actions</h3>
                        <div class="actions-stack">
                            
                            <!-- Fixed: changed $profile_id to $student_id -->
                            <a href="career_profile.php?id=<?php echo $student_id; ?>" class="action-item-card">
                                <span class="action-icon-bubble">📚</span>
                                <div class="action-info">
                                    <span class="action-main-title">Continue Learning</span>
                                    <span class="action-desc-meta">Python Programming - Lesson 4</span>
                                </div>
                            </a>

                            <a href="#" class="action-item-card">
                                <span class="action-icon-bubble">👥</span>
                                <div class="action-info">
                                    <span class="action-main-title">Connect with Alumni</span>
                                    <span class="action-desc-meta">Find mentors in your field</span>
                                </div>
                            </a>

                            <a href="#" class="action-item-card">
                                <span class="action-icon-bubble">💼</span>
                                <div class="action-info">
                                    <span class="action-main-title">Browse Opportunities</span>
                                    <span class="action-desc-meta">3 new internships available</span>
                                </div>
                            </a>

                        </div>
                    </div>

                </div>

                <div class="section-wrapper">
                    <h3 class="card-heading" style="margin-bottom: 0; display: flex; align-items: center; gap: 0.5rem;">
                        Recommended Micro-Courses for You 
                        <span style="font-size: 0.8rem; color: var(--primary-teal); font-weight: 600; background: #e0f7fa; padding: 0.25rem 0.75rem; border-radius: 999px;">
                            🎯 <?php echo htmlspecialchars($selected_interest); ?> Path
                        </span>
                    </h3>
                    
                    <div class="courses-row-grid">
                        
                        <?php foreach ($recommended_courses as $course): ?>
                        <div class="course-card-item">
                            <div class="course-card-icon <?php echo htmlspecialchars($course['bg'] ?? 'icon-bg-cyan'); ?>">
                                <?php echo htmlspecialchars($course['icon']); ?>
                            </div>
                            <h4 class="course-card-title"><?php echo htmlspecialchars($course['title']); ?></h4>
                            <p class="course-card-desc"><?php echo htmlspecialchars($course['desc']); ?></p>
                            <span class="course-card-timeline"><?php echo $course['time']; ?></span>
                        </div>
                        <?php endforeach; ?>

                    </div>
                </div>

                <div class="upsell-marketing-banners">
                    
                    <div class="marketing-banner-card banner-teal">
                        <div class="banner-info-block">
                            <h4 class="banner-emblem-title">📊 Unlock Advanced Analytics</h4>
                            <p class="banner-pitch-text">Get deeper insights into graduate outcomes, industry trends, and predictive analytics.</p>
                            <p class="banner-bullets-readout">&#10003; Real-time employment tracking &nbsp;&bull;&nbsp; &#10003; Industry partnership insights &nbsp;&bull;&nbsp; &#10003; Custom reporting tools</p>
                        </div>
                        <div class="banner-pricing-action">
                            <div class="price-tag-display">
                                <span class="price-currency">RM199</span>
                                <span class="price-period">/ per month</span>
                            </div>
                            <button class="btn-upgrade-action" style="color: #02a9cb;">Upgrade Now</button>
                        </div>
                    </div>

                    <div class="marketing-banner-card banner-purple">
                        <div class="banner-info-block">
                            <h4 class="banner-emblem-title">🚀 Boost Your Career Readiness</h4>
                            <p class="banner-pitch-text">Unlock premium courses, 1-on-1 mentoring, and priority job matching.</p>
                            <p class="banner-bullets-readout">&#10003; Advanced skill assessments &nbsp;&bull;&nbsp; &#10003; Industry certifications &nbsp;&bull;&nbsp; &#10003; Career coaching</p>
                        </div>
                        <div class="banner-pricing-action">
                            <div class="price-tag-display">
                                <span class="price-currency">RM49</span>
                                <span class="price-period">/ per month</span>
                            </div>
                            <button class="btn-upgrade-action" style="color: #a21caf;">Upgrade Now</button>
                        </div>
                    </div>



            </div>
        </main>
    </div>
</body>
</html>