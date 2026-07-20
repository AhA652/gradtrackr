<?php
require_once 'database/conn.php';

try {
    // 1. $conn->query() immediately executes the SQL statement for a regular SELECT query
    $result = $conn->query("SELECT * FROM jobs ORDER BY id DESC");
    
    // 2. Fetch all the rows out of the result object as an associative array
    $jobs = $result->fetch_all(MYSQLI_ASSOC);
    
} catch (Exception $e) {
    // Catch general exceptions since MySQLi doesn't use PDOException
    die("Error retrieving jobs: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GradTrackr - Market Jobs Explorer</title>
    <!-- Tailwind CSS for sleek UI styling -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>

        
/* ==========================================================================
   2. Navbar Styles
   ========================================================================== */
.navbar {
    background-color: var(--white);
    width: 100%;
    padding: 1.25rem 2rem;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
}

.nav-container {
    max-width: 1400px;
    margin: 0 auto;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.logo-area {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.logo-icon {
    background-image: url('mortar.png'); 
    background-repeat: no-repeat; 
    background-position: center;
    background-size: contain;     
    border-radius: 8px; 
    /*background-color: var(--bg-cyan);
    border-radius: 8px;*/
}

.small-logo {
    width: 32px;
    height: 32px;
}

.logo-text {
    color: var(--text-dark);
    font-size: 1.35rem;
    font-weight: 700;
    letter-spacing: -0.5px;
}

.back-home {
    color: var(--text-muted);
    text-decoration: none;
    font-size: 0.95rem;
    font-weight: 500;
    transition: color 0.2s ease;
}

.back-home:hover {
    color: var(--text-dark);
}

    </style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen">

    <header class="navbar">
        <div class="nav-container">
            <div class="logo-area">
                <div class="logo-icon small-logo"></div>
                <span class="logo-text">GradTrackr</span>
            </div>
            <a href="index.html" class="back-home">← Back to Home</a>
        </div>
    </header>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <!-- Header -->
        <header class="mb-8">
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">GradTrackr Jobs Portal</h1>
            <p class="text-slate-600 mt-2 text-base">Explore active entry-level roles and internships available in the market.</p>
        </header>

        <!-- Search Bar -->
        <div class="mb-6 max-w-md">
            <label for="searchInput" class="sr-only">Search jobs</label>
            <div class="relative">
                <input 
                    type="text" 
                    id="searchInput" 
                    placeholder="Search by job title, company, or skills..." 
                    class="w-full pl-4 pr-10 py-3 border border-slate-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm"
                >
            </div>
        </div>

        <!-- Main Layout Split: Table on left, details on right if clicked -->
        <div class="flex flex-col lg:flex-row gap-8">
            
            <!-- Table Container -->
            <div id="tableContainer" class="w-full transition-all duration-300 ease-in-out">
                <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Job Role & Company</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider hidden sm:table-cell">Location</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider hidden md:table-cell">Type</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Salary Range</th>
                                <th scope="col" class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody id="jobTableBody" class="divide-y divide-slate-100 bg-white">
                            <?php if (empty($jobs)): ?>
                                <tr>
                                    <td colspan="5" class="px-6 py-10 text-center text-slate-500 text-sm">
                                        No jobs are currently available in the database.
                                    </td>
                                endforeach; ?>
                            <?php else: ?>
                                <?php foreach ($jobs as $job): 
                                    // Prepare safe skills array for data-job dataset attribute
                                    $skillsArray = array_map('trim', explode(',', $job['skills']));
                                    
                                    // Compile a clean object for JavaScript mapping
                                    $jobJson = [
                                        "id" => $job['id'],
                                        "title" => $job['title'],
                                        "company" => $job['company'],
                                        "location" => $job['location'],
                                        "salary" => $job['salary'],
                                        "type" => $job['type'],
                                        "experience" => $job['experience'],
                                        "description" => $job['description'],
                                        "skills" => $skillsArray
                                    ];
                                ?>
                                    <tr 
                                        class="job-row hover:bg-slate-50 transition-colors cursor-pointer" 
                                        data-job='<?php echo htmlspecialchars(json_encode($jobJson), ENT_QUOTES, 'UTF-8'); ?>'
                                    >
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex flex-col">
                                                <span class="text-sm font-semibold text-slate-900 leading-tight"><?php echo htmlspecialchars($job['title']); ?></span>
                                                <span class="text-xs text-blue-600 font-medium mt-1"><?php echo htmlspecialchars($job['company']); ?></span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600 hidden sm:table-cell">
                                            <?php echo htmlspecialchars($job['location']); ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600 hidden md:table-cell">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-800">
                                                <?php echo htmlspecialchars($job['type']); ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-emerald-600">
                                            <?php echo htmlspecialchars($job['salary']); ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <button class="text-blue-600 hover:text-blue-900 transition-colors">
                                                View details &rarr;
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            
                            <!-- No Results message row for JS Filter -->
                            <tr id="noResultsRow" class="hidden">
                                <td colspan="5" class="px-6 py-10 text-center text-slate-500 text-sm">
                                    No matching jobs found. Try adjusting your keywords!
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Detail Sidebar (Initially hidden) -->
            <div id="detailsSidebar" class="w-full lg:w-[450px] bg-white border border-slate-200 rounded-xl shadow-md p-6 h-fit hidden sticky top-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <span id="detailCompany" class="text-xs font-bold text-blue-600 uppercase tracking-wide">Company</span>
                        <h2 id="detailTitle" class="text-xl font-bold text-slate-900 mt-1 leading-snug">Job Position</h2>
                    </div>
                    <button id="closeDetails" class="text-slate-400 hover:text-slate-600 text-lg p-1">&times;</button>
                </div>
                
                <div class="space-y-4">
                    <div>
                        <span class="text-xs font-medium text-slate-400 block uppercase">Location</span>
                        <span id="detailLocation" class="text-sm font-medium text-slate-700">Location</span>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <span class="text-xs font-medium text-slate-400 block uppercase">Job Type</span>
                            <span id="detailType" class="text-sm font-semibold text-slate-700">Type</span>
                        </div>
                        <div>
                            <span class="text-xs font-medium text-slate-400 block uppercase">Salary</span>
                            <span id="detailSalary" class="text-sm font-bold text-emerald-600">Salary</span>
                        </div>
                    </div>

                    <div>
                        <span class="text-xs font-medium text-slate-400 block uppercase">Experience Required</span>
                        <span id="detailExperience" class="text-sm font-medium text-slate-700">0-1 Years</span>
                    </div>

                    <hr class="border-slate-100">

                    <div>
                        <h4 class="text-sm font-bold text-slate-800 mb-1">Description</h4>
                        <p id="detailDescription" class="text-sm text-slate-600 leading-relaxed">Detailed info goes here...</p>
                    </div>

                    <div>
                        <h4 class="text-sm font-bold text-slate-800 mb-2">Key Skills</h4>
                        <div id="detailSkills" class="flex flex-wrap gap-1.5">
                            <!-- Skill Badges injected by JavaScript -->
                        </div>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-slate-100 flex gap-3">
                    <button class="flex-1 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold py-2.5 px-4 rounded-lg transition-colors shadow-sm">
                        Apply Now
                    </button>
                    <button class="px-4 py-2.5 border border-slate-200 hover:bg-slate-50 text-sm font-semibold rounded-lg text-slate-700 transition-colors">
                        Save Job
                    </button>
                </div>
            </div>

        </div>
    </div>

    <!-- Interactive Logic (Vanilla JavaScript) -->
    <script>
        const searchInput = document.getElementById('searchInput');
        const jobRows = document.querySelectorAll('.job-row');
        const noResultsRow = document.getElementById('noResultsRow');

        const tableContainer = document.getElementById('tableContainer');
        const detailsSidebar = document.getElementById('detailsSidebar');
        const closeDetailsBtn = document.getElementById('closeDetails');

        // Sidebar detail fields
        const detailCompany = document.getElementById('detailCompany');
        const detailTitle = document.getElementById('detailTitle');
        const detailLocation = document.getElementById('detailLocation');
        const detailType = document.getElementById('detailType');
        const detailSalary = document.getElementById('detailSalary');
        const detailExperience = document.getElementById('detailExperience');
        const detailDescription = document.getElementById('detailDescription');
        const detailSkills = document.getElementById('detailSkills');

        // 1. Live Client-Side Search Filter
        searchInput.addEventListener('input', (e) => {
            const query = e.target.value.toLowerCase();
            let matchesFound = 0;

            jobRows.forEach(row => {
                const jobData = JSON.parse(row.dataset.job);
                const title = jobData.title.toLowerCase();
                const company = jobData.company.toLowerCase();
                const skillsString = jobData.skills.join(' ').toLowerCase();

                if (title.includes(query) || company.includes(query) || skillsString.includes(query)) {
                    row.classList.remove('hidden');
                    matchesFound++;
                } else {
                    row.classList.add('hidden');
                }
            });

            if (matchesFound === 0) {
                noResultsRow.classList.remove('hidden');
            } else {
                noResultsRow.classList.add('hidden');
            }
        });

        // 2. Click Row -> Reveal Sidebar
        jobRows.forEach(row => {
            row.addEventListener('click', () => {
                const jobData = JSON.parse(row.dataset.job);
                populateSidebar(jobData);
            });
        });

        function populateSidebar(job) {
            detailCompany.textContent = job.company;
            detailTitle.textContent = job.title;
            detailLocation.textContent = job.location;
            detailType.textContent = job.type;
            detailSalary.textContent = job.salary;
            detailExperience.textContent = job.experience;
            detailDescription.textContent = job.description;

            // Render skill chips
            detailSkills.innerHTML = '';
            job.skills.forEach(skill => {
                const badge = document.createElement('span');
                badge.className = "inline-flex items-center px-2.5 py-0.5 rounded bg-blue-50 text-blue-700 text-xs font-semibold border border-blue-100";
                badge.textContent = skill;
                detailSkills.appendChild(badge);
            });

            // Layout Shift: Shrink table column to fit the sidebar side-by-side
            tableContainer.classList.remove('w-full');
            tableContainer.classList.add('lg:w-2/3');
            detailsSidebar.classList.remove('hidden');
        }

        // 3. Close Sidebar
        closeDetailsBtn.addEventListener('click', () => {
            tableContainer.classList.remove('lg:w-2/3');
            tableContainer.classList.add('w-full');
            detailsSidebar.classList.add('hidden');
        });
    </script>
</body>
</html>