<?php
session_start();

// 1. Authentication & Role Protection
// Assuming you store employer emails under 'user_email' and set 'user_type' to 'employer'
if (!isset($_SESSION['user_email']) || $_SESSION['user_type'] != "employer") {
    header("Location: login.php");
    exit();
}

include "database/conn.php";
$email = $_SESSION['user_email'];

// 2. Fetch Employer Profile Details
$stmt = $conn->prepare("SELECT * FROM employers WHERE email_address = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$employer = $stmt->get_result()->fetch_assoc();

if (!$employer) {
    die("Employer profile record not found. Please contact administration.");
}

// 3. Determine Active Tab (default to 'overview')
$page = isset($_GET['page']) ? $_GET['page'] : 'overview';

// 4. Dummy statistics for overview (Replace with your actual SQL count queries as you build out tables)
$active_jobs_count = 3; 
$total_applicants_count = 12;
$unread_messages_count = 2;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employer Dashboard - <?= htmlspecialchars($employer['company_name']) ?></title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome for Dashboard Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f1f5f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }
        /* Sidebar Styling */
        .sidebar {
            min-height: 100vh;
            background-color: #007474; /* Slate 900 */
            color: #94a3b8;
            transition: all 0.3s;
        }
        .sidebar .nav-link {
            color: #94a3b8;
            padding: 12px 20px;
            border-radius: 8px;
            margin: 4px 10px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: 0.2s;
        }
        .sidebar .nav-link:hover {
            background-color: #00bcd4;
            color: #f8fafc;
        }
        .sidebar .nav-link.active {
            /*background-color: #02a9cb;*/
            color: #ffffff;
        }
        /* Dashboard Cards styling */
        .stat-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            transition: transform 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-3px);
        }
        .content-card {
            background: white;
            border-radius: 16px;
            border: none;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
            padding: 24px;
        }
    </style>
</head>
<body>

