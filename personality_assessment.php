<?php
session_start();

// Database processing header block
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    include "database/conn.php";
    
    // Retrieve active student identification from global session state
    $email = $_SESSION['student_email'] ?? '';
    if (empty($email)) {
        echo json_encode(["status" => "error", "message" => "No active student profile session found. Please fill out profile first."]);
        exit;
    }

    // Capture incoming test values
    $r1 = intval($_POST['r1'] ?? 0); $r2 = intval($_POST['r2'] ?? 0); $r3 = intval($_POST['r3'] ?? 0);
    $i1 = intval($_POST['i1'] ?? 0); $i2 = intval($_POST['i2'] ?? 0); $i3 = intval($_POST['i3'] ?? 0);
    $a1 = intval($_POST['a1'] ?? 0); $a2 = intval($_POST['a2'] ?? 0); $a3 = intval($_POST['a3'] ?? 0);
    $s1 = intval($_POST['s1'] ?? 0); $s2 = intval($_POST['s2'] ?? 0); $s3 = intval($_POST['s3'] ?? 0);
    $e1 = intval($_POST['e1'] ?? 0); $e2 = intval($_POST['e2'] ?? 0); $e3 = intval($_POST['e3'] ?? 0);
    $c1 = intval($_POST['c1'] ?? 0); $c2 = intval($_POST['c2'] ?? 0); $c3 = intval($_POST['c3'] ?? 0);

    // Calculate averages (RIASEC scoring algorithm out of 5.0 max points)
    $score_r = ($r1 + $r2 + $r3) / 3;
    $score_i = ($i1 + $i2 + $i3) / 3;
    $score_a = ($a1 + $a2 + $a3) / 3;
    $score_s = ($s1 + $s2 + $s3) / 3;
    $score_e = ($e1 + $e2 + $e3) / 3;
    $score_c = ($c1 + $c2 + $c3) / 3;

    // Insert statement using existing row entry indexed securely by unique Email address
    $sql = "INSERT INTO riasec_results
    (student_email,realistic,investigative,artistic,social,enterprising,conventional)
    VALUES
    (?,?,?,?,?,?,?)";


    $stmt = $conn->prepare($sql);


    $stmt->bind_param("sdddddd",$email,$score_r,$score_i,$score_a,$score_s,$score_e,$score_c);

    if ($stmt->execute()) {

        // Get newly inserted RIASEC assessment ID
        $result_id = $conn->insert_id;
        echo json_encode([
            "status" => "success",
            "profile_id"=>$email
        ]);
    } else {

        echo json_encode([
            "status" => "error",
            "message" => "Database execution error: " . $stmt->error
        ]);

    }

    $stmt->close();
    $conn->close();
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personality Assessment - GradTrackr</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-color: #f8f9fa;
            --card-bg: #ffffff;
            --primary-teal: #00a8cc;
            --primary-hover: #008eb0;
            --text-dark: #1e293b;
            --text-muted: #64748b;
            --border-light: #e2e8f0;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Navbar Layout matching images */
        .navbar {
            background-color: #ffffff;
            border-bottom: 1px solid var(--border-light);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo-area {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .logo-icon {
            width: 24px;
            height: 24px;
            background-color: var(--primary-teal);
            border-radius: 6px;
        }

        .logo-text {
            font-weight: 700;
            font-size: 1.15rem;
            color: var(--text-dark);
        }

        .back-home {
            color: var(--text-muted);
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.2s;
        }

        .back-home:hover {
            color: var(--text-dark);
        }

        /* Form Card Container Layout Structure */
        .assessment-container {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 3rem 1rem;
        }

        .assessment-card {
            background-color: var(--card-bg);
            width: 100%;
            max-width: 860px;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
            padding: 2.5rem;
        }

        .assessment-header h1 {
            font-size: 1.75rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .assessment-header p {
            color: var(--text-muted);
            font-size: 0.95rem;
            margin-bottom: 2rem;
        }

        .category-title {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            border-bottom: 2px solid var(--border-light);
            padding-bottom: 0.5rem;
        }

        /* Individual Question Block Panels styling template mapping */
        .question-card {
            border: 1px solid var(--border-light);
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1.25rem;
        }

        .question-text {
            font-size: 1rem;
            font-weight: 500;
            margin-bottom: 1.25rem;
        }

        .options-row {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 3rem;
            position: relative;
        }

        .options-scale-container {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .scale-label {
            font-size: 0.85rem;
            color: var(--text-muted);
            min-width: 70px;
        }

        .scale-label.right {
            text-align: right;
        }

        /* Circular Custom Radio Input Buttons styling element design matching wireframes */
        .radio-wrapper {
            position: relative;
            width: 40px;
            height: 40px;
        }

        .radio-wrapper input[type="radio"] {
            opacity: 0;
            position: absolute;
            width: 100%;
            height: 100%;
            cursor: pointer;
            z-index: 2;
        }

        .radio-design {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: 1px solid #cbd5e1;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 0.95rem;
            font-weight: 500;
            color: var(--text-dark);
            background-color: #ffffff;
            transition: all 0.2s ease;
            z-index: 1;
        }

        .radio-wrapper input[type="radio"]:checked + .radio-design {
            background-color: var(--primary-teal);
            border-color: var(--primary-teal);
            color: #ffffff;
            box-shadow: 0 0 0 3px rgba(0, 168, 204, 0.25);
        }

        .radio-wrapper:hover .radio-design {
            border-color: var(--primary-teal);
        }

        /* Dynamic Step Interlock Controls */
        .step-panel {
            display: none;
        }

        .step-panel.active {
            display: block;
        }

        .action-footer {
            margin-top: 2.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .btn {
            padding: 0.75rem 2rem;
            font-size: 0.95rem;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s;
            border: none;
        }

        .btn-secondary {
            background-color: #ffffff;
            color: var(--text-dark);
            border: 1px solid var(--border-light);
        }

        .btn-secondary:hover {
            background-color: #f1f5f9;
        }

        .btn-primary {
            background-color: var(--primary-teal);
            color: #ffffff;
            margin-left: auto; /* Pushes the next button cleanly right */
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
        }
    </style>
</head>
<body>

<header class="navbar">
    <div class="nav-container logo-area">
        <div class="logo-icon"></div>
        <span class="logo-text">GradTrackr</span>
    </div>

    <a href="student_profile.php" class="back-home">
        ← Back to Profile
    </a>
</header>


<main class="assessment-container">

<div class="assessment-card">


<header class="assessment-header">

<h1>
Career Interest Assessment (RIASEC)
</h1>

<p>
Rate how much you enjoy each activity.
<br>
1 = Strongly Dislike &nbsp;&nbsp; 5 = Strongly Like
</p>

</header>



<form id="assessmentForm">



<?php

$riasec_questions = [

"step1"=>[
"Realistic Activities (R)",
[
"r1"=>"I enjoy working with tools, machines or technical equipment.",
"r2"=>"I like repairing, building or assembling things.",
"r3"=>"I prefer practical hands-on activities.",
"r4"=>"I enjoy solving problems using physical or technical solutions.",
"r5"=>"I like working with hardware and computer equipment."
]
],


"step2"=>[
"Investigative Activities (I)",
[
"i1"=>"I enjoy analysing problems and finding logical solutions.",
"i2"=>"I like researching new ideas or technologies.",
"i3"=>"I enjoy working with data and information.",
"i4"=>"I like experimenting to understand how things work.",
"i5"=>"I enjoy learning about science and technology."
]
],



"step3"=>[
"Artistic Activities (A)",
[
"a1"=>"I enjoy designing creative products or solutions.",
"a2"=>"I like expressing ideas through writing, images or media.",
"a3"=>"I enjoy activities that require imagination.",
"a4"=>"I like designing websites, graphics or digital content.",
"a5"=>"I prefer environments where I can create new ideas."
]
],



"step4"=>[
"Social Activities (S)",
[
"s1"=>"I enjoy helping others solve problems.",
"s2"=>"I like teaching and sharing knowledge.",
"s3"=>"I enjoy working in teams.",
"s4"=>"I like communicating with different people.",
"s5"=>"I feel satisfied when my work benefits others."
]
],



"step5"=>[
"Enterprising Activities (E)",
[
"e1"=>"I enjoy leading projects or groups.",
"e2"=>"I like making decisions and taking responsibility.",
"e3"=>"I enjoy presenting ideas and convincing others.",
"e4"=>"I am interested in entrepreneurship and business.",
"e5"=>"I enjoy achieving challenging goals."
]
],



"step6"=>[
"Conventional Activities (C)",
[
"c1"=>"I enjoy organizing information and records.",
"c2"=>"I like following procedures and guidelines.",
"c3"=>"I enjoy working with databases and documents.",
"c4"=>"I pay attention to details and accuracy.",
"c5"=>"I like planning and managing schedules."
]
]

];



foreach($riasec_questions as $step=>$data):

?>


<div class="step-panel 
<?php echo ($step=="step1")?'active':''; ?>" 
id="<?php echo $step; ?>">



<h2 class="category-title">

<?php echo $data[0]; ?>

</h2>



<?php foreach($data[1] as $name=>$question): ?>


<div class="question-card">


<p class="question-text">

<?php echo $question; ?>

</p>



<div class="options-row">


<span class="scale-label">
Strongly Dislike
</span>



<div class="options-scale-container">


<?php for($i=1;$i<=5;$i++): ?>


<label class="radio-wrapper">


<input 
type="radio"
name="<?php echo $name; ?>"
value="<?php echo $i; ?>"
required>


<span class="radio-design">

<?php echo $i; ?>

</span>


</label>


<?php endfor; ?>


</div>



<span class="scale-label right">

Strongly Like

</span>


</div>


</div>



<?php endforeach; ?>


</div>



<?php endforeach; ?>



<div class="action-footer">


<button 
type="button" 
class="btn btn-secondary" 
id="prevBtn"
style="display:none;">

Previous

</button>



<button 
type="button" 
class="btn btn-primary" 
id="nextBtn">

Next

</button>


</div>



</form>


</div>

</main>

    <script>
        let currentStep = 1;
        const totalSteps = 6;

        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        const form = document.getElementById('assessmentForm');

        // Multi-Step Layout Panel View Swapping Logic
        function showStep(stepNumber) {
            document.querySelectorAll('.step-panel').forEach(panel => {
                panel.classList.remove('active');
            });
            document.getElementById(`step${stepNumber}`).classList.add('active');

            // Handle Previous navigation element visibility properties
            if (stepNumber === 1) {
                prevBtn.style.display = 'none';
            } else {
                prevBtn.style.display = 'block';
            }

            // Morph action text label content contextual rules
            if (stepNumber === totalSteps) {
                nextBtn.textContent = 'View Results';
            } else {
                nextBtn.textContent = 'Next';
            }
            window.scrollTo(0, 0);
        }

        // Field Validation to ensure user does not skip choices
        function validateStepFields(stepNumber) {
            const currentPanel = document.getElementById(`step${stepNumber}`);
            const radios = currentPanel.querySelectorAll('input[type="radio"]');
            const groups = new Set();
            
            radios.forEach(radio => groups.add(radio.name));
            
            for (let groupName of groups) {
                const checked = currentPanel.querySelector(`input[name="${groupName}"]:checked`);
                if (!checked) {
                    alert("Please select a score for each question item before continuing.");
                    return false;
                }
            }
            return true;
        }

        nextBtn.addEventListener('click', async () => {
            if (!validateStepFields(currentStep)) return;

            if (currentStep < totalSteps) {
                currentStep++;
                showStep(currentStep);
            } else {
                // Submit Form via Async Fetch API to the backend interface logic
                const formData = new FormData(form);
                
                try {
                    const response = await fetch('personality_assessment.php', {
                        method: 'POST',
                        body: formData
                    });

                    const data = await response.json();

                    if (data.status === 'success') {
                        // Forward student cleanly to their newly calculated dashboard view
                        window.location.href = `raisec_result.php`;
                    } else {
                        alert('System Error: ' + data.message);
                    }
                } catch (err) {
                    console.error('Network exception:', err);
                    alert('Could not synchronize assessment data rows securely with your database server configuration.');
                }
            }
        });

        prevBtn.addEventListener('click', () => {
            if (currentStep > 1) {
                currentStep--;
                showStep(currentStep);
            }
        });
    </script>
</body>
</html>