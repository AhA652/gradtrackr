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

// // 2. GET LATEST RIASEC RESULT
$stmt = $conn->prepare("
    SELECT 
        realistic,
        investigative,
        artistic,
        social,
        enterprising,
        conventional
    FROM riasec_results
    WHERE student_email = ?
    LIMIT 1
");
// FIXED: Changed parameter binding to match standard target criteria types
$stmt->bind_param("s", $email); 
$stmt->execute();
$riasec = $stmt->get_result()->fetch_assoc();

// Default if no assessment completed
if (!$riasec) {
    $riasec = [
        "realistic" => 0,
        "investigative" => 0,
        "artistic" => 0,
        "social" => 0,
        "enterprising" => 0,
        "conventional" => 0
    ];
    $assessment_message = "Complete your RIASEC assessment to improve recommendation accuracy.";
} else {
    $assessment_message = "";
}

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

// ======================================================
// 4. PROCESS STUDENT SKILLS
// ======================================================
$student_skills = [];
if (!empty($student['skills'])) {
    $student_skills = array_map(
        'trim',
        explode(",", strtolower($student['skills']))
    );
}

// ======================================================
// 5. GET CAREER LIST
// ======================================================
$result = $conn->query("SELECT * FROM career_profiles");
$recommendations = [];

while ($career = $result->fetch_assoc()) {
    // RIASEC SCORE 60%
    $career_code = strtoupper($career['riasec_code']);
    $riasec_match = 0;

    for ($i = 0; $i < strlen($career_code); $i++) {
        if (strpos($student_riasec, $career_code[$i]) !== false) {
            $riasec_match++;
        }
    }
    $riasec_score = ($riasec_match / 3) * 60;

    // SKILL SCORE 40%
    $required_skills = array_map(
        'trim',
        explode(",", strtolower($career['required_skill']))
    );

    $skill_match = 0;
    foreach ($required_skills as $skill) {
        if (in_array($skill, $student_skills)) {
            $skill_match++;
        }
    }

    if (count($required_skills) > 0) {
        $skill_score = ($skill_match / count($required_skills)) * 40;
    } else {
        $skill_score = 0;
    }

    // FINAL SCORE
    $final_score = round($riasec_score + $skill_score);

    $recommendations[] = [
        "career_id" => $career['id'],
        "title" => $career['career_name'],
        "description" => $career['description'],
        "industry" => $career['industry'],
        "riasec" => $career_code,
        "salary_min" => $career['salary_min'],
        "salary_max" => $career['salary_max'],
        "score" => $final_score,
        "matched_skill" => $skill_match,
        "total_skill" => count($required_skills)
    ];
}

// ======================================================
// 6. SORT RESULT
// ======================================================
usort($recommendations, function($a, $b) {
    return $b['score'] - $a['score'];
});
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Career Recommendation - GradTrackr</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8fafc;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            overflow: hidden; /* Prevent body scroll to isolate workspace scrolling */
            font-size: 0.9rem;            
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

        
        /* Master layout container grid splits sidebar from content */
        .app-layout-wrapper {
            display: flex;
            height: 100vh;
            width: 100vw;
        }

        /* The Main Scrollable content window container */
        .main-workspace-view {
            flex: 1;
            height: 100vh;
            overflow-y: auto;
            padding: 2.5rem;
        }

        .card {
            border-radius: 15px;
            transition: .3s;
            border: 1px solid #e2e8f0;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px #ddd;
        }

        .match {
            font-size: 22px;
            font-weight: bold;
            color: #02a9cb;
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

                <?php if ($assessment_message): ?>
                    <div class="alert alert-warning">
                        <?=$assessment_message?>
                    </div>
                <?php endif; ?>

                <div class="row">
                    <?php foreach ($recommendations as $career): ?>
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card p-4 h-100 d-flex flex-column justify-content-between">
                                <div>
                                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                        <h4 class="mb-0"><?=$career['title']?></h4>
                                        <span class="badge bg-info text-dark text-nowrap"><?=$career['industry']?></span>
                                    </div>
                                    <p class="text-secondary small mt-3"><?=$career['description']?></p>
                                </div>

                                <div class="mt-4">
                                    <h5 class="match mb-3"><?=$career['score']?>% Match</h5>
                                    
                                    <div class="small text-muted mb-3">
                                        <div><strong>RIASEC Required:</strong> <?=$career['riasec']?></div>
                                        <div><strong>Skills Matched:</strong> <?=$career['matched_skill']?> / <?=$career['total_skill']?></div>
                                        <div><strong>Estimated Salary:</strong> RM<?=number_format($career['salary_min'])?> - RM<?=number_format($career['salary_max'])?></div>
                                    </div>

                                    <a href="career_details.php?id=<?=$career['career_id']?>" class="btn btn-primary w-100">
                                        View Details
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

            </div>
        </main>
    </div>

</body>
</html>