<div class="container-fluid p-0">
    <div class="row g-0">
        
        <!-- ======================================================
             SIDEBAR NAVIGATION
             ====================================================== -->
        <div class="col-md-3 col-lg-2 sidebar d-flex flex-column p-0">
            <div class="p-4 border-bottom border-secondary text-center">
                <h4 class="text-white fw-bold m-0"><i class="fa-solid fa-graduation-cap text-info me-2"></i>GradTrackr</h4>
                <small class="text-info d-block mt-1">Employer Panel</small>
            </div>
            
            <div class="p-3">
                <div class="d-flex align-items-center gap-2 px-3 py-2 bg-dark rounded mb-4 text-white">
                    <div class="bg-info text-dark rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; font-weight: bold;">
                        <?= strtoupper(substr($employer['company_name'], 0, 1)) ?>
                    </div>
                    <div class="text-truncate">
                        <strong class="d-block text-truncate" style="max-width: 130px;"><?= htmlspecialchars($employer['company_name']) ?></strong>
                        <span style="font-size: 0.75rem;" class="text-muted">ID: #<?= $employer['id'] ?></span>
                    </div>
                </div>
            </div>

            <ul class="nav flex-column mb-auto">
                <li>
                    <a href="?page=overview" class="nav-link <?= $page == 'overview' ? 'active' : '' ?>">
                        <i class="fa-solid fa-chart-line"></i> Overview
                    </a>
                </li>
                <li>
                    <a href="?page=profile" class="nav-link <?= $page == 'profile' ? 'active' : '' ?>">
                        <i class="fa-solid fa-building"></i> Company Profile
                    </a>
                </li>
                <li>
                    <a href="?page=post-jobs" class="nav-link <?= $page == 'post-jobs' ? 'active' : '' ?>">
                        <i class="fa-solid fa-briefcase-medical"></i> Post Jobs
                    </a>
                </li>
                <li>
                    <a href="?page=manage-jobs" class="nav-link <?= $page == 'manage-jobs' ? 'active' : '' ?>">
                        <i class="fa-solid fa-list-check"></i> Manage Jobs
                    </a>
                </li>
                <li>
                    <a href="?page=applicants" class="nav-link <?= $page == 'applicants' ? 'active' : '' ?>">
                        <i class="fa-solid fa-users"></i> View Applicants <span class="badge bg-danger ms-auto"><?= $total_applicants_count ?></span>
                    </a>
                </li>
                <li>
                    <a href="?page=messages" class="nav-link <?= $page == 'messages' ? 'active' : '' ?>">
                        <i class="fa-solid fa-envelope"></i> Messages <span class="badge bg-info ms-auto"><?= $unread_messages_count ?></span>
                    </a>
                </li>
            </ul>

            <div class="p-3 border-top border-secondary">
                <a href="logout.php" class="nav-link text-danger">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </a>
            </div>
        </div>

        <!-- ======================================================
             MAIN CONTENT WINDOW
             ====================================================== -->
        <div class="col-md-9 col-lg-10 p-4" style="height: 100vh; overflow-y: auto;">
            
            <!-- Top Navbar Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold m-0">Welcome back, <?= htmlspecialchars($employer['hr_contact_name']) ?></h2>
                    <p class="text-muted m-0">Manage your recruitment campaigns and applicant matching metrics here.</p>
                </div>
                <div class="text-end d-none d-sm-block">
                    <span class="badge bg-white text-dark shadow-sm px-3 py-2 border">Role: <?= htmlspecialchars($employer['job_title']) ?> (<?= htmlspecialchars($employer['department'] ?? 'HR') ?>)</span>
                </div>
            </div>

            <hr class="my-4">

            <!-- PAGE ROUTER: Render modules dynamically depending on sidebar clicks -->
            <?php if ($page == 'overview'): ?>
                
                <!-- 1. OVERVIEW DASHBOARD (Cards and Quick Look) -->
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <div class="card stat-card p-3 bg-white text-dark">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <h6 class="text-muted text-uppercase mb-1 small">Active Vacancies</h6>
                                    <h3 class="fw-bold mb-0"><?= $active_jobs_count ?></h3>
                                </div>
                                <div class="bg-primary-subtle text-primary p-3 rounded-circle"><i class="fa-solid fa-briefcase fa-lg"></i></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card stat-card p-3 bg-white text-dark">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <h6 class="text-muted text-uppercase mb-1 small">Total Applications</h6>
                                    <h3 class="fw-bold mb-0"><?= $total_applicants_count ?></h3>
                                </div>
                                <div class="bg-success-subtle text-success p-3 rounded-circle"><i class="fa-solid fa-id-card fa-lg"></i></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card stat-card p-3 bg-white text-dark">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <h6 class="text-muted text-uppercase mb-1 small">Hiring Target</h6>
                                    <h3 class="fw-bold mb-0"><?= htmlspecialchars($employer['expected_monthly_hires'] ?? 'N/A') ?> / mo</h3>
                                </div>
                                <div class="bg-info-subtle text-info p-3 rounded-circle"><i class="fa-solid fa-bullseye fa-lg"></i></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card content-card">
                    <h4 class="fw-bold mb-3">Recruitment Focus</h4>
                    <p class="text-muted mb-4"><?= htmlspecialchars($employer['hiring_focus'] ?? 'No hiring focus defined yet. Go to Company Profile to write your strategic focus targets.') ?></p>
                    
                    <h5 class="fw-bold mb-2">Target Skills & Demographics</h5>
                    <div class="d-flex flex-wrap gap-2 mb-4">
                        <?php 
                        $skills = explode(',', $employer['key_skills'] ?? '');
                        foreach($skills as $skill): 
                            if(trim($skill) == '') continue;
                        ?>
                            <span class="badge bg-light text-dark border px-3 py-2"><i class="fa-solid fa-circle-check text-success me-1"></i> <?= htmlspecialchars(trim($skill)) ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>

            <?php elseif ($page == 'profile'): ?>
                
                <!-- 2. COMPANY PROFILE SECTION -->
                <div class="card content-card">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3 class="fw-bold m-0"><i class="fa-solid fa-building text-primary me-2"></i>Company Profile details</h3>
                        <button class="btn btn-primary btn-sm"><i class="fa-solid fa-pen-to-square me-1"></i> Edit Profile Info</button>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Company Registered Name</label>
                            <input type="text" class="form-control" readonly value="<?= htmlspecialchars($employer['company_name']) ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Registration Number (SSM)</label>
                            <input type="text" class="form-control" readonly value="<?= htmlspecialchars($employer['company_registration']) ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="text-muted small">Industry Sector</label>
                            <input type="text" class="form-control" readonly value="<?= htmlspecialchars($employer['industry']) ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="text-muted small">Company Size</label>
                            <input type="text" class="form-control" readonly value="<?= htmlspecialchars($employer['company_size']) ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="text-muted small">Website Domain</label>
                            <input type="text" class="form-control" readonly value="<?= htmlspecialchars($employer['company_website'] ?? 'Not set') ?>">
                        </div>
                        <div class="col-12 mb-3">
                            <label class="text-muted small">HQ Physical Address (State: <?= htmlspecialchars($employer['state_region']) ?>)</label>
                            <textarea class="form-control" rows="2" readonly><?= htmlspecialchars($employer['company_address']) ?></textarea>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="text-muted small">About the Company</label>
                            <textarea class="form-control" rows="4" readonly><?= htmlspecialchars($employer['company_description'] ?? 'No description provided yet.') ?></textarea>
                        </div>
                    </div>
                </div>

            <?php elseif ($page == 'post-jobs'): ?>

                <!-- 3. POST A JOB PAGE -->
                <div class="card content-card">
                    <h3 class="fw-bold mb-3"><i class="fa-solid fa-briefcase text-primary me-2"></i>Post an Internship or Graduate Opening</h3>
                    <p class="text-muted">Create job criteria that our algorithm matches against RIASEC profiles and target skill badges.</p>
                    
                    <form action="process_job_posting.php" method="POST" class="mt-4">
                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <label class="form-label fw-bold">Job / Internship Title</label>
                                <input type="text" class="form-control" placeholder="e.g., Junior Full Stack Developer, Marketing Intern" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">Target RIASEC Codes</label>
                                <input type="text" class="form-control" placeholder="e.g., RIC, ASI" required>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label fw-bold">Job Scope & Responsibilities</label>
                                <textarea class="form-control" rows="4" placeholder="Briefly write what the graduate will do..." required></textarea>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Skills Required (Comma separated)</label>
                                <input type="text" class="form-control" placeholder="e.g., PHP, SQL, Javascript, Analytics" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Salary Package (Monthly, RM)</label>
                                <input type="text" class="form-control" placeholder="e.g., 2,500 - 3,500" required>
                            </div>
                            <div class="col-12 mt-3 text-end">
                                <button type="submit" class="btn btn-success px-4 py-2">Publish Opening →</button>
                            </div>
                        </div>
                    </form>
                </div>

            <?php elseif ($page == 'manage-jobs'): ?>

                <!-- 4. MANAGE JOBS PAGE -->
                <div class="card content-card">
                    <h3 class="fw-bold mb-3"><i class="fa-solid fa-list-check text-primary me-2"></i>Active Vacancies</h3>
                    <div class="table-responsive mt-3">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Job Title</th>
                                    <th>RIASEC Code</th>
                                    <th>Salary Range</th>
                                    <th>Candidates Applied</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><strong>Junior Systems Developer</strong></td>
                                    <td><span class="badge bg-dark">IRC</span></td>
                                    <td>RM 3,500 - RM 4,200</td>
                                    <td><span class="badge bg-secondary">8 Students</span></td>
                                    <td><span class="badge bg-success">Active</span></td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-eye"></i></button>
                                        <button class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Digital Marketing Executive</strong></td>
                                    <td><span class="badge bg-dark">AES</span></td>
                                    <td>RM 2,800 - RM 3,400</td>
                                    <td><span class="badge bg-secondary">4 Students</span></td>
                                    <td><span class="badge bg-success">Active</span></td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-eye"></i></button>
                                        <button class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            <?php elseif ($page == 'applicants'): ?>

                <!-- 5. APPLICANTS PAGE -->
                <div class="card content-card">
                    <h3 class="fw-bold mb-3"><i class="fa-solid fa-users text-primary me-2"></i>Matched Applicants</h3>
                    <p class="text-muted">Students dynamically scored based on their RIASEC profiling and skills matching.</p>
                    
                    <div class="row g-3 mt-2">
                        <!-- Applicant 1 -->
                        <div class="col-md-6">
                            <div class="border rounded p-3 bg-light d-flex align-items-center justify-content-between">
                                <div>
                                    <h5 class="fw-bold mb-1">Amirul Bin Razak</h5>
                                    <span class="text-muted d-block small">Applied for: Junior Systems Developer</span>
                                    <span class="badge bg-info mt-2">RIASEC Match: 85%</span>
                                </div>
                                <button class="btn btn-primary btn-sm">Review Resume</button>
                            </div>
                        </div>
                        <!-- Applicant 2 -->
                        <div class="col-md-6">
                            <div class="border rounded p-3 bg-light d-flex align-items-center justify-content-between">
                                <div>
                                    <h5 class="fw-bold mb-1">Sarah Lim Mei Kee</h5>
                                    <span class="text-muted d-block small">Applied for: Digital Marketing Exec</span>
                                    <span class="badge bg-info mt-2">RIASEC Match: 90%</span>
                                </div>
                                <button class="btn btn-primary btn-sm">Review Resume</button>
                            </div>
                        </div>
                    </div>
                </div>

            <?php elseif ($page == 'messages'): ?>

                <!-- 6. MESSAGES PAGE -->
                <div class="card content-card">
                    <h3 class="fw-bold mb-3"><i class="fa-solid fa-envelope text-primary me-2"></i>Student Communications</h3>
                    
                    <div class="list-group mt-3">
                        <a href="#" class="list-group-item list-group-item-action p-3">
                            <div class="d-flex w-100 justify-content-between">
                                <h5 class="mb-1 fw-bold">Amirul Bin Razak</h5>
                                <small class="text-primary">Just now</small>
                            </div>
                            <p class="mb-1 text-secondary">Hello, I've received your interview invitation and wanted to confirm my attendance on Monday morning...</p>
                        </a>
                        <a href="#" class="list-group-item list-group-item-action p-3">
                            <div class="d-flex w-100 justify-content-between">
                                <h5 class="mb-1 fw-bold">University Career Hub (UNIMAS)</h5>
                                <small class="text-muted">2 days ago</small>
                            </div>
                            <p class="mb-1 text-secondary">We would like to invite your organization to participate in our upcoming Graduate Placement Fair next month...</p>
                        </a>
                    </div>
                </div>

            <?php endif; ?>

        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>