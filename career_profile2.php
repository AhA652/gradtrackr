<?php
session_start();

if (!isset($_SESSION['user_email']) || $_SESSION['user_type'] != "student") {
    header("Location: login.php");
    exit();
}

include "database/conn.php";
$email = $_SESSION['user_email'];

// 1. GET STUDENT PROFILE
$stmt = $conn->prepare("SELECT student_id, name, programme_taken,skills
    FROM student_profiles
    WHERE email=?
");
$stmt->bind_param("s", $email);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();

if (!$student) {
    die("Student profile not found");
}

$student_id = $student['student_id'];
$result = $conn->query("SELECT * FROM student_profiles WHERE student_id = $student_id");

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
} else {
    // Exact fallbacks matching your wireframe metrics values
    $row = [
        'full_name' => 'Ahmad Irfan',
        'score_realistic' => 3.2, 
        'score_investigative' => 4.5, 
        'score_artistic' => 3.8,
        'score_social' => 4.1, 
        'score_enterprising' => 3.6, 
        'score_conventional' => 2.9
    ];
}


// ===============================
    // Get Latest RIASEC Result
    // ===============================

    $sql = "SELECT * FROM riasec_results WHERE student_email = ? ORDER BY id DESC LIMIT 1 ";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows == 0){
        die("No RIASEC assessment found.");
    }
    $data = $result->fetch_assoc();

    // ======================================================
    // 3. FIND TOP RIASEC CODE
    // ======================================================
    $scores = [
        "R" => $riasec['realistic'] ?? 0,
        "I" => $riasec['investigative'] ?? 0,
        "A" => $riasec['artistic'] ?? 0,
        "S" => $riasec['social'] ?? 0,
        "E" => $riasec['enterprising'] ?? 0,
        "C" => $riasec['conventional'] ?? 0
    ];

    arsort($scores);
    $top_traits = array_slice(array_keys($scores), 0, 3);
    $student_riasec = implode("", $top_traits);

    $conn->close();

    function calculatePercent($value) {
        return ($value / 5.0) * 100;
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Career Profile - GradTrackr</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-slate: #f8fafc;
            --card-bg: #ffffff;
            --text-main: #0f172a;
            --text-secondary: #475569;
            --border-ui: #e2e8f0;
            --btn-teal: #02a9cb;
            --btn-teal-hover: #028fa1;

            /* Accurate UI Palette Theme Specifications from Wireframe */
            --realistic-primary: #dc2626;
            --realistic-bg: #fef2f2;
            
            --investigative-primary: #2563eb;
            --investigative-bg: #eff6ff;
            
            --artistic-primary: #9333ea;
            --artistic-bg: #faf5ff;
            
            --social-primary: #16a34a;
            --social-bg: #f0fdf4;
            
            --enterprising-primary: #d97706;
            --enterprising-bg: #fffbeb;
            
            --conventional-primary: #4b5563;
            --conventional-bg: #f9fafb;

            /* Career Cards Border and Background Fills */
            --match-tech-border: #bae6fd;
            --match-tech-bg: #f0f9ff;
            --match-tech-text: #0369a1;

            --match-analytics-border: #e0f2fe;
            --match-analytics-bg: #f0f9ff;
            --match-analytics-text: #0369a1;

            --match-design-border: #bbf7d0;
            --match-design-bg: #f0fdf4;
            --match-design-text: #15803d;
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

   

        /* Top Header Component */
        .navbar {
            background-color: #ffffff;
            border-bottom: 1px solid var(--border-ui);
            padding: 1.25rem 4rem;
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
            background-color: #02a9cb;
            border-radius: 6px;
        }

        .logo-text {
            font-weight: 700;
            font-size: 1.2rem;
            color: #0f172a;
        }

        .back-home {
            color: var(--text-secondary);
            text-decoration: none;
            font-size: 0.85rem;
        }

        /* Centered Wrapper Context Frame */
        .main-wrapper {
            flex: 1;
            display: flex;
            justify-content: center;
            padding: 3.5rem 2rem;
        }

        .content-card {
            background-color: var(--card-bg);
            width: 100%;
            max-width: 1120px;
            border-radius: 24px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02), 0 10px 40px rgba(0, 0, 0, 0.01);
            padding: 3.5rem;
        }

        .page-title {
            font-size: 1.75rem;
            font-weight: 700;
            margin-bottom: 2rem;
            color: var(--text-main);
        }

        /* Clean Split Presentation Layout Structure Grid */
        .dashboard-split-layout {
            display: grid;
            grid-template-columns: 1.1fr 1fr;
            gap: 4rem;
            align-items: start;
        }

        @media (max-width: 900px) {
            .dashboard-split-layout {
                grid-template-columns: 1fr;
                gap: 2.5rem;
            }
        }

        .column-title {
            font-size: 1.15rem;
            font-weight: 600;
            margin-bottom: 1.25rem;
            color: var(--text-main);
        }

        /* Personality Assessment Metric Rows Stack UI */
        .metrics-stack {
            display: flex;
            flex-direction: column;
            gap: 0.85rem;
        }

        .metric-row-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.85rem 1.25rem;
            border-radius: 8px;
            border: 1px solid transparent;
        }

        .metric-label-group {
            font-weight: 600;
            font-size: 0.95rem;
        }

        .metric-visual-progress {
            display: flex;
            align-items: center;
            gap: 1rem;
            width: 45%;
            justify-content: flex-end;
        }

        .progress-track {
            background-color: #e2e8f0;
            height: 8px;
            width: 100px;
            border-radius: 999px;
            overflow: hidden;
            position: relative;
        }

        .progress-bar-fill {
            height: 100%;
            border-radius: 999px;
        }

        .score-value-text {
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--text-secondary);
            min-width: 35px;
            text-align: right;
        }

        /* Individual Colored Theme Specifications Mapping rules */
        .theme-realistic { background-color: var(--realistic-bg); color: var(--realistic-primary); }
        .theme-realistic .progress-bar-fill { background-color: var(--realistic-primary); }
        
        .theme-investigative { background-color: var(--investigative-bg); color: var(--investigative-primary); }
        .theme-investigative .progress-bar-fill { background-color: var(--investigative-primary); }
        
        .theme-artistic { background-color: var(--artistic-bg); color: var(--artistic-primary); }
        .theme-artistic .progress-bar-fill { background-color: var(--artistic-primary); }
        
        .theme-social { background-color: var(--social-bg); color: var(--social-primary); }
        .theme-social .progress-bar-fill { background-color: var(--social-primary); }
        
        .theme-enterprising { background-color: var(--enterprising-bg); color: var(--enterprising-primary); }
        .theme-enterprising .progress-bar-fill { background-color: var(--enterprising-primary); }
        
        .theme-conventional { background-color: var(--conventional-bg); color: var(--conventional-primary); }
        .theme-conventional .progress-bar-fill { background-color: var(--conventional-primary); }


        /* Career Recommendation Matches Presentation Cards */
        .matches-stack {
            display: flex;
            flex-direction: column;
            gap: 0.85rem;
        }

        .match-card {
            border: 1px solid var(--border-ui);
            border-radius: 12px;
            padding: 1.25rem 1.5rem;
            background-color: #ffffff;
            display: flex;
            flex-direction: column;
            gap: 0.2rem;
        }

        .match-title {
            font-size: 1rem;
            font-weight: 600;
        }

        .match-subtitle {
            font-size: 0.85rem;
            font-weight: 500;
        }

        /* Core Sector Accents */
        .border-software { border-color: var(--match-tech-border); background-color: var(--match-tech-bg); }
        .border-software .match-title { color: #0c4a6e; }
        .border-software .match-subtitle { color: var(--match-tech-text); }

        .border-analytics { border-color: var(--match-analytics-border); background-color: var(--match-analytics-bg); }
        .border-analytics .match-title { color: #0c4a6e; }
        .border-analytics .match-subtitle { color: var(--match-analytics-text); }

        .border-design { border-color: var(--match-design-border); background-color: var(--match-design-bg); }
        .border-design .match-title { color: #064e3b; }
        .border-design .match-subtitle { color: var(--match-design-text); }


        /* Course Grid Layout Structure Rules Block */
        .courses-section-wrapper {
            margin-top: 3.5rem;
        }

        .courses-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.25rem;
            margin-top: 1rem;
        }

        .course-card {
            border: 1px solid var(--border-ui);
            border-radius: 12px;
            padding: 1.5rem;
            background-color: #ffffff;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .course-title {
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--text-main);
        }

        .course-meta {
            font-size: 0.85rem;
            color: var(--text-secondary);
        }

        /* Navigation Action Primary System Call Button */
        .btn-action-dashboard {
            background-color: var(--btn-teal);
            color: #ffffff;
            border: none;
            padding: 0.75rem 1.5rem;
            font-size: 0.9rem;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 2.5rem;
            display: inline-block;
            transition: background-color 0.15s ease;
        }

        .btn-action-dashboard:hover {
            background-color: var(--btn-teal-hover);
        }
    </style>
</head>
<body>

    <div class="app-layout-wrapper">
        
        <!-- SIDENAV STRUCTURAL INCLUSION -->
        <?php include "sidenav.php"; ?>

        <!-- WORKSPACE PANEL CONTENT WINDOW -->
        <main class="main-workspace-view">
            <h1 class="dashboard-title" style="color:#00a8cc;" >Career Recommendations</h1>   
            <div class="container-fluid">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <p class="text-muted">
                            Your Top RIASEC Profile Core Traits: <span class="badge bg-dark"><?=$student_riasec?></span>
                        </p>
                    </div>
                </div>

        <div class="content-card">
            <h1 class="page-title">Your Career Profile</h1>

            <div class="dashboard-split-layout">
                
                <div>
                    <h3 class="column-title">Your Personality Profile</h3>
                    <div class="metrics-stack">
                        
                        <div class="metric-row-container theme-realistic">
                            <span class="metric-label-group">Realistic</span>
                            <div class="metric-visual-progress">
                                <div class="progress-track"><div class="progress-bar-fill" style="width: <?php echo calculatePercent($data['realistic']); ?>%;"></div></div>
                                <span class="score-value-text"><?php echo number_format($data['realistic'], 1); ?>/5</span>
                            </div>
                        </div>

                        <div class="metric-row-container theme-investigative">
                            <span class="metric-label-group">Investigative</span>
                            <div class="metric-visual-progress">
                                <div class="progress-track"><div class="progress-bar-fill" style="width: <?php echo calculatePercent($data['investigative']); ?>%;"></div></div>
                                <span class="score-value-text"><?php echo number_format($data['investigative'], 1); ?>/5</span>
                            </div>
                        </div>

                        <div class="metric-row-container theme-artistic">
                            <span class="metric-label-group">Artistic</span>
                            <div class="metric-visual-progress">
                                <div class="progress-track"><div class="progress-bar-fill" style="width: <?php echo calculatePercent($data['artistic']); ?>%;"></div></div>
                                <span class="score-value-text"><?php echo number_format($data['artistic'], 1); ?>/5</span>
                            </div>
                        </div>

                        <div class="metric-row-container theme-social">
                            <span class="metric-label-group">Social</span>
                            <div class="metric-visual-progress">
                                <div class="progress-track"><div class="progress-bar-fill" style="width: <?php echo calculatePercent($data['social']); ?>%;"></div></div>
                                <span class="score-value-text"><?php echo number_format($data['social'], 1); ?>/5</span>
                            </div>
                        </div>

                        <div class="metric-row-container theme-enterprising">
                            <span class="metric-label-group">Enterprising</span>
                            <div class="metric-visual-progress">
                                <div class="progress-track"><div class="progress-bar-fill" style="width: <?php echo calculatePercent($data['enterprising']); ?>%;"></div></div>
                                <span class="score-value-text"><?php echo number_format($data['enterprising'], 1); ?>/5</span>
                            </div>
                        </div>

                        <div class="metric-row-container theme-conventional">
                            <span class="metric-label-group">Conventional</span>
                            <div class="metric-visual-progress">
                                <div class="progress-track"><div class="progress-bar-fill" style="width: <?php echo calculatePercent($data['conventional']); ?>%;"></div></div>
                                <span class="score-value-text"><?php echo number_format($data['conventional'], 1); ?>/5</span>
                            </div>
                        </div>

                    </div>
                </div>

                <div>
                    <h3 class="column-title">Top Career Matches</h3>
                    <div class="matches-stack">
                        
                        <div class="match-card border-software">
                            <h4 class="match-title">Software Developer</h4>
                            <p class="match-subtitle">95% match &bull; Technology sector</p>
                        </div>

                        <div class="match-card border-analytics">
                            <h4 class="match-title">Data Analyst</h4>
                            <p class="match-subtitle">88% match &bull; Analytics sector</p>
                        </div>

                        <div class="match-card border-design">
                            <h4 class="match-title">UX Designer</h4>
                            <p class="match-subtitle">82% match &bull; Design sector</p>
                        </div>

                    </div>
                </div>

            </div>

            <div class="courses-section-wrapper">
                <h3 class="column-title">Recommended Short Courses</h3>
                <div class="courses-grid">
                    
                    <div class="course-card">
                        <h4 class="course-title">Python Programming</h4>
                        <p class="course-meta">8 weeks &bull; Beginner</p>
                    </div>

                    <div class="course-card">
                        <h4 class="course-title">Data Visualization</h4>
                        <p class="course-meta">6 weeks &bull; Intermediate</p>
                    </div>

                    <div class="course-card">
                        <h4 class="course-title">UI/UX Fundamentals</h4>
                        <p class="course-meta">10 weeks &bull; Beginner</p>
                    </div>

                </div>
            </div>

            <button class="btn-action-dashboard" onclick="window.location.href='student_dashboard.php'">Go to Dashboard</button>
        </div>
  
            </div>
        </main>
    </div>
</body>
</html>