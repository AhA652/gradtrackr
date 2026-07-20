<?php
session_start();

// 1. Session & Role Validation
if (!isset($_SESSION['user_email']) || $_SESSION['user_type'] != "student") {
    header("Location: login.php");
    exit();
}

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
$stmt->close(); // explicitly free connection resource bounds

if (!$student) {
    die("Student profile record not found. Please contact administration.");
}

// 3. Handle Active Tab Routing Param Context
$page = isset($_GET['page']) ? $_GET['page'] : 'overview';

// 4. Metric Synthetics Calculation Logic
$enrolled_courses_count = 2; 
$job_applications_count = 5;
$skills_count = !empty($student['skills']) ? count(explode(',', $student['skills'])) : 0;

// 5. Presentational Components Assets Layout Engine
$studentName = $student['name'];
$studentAvatar = "https://images.unsplash.com/photo-1539571696357-5a69c17a67c6?auto=format&fit=crop&w=100&q=80";

// 6. Navigation Control Directory Matrix Map
$menuItems = [
    ['id' => 'profile',         'label' => 'My Profile',             'icon' => '👤'],
    ['id' => 'assessment',      'label' => 'Personality Assessment', 'icon' => '📝'],
    ['id' => 'riasec',          'label' => 'RIASEC Result',          'icon' => '📊'],
    ['id' => 'recommendations', 'label' => 'Career Recommendations', 'icon' => '💡'],
    ['id' => 'details',         'label' => 'Career Details',         'icon' => '🔍'],
    ['id' => 'skill_gap',       'label' => 'Skill Gap Analysis',     'icon' => '📉'],
    ['id' => 'resources',       'label' => 'Learning Resources',     'icon' => '📚'],
    ['id' => 'resume',          'label' => 'Resume Builder',         'icon' => '📄'],
    ['id' => 'portfolio',       'label' => 'Portfolio',              'icon' => '💼'],
    ['id' => 'saved',           'label' => 'Saved Careers',          'icon' => '❤️'],
    ['id' => 'report',          'label' => 'Career Report',          'icon' => '📥'],
    ['id' => 'settings',        'label' => 'Settings',               'icon' => '⚙️'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GradTrackr - Student Dashboard</title>
    <!-- Tailwind CSS for sleek UI styling -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen font-sans flex flex-col md:flex-row">

    <!-- SIDEBAR NAV -->
    <aside class="w-full md:w-64 bg-slate-900 text-white flex flex-col shrink-0 shadow-xl border-r border-slate-800 md:sticky md:top-0 md:h-screen">
        <!-- Logo Header -->
        <div class="p-6 border-b border-slate-800 flex items-center gap-3">
            <span class="text-2xl">🎓</span>
            <div>
                <h1 class="font-black text-lg leading-none tracking-wider text-blue-400">GradTrackr</h1>
                <span class="text-xs text-slate-400 font-semibold tracking-wide uppercase">Student Hub</span>
            </div>
        </div>

        <!-- Student Mini Profile Summary -->
        <div class="p-4 mx-4 my-3 bg-slate-800/50 rounded-lg flex items-center gap-3">
            <img src="<?php echo $studentAvatar; ?>" alt="Avatar" class="w-10 h-10 rounded-full object-cover border border-slate-700">
            <div class="overflow-hidden">
                <p class="text-sm font-bold truncate text-slate-100"><?php echo htmlspecialchars($studentName); ?></p>
                <span class="text-xs text-emerald-400 font-medium">● Active Student</span>
            </div>
        </div>

        <!-- Navigation items list -->
        <nav class="flex-1 px-4 pb-4 space-y-1 overflow-y-auto custom-scrollbar">
            <?php foreach ($menuItems as $item): ?>
                <button 
                    onclick="switchTab('<?php echo $item['id']; ?>')" 
                    id="nav-btn-<?php echo $item['id']; ?>"
                    class="nav-button w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-slate-400 hover:text-white hover:bg-slate-800/80 transition-all duration-150 group"
                >
                    <span class="text-base group-hover:scale-110 transition-transform"><?php echo $item['icon']; ?></span>
                    <span><?php echo $item['label']; ?></span>
                </button>
            <?php endforeach; ?>
        </nav>
        
        <!-- Bottom Log Out footer option -->
        <div class="p-4 border-t border-slate-800">
            <a href="logout.php" class="w-full flex items-center gap-3 px-3 py-2 text-sm font-medium text-rose-400 hover:bg-rose-950/30 rounded-lg transition-colors">
                <span>🚪</span> <span>Log Out</span>
            </a>
        </div>
    </aside>

    <!-- MAIN APP HUB WORKSPACE -->
    <main class="flex-1 min-w-0 p-6 lg:p-10">
        
        <!-- Tab Content Wrapper: Modules toggled dynamically -->
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-6 lg:p-8 min-h-[500px]">
            
            <!-- 1. MY PROFILE -->
            <div id="tab-profile" class="tab-content hidden">
                <h2 class="text-2xl font-bold text-slate-900 mb-2">My Profile</h2>
                <p class="text-slate-500 mb-6">Manage your educational parameters and contact settings.</p>
                <div class="bg-slate-50 p-4 border border-slate-200 rounded-lg text-slate-600 text-sm">
                    [Insert standard HTML form fields for email, major, university, graduation year]
                </div>
            </div>

            <!-- 2. PERSONALITY ASSESSMENT -->
            <div id="tab-assessment" class="tab-content hidden">
                <h2 class="text-2xl font-bold text-slate-900 mb-2">Personality Assessment</h2>
                <p class="text-slate-500 mb-6">Take or retake psychological tests to measure work interests.</p>
                <button class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-5 rounded-lg text-sm shadow-sm transition-colors">
                    Start Assessment &rarr;
                </button>
            </div>

            <!-- 3. RIASEC RESULT -->
            <div id="tab-riasec" class="tab-content hidden">
                <h2 class="text-2xl font-bold text-slate-900 mb-2">RIASEC Holland Code Result</h2>
                <p class="text-slate-500 mb-6">Your scores across Realistic, Investigative, Artistic, Social, Enterprising, and Conventional themes.</p>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    <div class="p-4 bg-orange-50 border border-orange-100 rounded-lg"><span class="font-bold block">Social</span> Score: 85%</div>
                    <div class="p-4 bg-blue-50 border border-blue-100 rounded-lg"><span class="font-bold block">Investigative</span> Score: 72%</div>
                    <div class="p-4 bg-purple-50 border border-purple-100 rounded-lg"><span class="font-bold block">Artistic</span> Score: 60%</div>
                </div>
            </div>

            <!-- 4. CAREER RECOMMENDATIONS -->
            <div id="tab-recommendations" class="tab-content hidden">
                <h2 class="text-2xl font-bold text-slate-900 mb-2">Career Recommendations</h2>
                <p class="text-slate-500 mb-6">Algorithmic roles calculated from your assessment scores.</p>
                <ul class="space-y-3">
                    <li class="p-4 border border-slate-200 rounded-lg hover:border-blue-400 cursor-pointer">💼 Data Scientist (94% Match)</li>
                    <li class="p-4 border border-slate-200 rounded-lg hover:border-blue-400 cursor-pointer">💼 Business Systems Systems Analyst (88% Match)</li>
                </ul>
            </div>

            <!-- 5. CAREER DETAILS -->
            <div id="tab-details" class="tab-content hidden">
                <h2 class="text-2xl font-bold text-slate-900 mb-2">Career Details</h2>
                <p class="text-slate-500 mb-6">Deep dive overview into day-to-day work tasks, growth outlooks, and median salaries.</p>
            </div>

            <!-- 6. SKILL GAP ANALYSIS -->
            <div id="tab-skill_gap" class="tab-content hidden">
                <h2 class="text-2xl font-bold text-slate-900 mb-2">Skill Gap Analysis</h2>
                <p class="text-slate-500 mb-6">A comparison matching your known skillsets against market requirements for saved jobs.</p>
            </div>

            <!-- 7. LEARNING RESOURCES -->
            <div id="tab-resources" class="tab-content hidden">
                <h2 class="text-2xl font-bold text-slate-900 mb-2">Learning Resources</h2>
                <p class="text-slate-500 mb-6">Recommended standard online certifications, micro-credentials, and books targeting your skill gaps.</p>
            </div>

            <!-- 8. RESUME BUILDER -->
            <div id="tab-resume" class="tab-content hidden">
                <h2 class="text-2xl font-bold text-slate-900 mb-2">Resume Builder</h2>
                <p class="text-slate-500 mb-6">Compile an industry-standard ATS-friendly resume to export as PDF.</p>
            </div>

            <!-- 9. PORTFOLIO -->
            <div id="tab-portfolio" class="tab-content hidden">
                <h2 class="text-2xl font-bold text-slate-900 mb-2">My Showcase Portfolio</h2>
                <p class="text-slate-500 mb-6">Link your projects, GitHub repositories, or Figma design works for employers to inspect.</p>
            </div>

            <!-- 10. SAVED CAREERS -->
            <div id="tab-saved" class="tab-content hidden">
                <h2 class="text-2xl font-bold text-slate-900 mb-2">Saved Careers</h2>
                <p class="text-slate-500 mb-6">Your bookmarked industries and career profiles for monitoring.</p>
            </div>

            <!-- 11. CAREER REPORT -->
            <div id="tab-report" class="tab-content hidden">
                <h2 class="text-2xl font-bold text-slate-900 mb-2">Download Career Report</h2>
                <p class="text-slate-500 mb-6">Generate an extensive complete summary tracking your behavioral mapping data.</p>
                <button class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 px-5 rounded-lg text-sm shadow-sm transition-colors">
                    📥 Export Full PDF Report
                </button>
            </div>

            <!-- 12. SETTINGS -->
            <div id="tab-settings" class="tab-content hidden">
                <h2 class="text-2xl font-bold text-slate-900 mb-2">Account Settings</h2>
                <p class="text-slate-500 mb-6">Modify notification presets, security logs, or change your account password.</p>
            </div>

        </div>
    </main>

    <!-- FRONT-END CLIENT INTERACTIVES -->
    <script>
        // Switch view functionality
        function switchTab(tabId) {
            // 1. Hide all text tab workspace divs completely
            const contents = document.querySelectorAll('.tab-content');
            contents.forEach(content => content.classList.add('hidden'));

            // 2. Remove highlighted styling properties from all nav links
            const buttons = document.querySelectorAll('.nav-button');
            buttons.forEach(btn => {
                btn.classList.remove('bg-blue-600', 'text-white', 'hover:bg-blue-600');
                btn.classList.add('text-slate-400', 'hover:text-white', 'hover:bg-slate-800/80');
            });

            // 3. Reveal the intended current tab content div block
            const activeTab = document.getElementById('tab-' + tabId);
            if(activeTab) {
                activeTab.classList.remove('hidden');
            }

            // 4. Paint selected styling highlight variables on target tab button active instance
            const activeBtn = document.getElementById('nav-btn-' + tabId);
            if(activeBtn) {
                activeBtn.classList.remove('text-slate-400', 'hover:bg-slate-800/80');
                activeBtn.classList.add('bg-blue-600', 'text-white');
            }
            
            // Optional UX optimization: auto-scroll back to view container target when using phone view
            if (window.innerWidth < 768) {
                window.scrollTo({top: document.querySelector('main').offsetTop - 20, behavior: 'smooth'});
            }
        }

        // Initialize display configuration: default land user context directly inside My Profile dashboard segment
        document.addEventListener("DOMContentLoaded", () => {
            switchTab('profile');
        });
    </script>
</body>
</html>