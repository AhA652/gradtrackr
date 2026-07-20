<?php
session_start();
include "database/conn.php";
// Check student session
if (!isset($_SESSION['student_email'])) {
    die("Student session not found.");
}

$email = $_SESSION['student_email'];


    $profile_sql = "
    SELECT 
        student_id,
        name,
        programme_taken
    FROM student_profiles 
    WHERE email = ?
    ";


    $stmt = $conn->prepare($profile_sql);

    $stmt->bind_param(
        "s",
        $email
    );

    $stmt->execute();

    $student = $stmt->get_result()->fetch_assoc();


    if(!$student){
        die("Student profile not found.");
    }


    // Store profile information

    $student_id = $student['student_id'];
    $programme = $student['programme_taken'];
    $student_name = $student['name'];


// Format database fields
$skills_list = !empty($student['skills']) ? explode(',', $student['skills']) : [];
$career_interests = !empty($student['career_interest']) ? explode(',', $student['career_interest']) : [];

$riasec_summary = "Demonstrates strong characteristics aligned with your primary assessment results. Highly suited for analytical environments requiring strategic decision-making and structural innovation.";
?>

<style>
    .resume-builder-layout {
        display: grid;
        grid-template-columns: 1.2fr 1fr;
        gap: 2rem;
        align-items: start;
        margin-top: 1.5rem;
    }

    /* STEP-BY-STEP ACORDION / TAB STRUCTURE */
    .section-accordions {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .accordion-item {
        background: var(--card-bg);
        border: 1px solid var(--border-ui);
        border-radius: 12px;
        overflow: hidden;
    }

    .accordion-header {
        padding: 1rem 1.25rem;
        background: #ffffff;
        font-weight: 600;
        font-size: 0.95rem;
        color: var(--text-main);
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        border-bottom: 1px solid transparent;
        transition: background 0.2s;
    }

    .accordion-header:hover {
        background: var(--bg-slate);
    }

    .accordion-item.active .accordion-header {
        border-color: var(--border-ui);
        background: #fafafa;
        color: var(--primary-teal);
    }

    .accordion-content {
        padding: 1.25rem;
        display: none;
        flex-direction: column;
        gap: 1rem;
        background: #ffffff;
    }

    .accordion-item.active .accordion-content {
        display: flex;
    }

    /* GENERAL FORM STYLING */
    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 0.4rem;
    }

    .form-group label {
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        color: var(--text-secondary);
    }

    .form-control {
        padding: 0.65rem 0.9rem;
        border: 1px solid var(--border-ui);
        border-radius: 6px;
        font-size: 0.9rem;
        color: var(--text-main);
    }

    .form-control:focus {
        border-color: var(--primary-teal);
        outline: none;
    }

    /* RESUME A4 PAPER PREVIEW SIMULATION */
    .resume-paper-preview {
        background: #ffffff;
        border: 1px solid var(--border-ui);
        border-radius: 4px;
        padding: 3rem 2.5rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.03);
        min-height: 800px;
        position: sticky;
        top: 1.5rem;
        font-size: 0.9rem;
        line-height: 1.5;
    }

    .res-header {
        border-bottom: 2px solid var(--primary-teal);
        padding-bottom: 1rem;
        margin-bottom: 1.25rem;
    }

    .res-name {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--text-main);
    }

    .res-title {
        font-size: 1rem;
        font-weight: 600;
        color: var(--primary-teal);
        margin-top: 0.15rem;
    }

    .res-contact {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
        font-size: 0.8rem;
        color: var(--text-secondary);
        margin-top: 0.5rem;
    }

    .res-block {
        margin-bottom: 1.25rem;
    }

    .res-heading {
        font-size: 0.95rem;
        font-weight: 700;
        text-transform: uppercase;
        color: var(--text-main);
        border-bottom: 1px solid var(--border-ui);
        padding-bottom: 0.2rem;
        margin-bottom: 0.5rem;
        letter-spacing: 0.5px;
    }

    .res-text {
        color: #334155;
        font-size: 0.85rem;
        white-space: pre-line;
    }

    .res-badges {
        display: flex;
        flex-wrap: wrap;
        gap: 0.4rem;
        margin-top: 0.35rem;
    }

    .res-tag {
        background: var(--bg-slate);
        border: 1px solid var(--border-ui);
        padding: 0.25rem 0.5rem;
        border-radius: 4px;
        font-size: 0.8rem;
    }

    .action-top-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
    }

    .btn-download {
        background: var(--primary-teal);
        color: #fff;
        border: none;
        padding: 0.65rem 1.25rem;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    /* BROWSER EXPORT INTERCEPT PRINT RULE ENGINE */
    @media print {
        body * { visibility: hidden; }
        .resume-paper-preview, .resume-paper-preview * { visibility: visible; }
        .resume-paper-preview { position: absolute; left: 0; top: 0; width: 100%; border: none; box-shadow: none; padding: 0; }
    }
</style>

<div class="action-top-bar">
    <div>
        <h1 class="text-2xl">Resume Engine Workspace</h1>
        <p class="text-slate-500">Configure layout elements using profile tracking metrics.</p>
    </div>
    <button onclick="window.print()" class="btn-download">
        <i class="fa-solid fa-download"></i> Export Document PDF
    </button>
</div>

<div class="resume-builder-layout">

    <!-- LEFT SIDE: SEQUENTIAL PIPELINE FIELDS -->
    <div class="section-accordions">

        <!-- 1. PERSONAL INFORMATION -->
        <div class="accordion-item active">
            <div class="accordion-header" onclick="toggleAccordion(this)"><i class="fa-solid fa-user"></i> 1. Personal Information</div>
            <div class="accordion-content">
                <div class="form-row">
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" id="formName" class="form-control" value="<?php echo htmlspecialchars($student['name']); ?>" oninput="syncPreview()">
                    </div>
                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="text" id="formPhone" class="form-control" value="<?php echo htmlspecialchars($student['phone'] ?? ''); ?>" oninput="syncPreview()">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" id="formEmail" class="form-control" value="<?php echo htmlspecialchars($student['email']); ?>" oninput="syncPreview()">
                    </div>
                    <div class="form-group">
                        <label>Location / City</label>
                        <input type="text" id="formLocation" class="form-control" value="<?php echo htmlspecialchars($student['location'] ?? ''); ?>" oninput="syncPreview()">
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. CAREER OBJECTIVE -->
        <div class="accordion-item">
            <div class="accordion-header" onclick="toggleAccordion(this)"><i class="fa-solid fa-bullseye"></i> 2. Career Objective</div>
            <div class="accordion-content">
                <div class="form-group">
                    <label>Target Professional Goal Title</label>
                    <input type="text" id="formGoal" class="form-control" value="<?php echo htmlspecialchars($student['career_goal'] ?? 'Graduate Associate'); ?>" oninput="syncPreview()">
                </div>
                <div class="form-group">
                    <label>Objective Summary Statement</label>
                    <textarea id="formObjectiveText" class="form-control" rows="3" oninput="syncPreview()">To secure an entry-level professional track matching core technical proficiencies. Aiming to apply educational foundation to generate real-world value inside fast-paced target business environments.</textarea>
                </div>
            </div>
        </div>

        <!-- 3. EDUCATION -->
        <div class="accordion-item">
            <div class="accordion-header" onclick="toggleAccordion(this)"><i class="fa-solid fa-graduation-cap"></i> 3. Education</div>
            <div class="accordion-content">
                <div class="form-group">
                    <label>Institution Name</label>
                    <input type="text" id="formInstitution" class="form-control" value="<?php echo htmlspecialchars($student['institution'] ?? ''); ?>" oninput="syncPreview()">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Degree / Qualification Level</label>
                        <input type="text" id="formQual" class="form-control" value="<?php echo htmlspecialchars($student['qualification_level'] ?? ''); ?>" oninput="syncPreview()">
                    </div>
                    <div class="form-group">
                        <label>Graduation Year</label>
                        <input type="number" id="formGradYear" class="form-control" value="<?php echo htmlspecialchars($student['graduation_year'] ?? '2026'); ?>" oninput="syncPreview()">
                    </div>
                </div>
                <div class="form-group">
                    <label>Programme / Field of Study</label>
                    <input type="text" id="formProg" class="form-control" value="<?php echo htmlspecialchars($student['programme_taken'] ?? ''); ?>" oninput="syncPreview()">
                </div>
            </div>
        </div>

        <!-- 4. SKILLS -->
        <div class="accordion-item">
            <div class="accordion-header" onclick="toggleAccordion(this)"><i class="fa-solid fa-screwdriver-wrench"></i> 4. Skills & Core Competencies</div>
            <div class="accordion-content">
                <div class="form-group">
                    <label>Skills Array (Comma Separated)</label>
                    <input type="text" id="formSkills" class="form-control" value="<?php echo htmlspecialchars($student['skills'] ?? ''); ?>" placeholder="e.g., Python, SQL, Project Management" oninput="syncPreview()">
                </div>
            </div>
        </div>

        <!-- 5. CAREER INTEREST -->
        <div class="accordion-item">
            <div class="accordion-header" onclick="toggleAccordion(this)"><i class="fa-solid fa-heart"></i> 5. Career Interests</div>
            <div class="accordion-content">
                <div class="form-group">
                    <label>Functional Interest Mapping Areas</label>
                    <input type="text" id="formInterests" class="form-control" value="<?php echo htmlspecialchars($student['career_interest'] ?? ''); ?>" placeholder="e.g., Software Engineering, Systems Analysis" oninput="syncPreview()">
                </div>
            </div>
        </div>

        <!-- 6. PREFERRED INDUSTRY -->
        <div class="accordion-item">
            <div class="accordion-header" onclick="toggleAccordion(this)"><i class="fa-solid fa-building"></i> 6. Preferred Industry</div>
            <div class="accordion-content">
                <div class="form-group">
                    <label>Target Economic Markets / Sectors</label>
                    <input type="text" id="formIndustry" class="form-control" value="<?php echo htmlspecialchars($student['preferred_industry'] ?? ''); ?>" oninput="syncPreview()">
                </div>
            </div>
        </div>

        <!-- 7. PERSONALITY SUMMARY (RIASEC) -->
        <div class="accordion-item">
            <div class="accordion-header" onclick="toggleAccordion(this)"><i class="fa-solid fa-chart-pie"></i> 7. Personality Summary (RIASEC)</div>
            <div class="accordion-content">
                <div class="form-group">
                    <label>RIASEC Analytical Metric Overview</label>
                    <textarea id="formRiasec" class="form-control" rows="3" oninput="syncPreview()"><?php echo htmlspecialchars($riasec_summary); ?></textarea>
                </div>
            </div>
        </div>

    </div>

    <!-- RIGHT SIDE: PREVIEW RESUME AREA -->
    <div class="resume-paper-preview" id="resumePreviewCanvas">
        
        <!-- HEADER COMPONENT -->
        <div class="res-header">
            <div class="res-name" id="viewName">Name Container</div>
            <div class="res-title" id="viewGoal">Target Goal Block</div>
            <div class="res-contact">
                <span id="viewEmail"><i class="fa-solid fa-envelope"></i> -</span>
                <span id="viewPhone"><i class="fa-solid fa-phone"></i> -</span>
                <span id="viewLocation"><i class="fa-solid fa-location-dot"></i> -</span>
            </div>
        </div>

        <!-- CAREER OBJECTIVE SECTION -->
        <div class="res-block">
            <div class="res-heading">Career Objective</div>
            <div class="res-text" id="viewObjective">Objective statement text.</div>
        </div>

        <!-- EDUCATION SECTION -->
        <div class="res-block">
            <div class="res-heading">Education History</div>
            <div style="display: flex; justify-content: space-between; font-weight: 600;">
                <span id="viewInst">Institution</span>
                <span id="viewGrad">Year</span>
            </div>
            <div style="color: var(--primary-teal); font-weight: 500; font-size: 0.85rem;" id="viewDegree">Degree / Program Info</div>
        </div>

        <!-- RIASEC COGNITIVE STRENGTHS PROFILE -->
        <div class="res-block">
            <div class="res-heading">Behavioral Personality Assessment Profile</div>
            <div class="res-text" id="viewRiasec">Psychometric tracking data indicator values context framework.</div>
        </div>

        <!-- SKILLS LIST -->
        <div class="res-block">
            <div class="res-heading">Technical Skills & Competencies</div>
            <div class="res-badges" id="viewSkills"></div>
        </div>

        <!-- TARGET SECTOR STRATEGY BLOCK -->
        <div class="res-block">
            <div class="res-heading">Target Placement Matrix</div>
            <div style="font-size: 0.85rem;">
                <strong>Preferred Sector:</strong> <span id="viewIndustry">-</span>
            </div>
            <div style="font-size: 0.85rem; margin-top: 0.25rem;">
                <strong>Domain Specializations:</strong> <span id="viewInterests">-</span>
            </div>
        </div>

    </div>
</div>

<script>
// Dynamic Section Controller
function toggleAccordion(element) {
    const item = element.parentElement;
    const isActive = item.classList.contains('active');
    
    document.querySelectorAll('.accordion-item').forEach(i => i.classList.remove('active'));
    
    if(!isActive) {
        item.classList.add('active');
    }
}

// Synchronizer Rendering Engine
function syncPreview() {
    // Basic fields
    document.getElementById('viewName').innerText = document.getElementById('formName').value;
    document.getElementById('viewPhone').innerHTML = '<i class="fa-solid fa-phone"></i> ' + document.getElementById('formPhone').value;
    document.getElementById('viewEmail').innerHTML = '<i class="fa-solid fa-envelope"></i> ' + document.getElementById('formEmail').value;
    document.getElementById('viewLocation').innerHTML = '<i class="fa-solid fa-location-dot"></i> ' + document.getElementById('formLocation').value;
    
    document.getElementById('viewGoal').innerText = document.getElementById('formGoal').value;
    document.getElementById('viewObjective').innerText = document.getElementById('formObjectiveText').value;
    
    // Education fields
    document.getElementById('viewInst').innerText = document.getElementById('formInstitution').value;
    document.getElementById('viewGrad').innerText = 'Graduation: ' + document.getElementById('formGradYear').value;
    document.getElementById('viewDegree').innerText = document.getElementById('formQual').value + ' — ' + document.getElementById('formProg').value;
    
    // Complex mapping areas
    document.getElementById('viewIndustry').innerText = document.getElementById('formIndustry').value;
    document.getElementById('viewInterests').innerText = document.getElementById('formInterests').value;
    document.getElementById('viewRiasec').innerText = document.getElementById('formRiasec').value;

    // Badge Render Arrays split by comma delimiters
    parseBadges('formSkills', 'viewSkills');
}

function parseBadges(inputId, viewId) {
    const container = document.getElementById(viewId);
    const textVal = document.getElementById(inputId).value;
    container.innerHTML = '';
    
    if(textVal.trim() !== "") {
        textVal.split(',').forEach(item => {
            if(item.trim() !== "") {
                const span = document.createElement('span');
                span.className = 'res-tag';
                span.innerText = item.trim();
                container.appendChild(span);
            }
        });
    }
}

// Fire runtime initializing render payload on view component boot lifecycle context hook
window.addEventListener('DOMContentLoaded', syncPreview);
</script>