<?php
session_start();

// 1. Protection & Authentication
if (!isset($_SESSION['user_email']) || $_SESSION['user_type'] != "student") {
    header("Location: login.php");
    exit();
}

include "database/conn.php";
$email = $_SESSION['user_email'];

// 2. Validate URL Parameter
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid Career ID.");
}
$career_id = (int)$_GET['id'];


// 3. Fetch Student Profile (to compare skills)
$stmt = $conn->prepare("SELECT skills FROM student_profiles WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();

$student_skills = [];
if (!empty($student['skills'])) {
    $student_skills = array_map('trim', explode(",", strtolower($student['skills'])));
}


// 4. Fetch Career Details from DB
$stmt = $conn->prepare("SELECT * FROM career_profiles WHERE id = ?");
$stmt->bind_param("i", $career_id);
$stmt->execute();
$career = $stmt->get_result()->fetch_assoc();

if (!$career) {
    die("Career profile not found.");
}


// 5. Skill Comparison Logic (Matched vs Missing)
$required_skills_raw = array_map('trim', explode(",", $career['required_skill'] ?? ''));
$matched_skills = [];
$missing_skills = [];

foreach ($required_skills_raw as $skill) {
    if (empty($skill)) continue;
    if (in_array(strtolower($skill), $student_skills)) {
        $matched_skills[] = $skill;
    } else {
        $missing_skills[] = $skill;
    }
}


// 6. Database Column Fallbacks (for Careers, Certifications, Resources, and Paths)
// If you haven't added these columns to your DB yet, we dynamically generate realistic data:
$career_path = !empty($career['career_path']) ? explode(',', $career['career_path']) : [
    "Junior " . $career['career_name'],
    "Senior " . $career['career_name'],
    "Lead / Lead Specialist",
    "Department Director / Consultant"
];

$certifications = !empty($career['certifications']) ? explode(',', $career['certifications']) : [
    "Professional Certified " . $career['career_name'] . " (PCC)",
    "Global Industry Standards Certification"
];

$learning_resources = !empty($career['learning_resources']) ? json_decode($career['learning_resources'], true) : [
    ["title" => "Fundamentals of " . $career['career_name'] . " (Coursera)", "url" => "https://www.coursera.org/search?query=" . urlencode($career['career_name'])],
    ["title" => "Advanced " . $career['career_name'] . " Learning Path (LinkedIn Learning)", "url" => "https://www.linkedin.com/learning/search?keywords=" . urlencode($career['career_name'])]
];


// 7. Find Similar Careers (Based on Industry, excluding current career)
$stmt = $conn->prepare("SELECT id, career_name, industry FROM career_profiles WHERE industry = ? AND id != ? LIMIT 3");
$stmt->bind_param("si", $career['industry'], $career_id);
$stmt->execute();
$similar_careers = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// URL search terms
$search_query = urlencode($career['career_name']);
$onet_url = "https://www.onetonline.org/find/result?q=" . $search_query;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($career['career_name']) ?> - GradTrackr</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8fafc; font-family: 'Segoe UI', sans-serif; }
        .detail-card { background: white; border-radius: 16px; border: none; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .badge-matched { background-color: #d1e7dd; color: #0f5132; }
        .badge-missing { background-color: #f8d7da; color: #842029; }
        .path-step { position: relative; padding-left: 30px; margin-bottom: 20px; }
        .path-step::before {
            content: ''; position: absolute; left: 0; top: 0; bottom: -20px; width: 2px; background: #02a9cb;
        }
        .path-step:last-child::before { display: none; }
        .path-step::after {
            content: ''; position: absolute; left: -4px; top: 6px; width: 10px; height: 10px; border-radius: 50%; background: #02a9cb;
        }
    </style>
</head>
<body>

<div class="container my-5">
    <!-- Breadcrumb -->
    <nav class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="career_recommendation2.php" class="text-decoration-none">← Back to Recommendations</a></li>
        </ol>
    </nav>

    <div class="row">
        <!-- LEFT COLUMN: Career Info & Skills -->
        <div class="col-lg-8">
            
            <!-- 1. Complete Career Information Header -->
            <div class="card detail-card p-4 mb-4">
                <span class="badge bg-primary mb-2 align-self-start"><?= htmlspecialchars($career['industry']) ?></span>
                <h1 class="fw-bold"><?= htmlspecialchars($career['career_name']) ?></h1>
                <p class="text-muted mt-3 fs-5"><?= nl2br(htmlspecialchars($career['description'])) ?></p>
                <div class="mt-2">
                    <span class="badge bg-dark">RIASEC: <?= htmlspecialchars($career['riasec_code']) ?></span>
                </div>
            </div>

            <!-- 2. Required vs Student & Missing Skills -->
            <div class="card detail-card p-4 mb-4">
                <h4 class="fw-bold mb-3">Skills Analysis</h4>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <h6 class="text-success fw-bold">✓ Matched Skills (You Have These)</h6>
                        <div class="d-flex flex-wrap gap-2 mt-2">
                            <?php if (!empty($matched_skills)): ?>
                                <?php foreach($matched_skills as $skill): ?>
                                    <span class="badge badge-matched px-3 py-2"><?= htmlspecialchars($skill) ?></span>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <small class="text-muted">No skills matched yet.</small>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <h6 class="text-danger fw-bold">✗ Missing Skills (To Work On)</h6>
                        <div class="d-flex flex-wrap gap-2 mt-2">
                            <?php if (!empty($missing_skills)): ?>
                                <?php foreach($missing_skills as $skill): ?>
                                    <span class="badge badge-missing px-3 py-2"><?= htmlspecialchars($skill) ?></span>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <span class="badge bg-success text-white px-3 py-2">All skills matched! 🎉</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3. Learning Resources -->
            <div class="card detail-card p-4 mb-4">
                <h4 class="fw-bold mb-3">Recommended Learning Resources</h4>
                <p class="text-muted small">Bridge your skill gaps using these curated programs:</p>
                <div class="list-group">
                    <?php foreach ($learning_resources as $resource): ?>
                        <a href="<?= htmlspecialchars($resource['url']) ?>" target="_blank" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            <span>📘 <?= htmlspecialchars($resource['title']) ?></span>
                            <span class="badge bg-outline-primary text-primary border border-primary">Start Learning →</span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

        </div>

        <!-- RIGHT COLUMN: Path, Salary, Certifications & Similar Careers -->
        <div class="col-lg-4">

            <!-- 4. Salary -->
            <div class="card detail-card p-4 mb-4 text-center">
                <h5 class="text-muted text-uppercase small">Annual Salary Outlook</h5>
                <h2 class="text-success fw-bold my-2">
                    RM<?= number_format($career['salary_min']) ?> - RM<?= number_format($career['salary_max']) ?>
                </h2>
                <span class="badge bg-light text-dark">Local Industry Standard</span>
            </div>

            <!-- 5. Career Path -->
            <div class="card detail-card p-4 mb-4">
                <h4 class="fw-bold mb-3">Expected Career Path</h4>
                <div class="mt-3">
                    <?php foreach ($career_path as $index => $step): ?>
                        <div class="path-step">
                            <span class="text-muted small">Stage <?= $index + 1 ?></span>
                            <h6 class="fw-bold mb-0"><?= htmlspecialchars(trim($step)) ?></h6>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- 6. Certifications -->
            <div class="card detail-card p-4 mb-4">
                <h5 class="fw-bold mb-3">Recommended Certifications</h5>
                <ul class="list-unstyled">
                    <?php foreach ($certifications as $cert): ?>
                        <li class="mb-2">🏆 <span class="fw-medium"><?= htmlspecialchars(trim($cert)) ?></span></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- 7. Similar Careers -->
            <div class="card detail-card p-4 mb-4">
                <h5 class="fw-bold mb-3">Similar Careers</h5>
                <?php if (!empty($similar_careers)): ?>
                    <div class="list-group list-group-flush">
                        <?php foreach($similar_careers as $similar): ?>
                            <a href="career_details.php?id=<?= $similar['id'] ?>" class="list-group-item list-group-item-action px-0 py-2">
                                <strong class="text-primary"><?= htmlspecialchars($similar['career_name']) ?></strong><br>
                                <small class="text-muted"><?= htmlspecialchars($similar['industry']) ?></small>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <small class="text-muted">No similar careers in this industry category.</small>
                <?php endif; ?>
            </div>

        </div>
    </div>
</div>

</body>
</html>