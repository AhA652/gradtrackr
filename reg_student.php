<?php

session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    include "database/conn.php";

    // PERSONAL INFORMATION
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $age = !empty($_POST['age'])
        ? intval($_POST['age'])
        : null;

    // ACADEMIC INFORMATION
    $institution = $_POST['institution'] ?? '';
    $programme_taken = $_POST['programme_taken'] ?? '';
    $qualification_level =
        $_POST['qualification_level'] ?? '';
    $graduation_year =
        !empty($_POST['graduation_year'])
        ? intval($_POST['graduation_year'])
        : null;

    // CAREER INFORMATION
    $location = $_POST['location'] ?? '';
    $career_goal =
        $_POST['career_goal'] ?? '';
    $career_interest =
        $_POST['career_interest'] ?? '';
    $preferred_industry =
        $_POST['preferred_industry'] ?? '';
    $skills =
        $_POST['skills'] ?? '';
    // Password for login
    $password = $_POST['password'] ?? '';
    $password_hash = password_hash($password, PASSWORD_DEFAULT );

    // store session
    $_SESSION['student_email']=$email;
    $sql="
    INSERT INTO student_profiles
    (
        name,email,phone,age,
        institution,programme_taken,qualification_level,graduation_year,
        location,
        career_goal,career_interest, preferred_industry, skills,password
    )
    VALUES
    (?,?,?,?,?,?,?,?,?,?,?,?,?,?) ";

    $stmt=$conn->prepare($sql);
    $stmt->bind_param(
        "sssisssissssss",
        $name,
        $email,
        $phone,
        $age,

        $institution,
        $programme_taken,
        $qualification_level,
        $graduation_year,

        $location,

        $career_goal,
        $career_interest,
        $preferred_industry,
        $skills,
        $password_hash

    );

    if($stmt->execute()){
        $_SESSION['student_id'] =
        $stmt->insert_id;
        echo json_encode([
            "status"=>"success",
            "message"=>"Profile saved"
        ]);
    }
    else{
        echo json_encode([
            "status"=>"error",
            "message"=>$stmt->error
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
    <title>Create Your Profile - GradTrackr</title>
    <link rel="stylesheet" href="css/index.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">


</head>
<body>

    <header class="navbar">
        <div class="nav-container">
            <div class="logo-area">
                <div class="logo-icon small-logo"></div>
                <span class="logo-text">GradTrackr</span>
            </div>
            <a href="indexReg.html" class="back-home">← Back to Home</a>
        </div>
    </header>

    <main class="form-wrapper">
        <div class="form-card profile-card-max">
            <header class="form-header text-center">
                <h1 class="auth-title">Create Your Profile</h1>
                <p class="auth-subtitle">Let's get to know you better</p>
            </header>

            <form id="profileForm">
                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" placeholder="Enter your full name" required>
                    </div>
                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="tel" name="phone" placeholder="0123456789">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" placeholder="your.email@example.com" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="text" id="pasword" name="password" placeholder="password" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="age">Age</label>
                        <input type="number" id="age" name="age" placeholder="25">
                    </div>
                    <div class="form-group">
                        <label for="institution">Institution</label>
                        <input type="text" id="institution" name="institution" placeholder="University name">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="programme_taken">Programme Taken</label>
                        <input type="text" id="programme_taken" name="programme_taken" placeholder="Diploma in Information Technology">
                    </div>

                    <div class="form-group">
                    <label>Qualification Level</label>
                        <select name="qualification_level" Required>
                            <option value="" disabled selected hidden>-- Select Qualification Level--</option>
                            <option>Certificate</option>
                            <option>Diploma</option>
                            <option>Degree</option>
                            <option>Master</option>
                    </select>
                    </div>
                </div>

                <div class="form-row">
                   
                    <div class="form-group">
                        <label for="graduation_year">Graduation Year</label>
                        <input type="number" id="graduation_year" name="graduation_year" placeholder="2024">
                    </div>

                    <div class="form-group">
                        <label for="location">Preferred Working Location</label>
                        <input type="text" id="location" name="location" placeholder="Kuala Lumpur, Malaysia">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Career Goal</label>
                        <select name="career_goal" Required>
                            <option value="" selected disabled hidden>-- Select Career Goal--</option>
                            <option value="Employment">Employment</option>
                            <option value="Entrepreneurship">Entrepreneurship</option>
                            <option value="Further Study">Further Study</option>
                            <option value="Professional Certification">Professional Certification</option>
                        </select>   
                    </div>
                    <div class="form-group">
                        <label>Preferred Industry</label>
                        <select name="preferred_industry" Required>
                            <option value="" selected disabled hidden>-- Select Preferred Industry --</option>
                            <option>Technology</option>
                            <option>Business</option>
                            <option>Finance</option>
                            <option>Education</option>
                            <option>Government</option>
                            <option>Social Services</option>
                            <option>Creative Industry</option>
                        </select>
                    </div>
                </div>
                <div class="form-row">    
                    <div class="form-group">
                        <label>Career Interest</label>
                        <select name="career_interest" Required>
                            <option value="" selected disabled hidden>-- Select Career Interest --</option>
                            <option value="Information Technology">Information Technology</option>
                            <option value="Software Development">Software Development</option>
                            <option value="Cybersecurity">Cybersecurity</option>
                            <option value="Data Science & Analytics">Data Science & Analytics</option>
                            <option value="Artificial Intelligence">Artificial Intelligence</option>
                            <option value="Business & Management">Business & Management</option>
                            <option value="Accounting & Finance">Accounting & Finance</option>
                            <option value="Marketing & Sales">Marketing & Sales</option>
                            <option value="Human Resources">Human Resources</option>
                            <option value="Engineering">Engineering</option>
                            <option value="Healthcare">Healthcare</option>
                            <option value="Education & Training">Education & Training</option>
                            <option value="Government & Public Service">Government & Public Service</option>
                            <option value="Entrepreneurship">Entrepreneurship</option>
                            <option value="Research & Development">Research & Development</option>
                            <option value="Creative Arts & Design">Creative Arts & Design</option>
                            <option value="Media & Communications">Media & Communications</option>
                            <option value="Hospitality & Tourism">Hospitality & Tourism</option>
                            <option value="Logistics & Supply Chain">Logistics & Supply Chain</option>
                            <option value="Manufacturing">Manufacturing</option>
                            <option value="Environmental & Sustainability">Environmental & Sustainability</option>
                            <option value="Legal & Compliance">Legal & Compliance</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div>
                        <label>Skills</label>
                        <input type="text" id="skills" name="skills" placeholder="List of skills">
                    </div>
                </div>
                <div class="form-actions-single">
                    <button type="submit" class="btn btn-primary btn-block">Continue to Personality Test</button>
                </div>
            </form>
        </div>
    </main>

    <script>

        document.getElementById('profileForm').addEventListener('submit', async (e) => {
            e.preventDefault();

            const formData = new FormData(document.getElementById('profileForm'));

            try {
                // Post asynchronously back into the same file context endpoint
                const response = await fetch('reg_student.php', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();

                if (data.status === 'success') {
                    // Redirects the client straight to your assessment page
                    window.location.href = 'personality_assessment.php';
                } else {
                    alert('Configuration failure processing logic: ' + data.message);
                }
            } catch (err) {
                console.error('System error sending transmission packet:', err);
                alert('Could not sync with the local PHP database environment.');
            }
        });
    </script>
</body>
</html>