<?php
session_start();

// 1. Authentication & Role Protection
if (!isset($_SESSION['user_email']) || $_SESSION['user_type'] != "institution") {
    header("Location: login.php");
    exit();
}

include "database/conn.php";
$email = $_SESSION['user_email'];

// 2. Fetch Institution Profile Details
$stmt = $conn->prepare("SELECT * FROM institutions WHERE email_address = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$inst = $stmt->get_result()->fetch_assoc();

if (!$inst) {
    die("Institution profile record not found. Please contact administration.");
}

// 3. Determine Active Tab (default to 'overview')
$page = isset($_GET['page']) ? $_GET['page'] : 'overview';

// 4. Sample metrics to make the UI populated immediately (can be replaced with dynamic queries later)
$total_students = htmlspecialchars($inst['total_students'] ?? '0');
$annual_graduates = htmlspecialchars($inst['annual_graduates'] ?? '0');
$employment_rate = "82%"; // Mock data for employment statistics
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Institution Dashboard - <?= htmlspecialchars($inst['institution_name']) ?></title>
    <link rel="stylesheet" href="css/stylenav.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8fafc;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }
        /* Sidebar Styling */
        .sidebar {
            min-height: 100vh;
            background-color: #317873;
            color: #c7d2fe;
            transition: all 0.3s;
        }
        .sidebar .nav-link {
            color: #fff;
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
            color: #ffffff;
        }
        .sidebar .nav-link.active {
            /*background-color: #6366f1; /* Indigo 500 */*/
            color: #ffffff;
        }
        /* Dashboard Styling */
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
            
<div class="p-4 border-bottom border-cyan text-center">
    <h4 class="text-white fw-bold m-0">
        <i class="fa-solid fa-university text-cyan me-2"></i>
        GradTrackr
    </h4>
    <small class="text-cyan d-block mt-1">
        Institution Panel
    </small>
</div>

            <div class="p-3">
                <div class="d-flex align-items-center gap-2 px-3 py-2 bg-indigo rounded mb-4 text-white" style="background-color: black;">
                    <div class="bg-indigo-light text-white rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 36px; height: 36px; background-color: #007474;">
                        <?= strtoupper(substr($inst['institution_name'], 0, 1)) ?>
                    </div>
                    <div class="text-truncate">
                        <strong class="d-block text-truncate" style="max-width: 130px;"><?= htmlspecialchars($inst['institution_name']) ?></strong>
                        <span style="font-size: 0.75rem; color: #94a3b8;">Type: <?= htmlspecialchars($inst['institution_type']) ?></span>
                    </div>
                </div>
            </div>

            <ul class="nav flex-column mb-auto">
                <li>
                    <a href="?page=overview" class="nav-link <?= $page == 'overview' ? 'active' : '' ?>">
                        <i class="fa-solid fa-home"></i> Overview
                    </a>
                </li>
                <li>
                    <a href="?page=graduates" class="nav-link <?= $page == 'graduates' ? 'active' : '' ?>">
                        <i class="fa-solid fa-user-graduate"></i> Graduate List
                    </a>
                </li>
                <li>
                    <a href="?page=analytics" class="nav-link <?= $page == 'analytics' ? 'active' : '' ?>">
                        <i class="fa-solid fa-chart-pie"></i> Graduate Analytics
                    </a>
                </li>
                <li>
                    <a href="?page=employment" class="nav-link <?= $page == 'employment' ? 'active' : '' ?>">
                        <i class="fa-solid fa-briefcase"></i> Employment Statistics
                    </a>
                </li>
                <li>
                    <a href="?page=reports" class="nav-link <?= $page == 'reports' ? 'active' : '' ?>">
                        <i class="fa-solid fa-file-invoice"></i> Reports
                    </a>
                </li>
                <li>
                    <a href="?page=collaboration" class="nav-link <?= $page == 'collaboration' ? 'active' : '' ?>">
                        <i class="fa-solid fa-handshake"></i> Employer Collaboration
                    </a>
                </li>
            </ul>

            <div class="p-3 border-top" style="border-color: #312e81;">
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
                    <h2 class="fw-bold m-0"><?= htmlspecialchars($inst['institution_name']) ?></h2>
                    <p class="text-muted m-0">University ID: #<?= $inst['id'] ?> | Established: <?= htmlspecialchars($inst['established_year']) ?></p>
                </div>
                <div class="text-end d-none d-sm-block">
                    <span class="badge bg-white text-dark shadow-sm px-3 py-2 border">Contact: <?= htmlspecialchars($inst['contact_name']) ?> (<?= htmlspecialchars($inst['contact_position']) ?>)</span>
                </div>
            </div>

            <hr class="my-4">

            <!-- PAGE ROUTER: Render modules dynamically -->
            <?php if ($page == 'overview'): ?>
                
                <!-- 1. OVERVIEW -->
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <div class="card stat-card p-3 bg-white text-dark">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <h6 class="text-muted text-uppercase mb-1 small">Total Enrolled Students</h6>
                                    <h3 class="fw-bold mb-0"><?= number_format((float)$total_students) ?></h3>
                                </div>
                                <div class="bg-indigo-subtle text-indigo p-3 rounded-circle" style="color: #4f46e5;"><i class="fa-solid fa-user-group fa-lg"></i></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card stat-card p-3 bg-white text-dark">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <h6 class="text-muted text-uppercase mb-1 small">Annual Graduates</h6>
                                    <h3 class="fw-bold mb-0"><?= number_format((float)$annual_graduates) ?></h3>
                                </div>
                                <div class="bg-success-subtle text-success p-3 rounded-circle"><i class="fa-solid fa-graduation-cap fa-lg"></i></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card stat-card p-3 bg-white text-dark">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <h6 class="text-muted text-uppercase mb-1 small">Employment Placement Rate</h6>
                                    <h3 class="fw-bold mb-0"><?= $employment_rate ?></h3>
                                </div>
                                <div class="bg-warning-subtle text-warning p-3 rounded-circle"><i class="fa-solid fa-percent fa-lg"></i></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card content-card">
                    <h4 class="fw-bold mb-3">Academic & Placement Goals</h4>
                    <p class="text-muted mb-4"><?= htmlspecialchars($inst['goals_expectations'] ?? 'No goals listed yet. Set your program integration focus to tailor recruitment partnerships.') ?></p>
                    
                    <h5 class="fw-bold mb-2">Registered Departments / Faculties</h5>
                    <p class="text-secondary"><?= htmlspecialchars($inst['department'] ?? 'General Admissions') ?></p>
                    
                    <h5 class="fw-bold mb-2 mt-4">Programmes Offered</h5>
                    <div class="d-flex flex-wrap gap-2">
                        <?php 
                        $programmes = explode(',', $inst['programmes_offered'] ?? '');
                        foreach($programmes as $prog): 
                            if(trim($prog) == '') continue;
                        ?>
                            <span class="badge bg-light text-dark border px-3 py-2"><i class="fa-solid fa-book text-indigo me-1" style="color:#6366f1;"></i> <?= htmlspecialchars(trim($prog)) ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>

            <?php elseif ($page == 'graduates'): ?>
                
                <!-- 2. GRADUATE LIST -->
                <div class="card content-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h3 class="fw-bold m-0"><i class="fa-solid fa-user-graduate text-indigo me-2" style="color: #6366f1;"></i>Graduate List</h3>
                        <div class="d-flex gap-2">
                            <input type="text" class="form-control form-control-sm" placeholder="Search graduates...">
                            <button class="btn btn-indigo btn-sm text-white" style="background-color: #6366f1;"><i class="fa-solid fa-search"></i></button>
                        </div>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Student Name</th>
                                    <th>Programme</th>
                                    <th>Skills Set</th>
                                    <th>RIASEC Code</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><strong>Haris Bin Abdullah</strong></td>
                                    <td>BSc Computer Science</td>
                                    <td>PHP, Java, MySQL</td>
                                    <td><span class="badge bg-dark">IRC</span></td>
                                    <td><span class="badge bg-success">Employed</span></td>
                                    <td><button class="btn btn-sm btn-outline-secondary">View Profile</button></td>
                                </tr>
                                <tr>
                                    <td><strong>Melissa Wong</strong></td>
                                    <td>BA Graphic Design</td>
                                    <td>UI/UX, Figma, Illustrator</td>
                                    <td><span class="badge bg-dark">AES</span></td>
                                    <td><span class="badge bg-warning text-dark">Seeking Job</span></td>
                                    <td><button class="btn btn-sm btn-outline-secondary">View Profile</button></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            <?php elseif ($page == 'analytics'): ?>

                <!-- 3. GRADUATE ANALYTICS -->
                <div class="card content-card">
                    <h3 class="fw-bold mb-3"><i class="fa-solid fa-chart-pie text-indigo me-2" style="color: #6366f1;"></i>RIASEC Archetype Distribution</h3>
                    <p class="text-muted">A clear breakdown of your graduate cohort's vocational personality profiles to assist industry matching.</p>
                    
                    <div class="row mt-4">
                        <div class="col-md-6 mb-3">
                            <label class="fw-semibold">Investigative (I) - e.g., Software Engineers, Researchers</label>
                            <div class="progress mb-3" style="height: 25px;">
                                <div class="progress-bar bg-info" role="progressbar" style="width: 45%;" aria-valuenow="45" aria-valuemin="0" aria-valuemax="100">45% of graduates</div>
                            </div>
                            <label class="fw-semibold">Realistic (R) - e.g., Network Admins, Engineers</label>
                            <div class="progress mb-3" style="height: 25px;">
                                <div class="progress-bar bg-secondary" role="progressbar" style="width: 30%;" aria-valuenow="30" aria-valuemin="0" aria-valuemax="100">30% of graduates</div>
                            </div>
                            <label class="fw-semibold">Artistic (A) - e.g., UI/UX Designers, Copywriters</label>
                            <div class="progress mb-3" style="height: 25px;">
                                <div class="progress-bar bg-danger" role="progressbar" style="width: 15%;" aria-valuenow="15" aria-valuemin="0" aria-valuemax="100">15% of graduates</div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="fw-semibold">Social (S) - e.g., HR Associates, Teachers</label>
                            <div class="progress mb-3" style="height: 25px;">
                                <div class="progress-bar bg-success" role="progressbar" style="width: 40%;" aria-valuenow="40" aria-valuemin="0" aria-valuemax="100">40% of graduates</div>
                            </div>
                            <label class="fw-semibold">Enterprising (E) - e.g., Project Leaders, Sales Execs</label>
                            <div class="progress mb-3" style="height: 25px;">
                                <div class="progress-bar bg-warning text-dark" role="progressbar" style="width: 25%;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">25% of graduates</div>
                            </div>
                            <label class="fw-semibold">Conventional (C) - e.g., Accountants, Data Analysts</label>
                            <div class="progress mb-3" style="height: 25px;">
                                <div class="progress-bar bg-dark" role="progressbar" style="width: 35%;" aria-valuenow="35" aria-valuemin="0" aria-valuemax="100">35% of graduates</div>
                            </div>
                        </div>
                    </div>
                </div>

            <?php elseif ($page == 'employment'): ?>

                <!-- 4. EMPLOYMENT STATISTICS -->
                <div class="card content-card">
                    <h3 class="fw-bold mb-3"><i class="fa-solid fa-briefcase text-indigo me-2" style="color: #6366f1;"></i>Placement & Employment Stats</h3>
                    
                    <div class="row g-3 mt-3">
                        <div class="col-md-6">
                            <div class="border rounded p-4 bg-light">
                                <h5 class="fw-bold">Employment Status Breakdown</h5>
                                <hr>
                                <ul class="list-group list-group-flush bg-transparent">
                                    <li class="list-group-item bg-transparent d-flex justify-content-between"><span>Employed within 6 months:</span> <strong>82%</strong></li>
                                    <li class="list-group-item bg-transparent d-flex justify-content-between"><span>Pursuing Postgraduate Studies:</span> <strong>10%</strong></li>
                                    <li class="list-group-item bg-transparent d-flex justify-content-between"><span>Unemployed / Freelance:</span> <strong>8%</strong></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border rounded p-4 bg-light">
                                <h5 class="fw-bold">Top Hiring Sectors</h5>
                                <hr>
                                <ul class="list-group list-group-flush bg-transparent">
                                    <li class="list-group-item bg-transparent d-flex justify-content-between"><span>Information Technology</span> <strong>38%</strong></li>
                                    <li class="list-group-item bg-transparent d-flex justify-content-between"><span>Business Operations</span> <strong>24%</strong></li>
                                    <li class="list-group-item bg-transparent d-flex justify-content-between"><span>Engineering & Manufacturing</span> <strong>18%</strong></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

            <?php elseif ($page == 'reports'): ?>

                <!-- 5. REPORTS -->
                <div class="card content-card">
                    <h3 class="fw-bold mb-3"><i class="fa-solid fa-file-invoice text-indigo me-2" style="color: #6366f1;"></i>Academic Reports Generator</h3>
                    <p class="text-muted font-monospace">Export and generate standard metrics reports for government accreditations and internal administration reviews.</p>
                    
                    <div class="row g-3 mt-3">
                        <div class="col-md-4">
                            <div class="border p-3 rounded text-center bg-light">
                                <i class="fa-regular fa-file-pdf fa-3x text-danger mb-3"></i>
                                <h5 class="fw-bold">Graduate Profile Summary</h5>
                                <button class="btn btn-sm btn-danger mt-2">Download PDF</button>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="border p-3 rounded text-center bg-light">
                                <i class="fa-regular fa-file-excel fa-3x text-success mb-3"></i>
                                <h5 class="fw-bold">Employment Excel Registry</h5>
                                <button class="btn btn-sm btn-success mt-2">Export CSV</button>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="border p-3 rounded text-center bg-light">
                                <i class="fa-regular fa-file-powerpoint fa-3x text-warning mb-3"></i>
                                <h5 class="fw-bold">RIASEC Cohort Analysis</h5>
                                <button class="btn btn-sm btn-warning mt-2 text-white">Generate Slides</button>
                            </div>
                        </div>
                    </div>
                </div>

            <?php elseif ($page == 'collaboration'): ?>

                <!-- 6. EMPLOYER COLLABORATION -->
                <div class="card content-card">
                    <h3 class="fw-bold mb-3"><i class="fa-solid fa-handshake text-indigo me-2" style="color: #6366f1;"></i>Industry Alliances & Talent Pipelines</h3>
                    <p class="text-muted">Coordinate recruitment campaigns, career fairs, and direct matching with companies searching for your academic portfolios.</p>
                    
                    <div class="list-group mt-3">
                        <div class="list-group-item p-3 d-flex justify-content-between align-items-center flex-wrap">
                            <div>
                                <h5 class="mb-1 fw-bold">Intel Corporation Malaysia</h5>
                                <p class="mb-1 text-muted small">Looking for: Electrical Engineering & Computer Science Graduates</p>
                                <span class="badge bg-success">Active Partnership</span>
                            </div>
                            <button class="btn btn-sm btn-outline-primary">Manage Pipeline</button>
                        </div>
                        <div class="list-group-item p-3 d-flex justify-content-between align-items-center flex-wrap">
                            <div>
                                <h5 class="mb-1 fw-bold">Maybank Berhad</h5>
                                <p class="mb-1 text-muted small">Looking for: Financial Analyst, Accountant Interns (Conventional/Social profiles)</p>
                                <span class="badge bg-warning text-dark">Pending Agreement</span>
                            </div>
                            <button class="btn btn-sm btn-primary">Review Proposal</button>
                        </div>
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