<?php
// BACKEND CONTROLLER: DATA PERSISTENCE LAYER
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include "database/conn.php";

    // Capture standard form fields
    $company_name = $_POST['company_name'] ?? '';
    $company_registration = $_POST['company_registration'] ?? '';
    $industry = $_POST['industry'] ?? '';
    $company_size = $_POST['company_size'] ?? '';
    $company_address = $_POST['company_address'] ?? '';
    $state_region = $_POST['state_region'] ?? '';
    $company_website = $_POST['company_website'] ?? null;
    $company_description = $_POST['company_description'] ?? null;
    $hr_contact_name = $_POST['hr_contact_name'] ?? '';
    $job_title = $_POST['job_title'] ?? '';
    $email_address = $_POST['email_address'] ?? '';
    $phone_number = $_POST['phone_number'] ?? '';
    $department = $_POST['department'] ?? null;
    $linkedin_profile = $_POST['linkedin_profile'] ?? null;
    $hiring_goals = $_POST['hiring_goals'] ?? null;
    $expected_monthly_hires = $_POST['expected_monthly_hires'] ?? null;
    $preferred_universities = $_POST['preferred_universities'] ?? null;

    // Condense choice array lists into structured string values
    $hiring_focus = isset($_POST['hiring_focus']) ? implode(", ", $_POST['hiring_focus']) : '';
    $key_skills = isset($_POST['key_skills']) ? implode(", ", $_POST['key_skills']) : '';

    // Password for login
    $password = $_POST['password'] ?? '';
    $password_hash = password_hash($password, PASSWORD_DEFAULT );

    $sql = "INSERT INTO employers (
                company_name, company_registration, industry, company_size, company_address, 
                state_region, company_website, company_description, hiring_focus, key_skills, 
                hr_contact_name, job_title, email_address, phone_number, department, 
                linkedin_profile, hiring_goals, expected_monthly_hires, preferred_universities,password
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "ssssssssssssssssssss",
        $company_name, $company_registration, $industry, $company_size, $company_address,
        $state_region, $company_website, $company_description, $hiring_focus, $key_skills,
        $hr_contact_name, $job_title, $email_address, $phone_number, $department,
        $linkedin_profile, $hiring_goals, $expected_monthly_hires, $preferred_universities,$password_hash
    );

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Employer organization registered successfully!"]);
    } else {
        echo json_encode(["status" => "error", "message" => "SQL Storage Execution Failure: " . $stmt->error]);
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
    <title>Employer Registration - GradTrackr</title>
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
        <div class="form-card">
            <header class="form-header">
                <h1>Employer Registration</h1>
                <p>Connect with top talent and find the perfect candidates for your organization</p>
            </header>

            <form id="employerForm">
                <div class="form-row">
                    <div class="form-group">
                        <label for="company_name">Company Name *</label>
                        <input type="text" id="company_name" name="company_name" placeholder="Tech Innovate Sdn Bhd" required>
                    </div>
                    <div class="form-group">
                        <label for="company_registration">Company Registration Number *</label>
                        <input type="text" id="company_registration" name="company_registration" placeholder="201801012345 (1234567-A)" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="industry">Industry *</label>
                        <select id="industry" name="industry" required>
                            <option value="" disabled selected>Select industry</option>
                            <option value="Technology / IT">Technology / IT</option>
                            <option value="Finance & Banking">Finance & Banking</option>
                            <option value="Manufacturing">Manufacturing</option>
                            <option value="Healthcare">Healthcare</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="company_size">Company Size *</label>
                        <select id="company_size" name="company_size" required>
                            <option value="" disabled selected>Select size</option>
                            <option value="1-50 Employees">1-50 Employees</option>
                            <option value="51-200 Employees">51-200 Employees</option>
                            <option value="201-500 Employees">201-500 Employees</option>
                            <option value="500+ Employees">500+ Employees</option>
                        </select>
                    </div>
                </div>

                <div class="form-group full-width">
                    <label for="company_address">Company Address *</label>
                    <textarea id="company_address" name="company_address" rows="3" placeholder="Level 15, Menara ABC, Jalan Ampang, 50450 Kuala Lumpur" required></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="state_region">State/Region *</label>
                        <select id="state_region" name="state_region" required>
                            <option value="" disabled selected>Select state</option>
                            <option value="Kuala Lumpur">Kuala Lumpur</option>
                            <option value="Selangor">Selangor</option>
                            <option value="Johor">Johor</option>
                            <option value="Penang">Penang</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="company_website">Company Website</label>
                        <input type="url" id="company_website" name="company_website" placeholder="https://www.techinnovate.com.my">
                    </div>
                </div>

                <div class="form-group full-width">
                    <label for="company_description">Company Description</label>
                    <textarea id="company_description" name="company_description" rows="3" placeholder="Brief description of your company, mission, and what you do..."></textarea>
                </div>

                <div class="form-group full-width">
                    <label class="section-sublabel">Hiring Focus Areas</label>
                    <div class="checkbox-grid checkbox-3-col">
                        <label class="checkbox-item"><input type="checkbox" name="hiring_focus[]" value="Fresh Graduates"> Fresh Graduates</label>
                        <label class="checkbox-item"><input type="checkbox" name="hiring_focus[]" value="Internships"> Internships</label>
                        <label class="checkbox-item"><input type="checkbox" name="hiring_focus[]" value="Part time"> Part time</label>
                        <label class="checkbox-item"><input type="checkbox" name="hiring_focus[]" value="Full time"> Full time</label>
                        <label class="checkbox-item"><input type="checkbox" name="hiring_focus[]" value="Contract"> Contract</label>
                        <label class="checkbox-item"><input type="checkbox" name="hiring_focus[]" value="Remote Work"> Remote Work</label>
                    </div>
                </div>

                <div class="form-group full-width">
                    <label class="section-sublabel">Key Skills You're Looking For</label>
                    <div class="checkbox-grid checkbox-4-col">
                        <label class="checkbox-item"><input type="checkbox" name="key_skills[]" value="Programming"> Programming</label>
                        <label class="checkbox-item"><input type="checkbox" name="key_skills[]" value="Data Analysis"> Data Analysis</label>
                        <label class="checkbox-item"><input type="checkbox" name="key_skills[]" value="Marketing"> Marketing</label>
                        <label class="checkbox-item"><input type="checkbox" name="key_skills[]" value="Sales"> Sales</label>
                        <label class="checkbox-item"><input type="checkbox" name="key_skills[]" value="Design"> Design</label>
                        <label class="checkbox-item"><input type="checkbox" name="key_skills[]" value="Finance"> Finance</label>
                        <label class="checkbox-item"><input type="checkbox" name="key_skills[]" value="Engineering"> Engineering</label>
                        <label class="checkbox-item"><input type="checkbox" name="key_skills[]" value="Project Management"> Project Management</label>
                    </div>
                </div>

                <hr class="form-divider">

                <h2 class="section-title">HR Contact Information</h2>

                <div class="form-row">
                    <div class="form-group">
                        <label for="hr_contact_name">HR Contact Name *</label>
                        <input type="text" id="hr_contact_name" name="hr_contact_name" placeholder="Sarah Lim" required>
                    </div>
                    <div class="form-group">
                        <label for="job_title">Job Title *</label>
                        <input type="text" id="job_title" name="job_title" placeholder="HR Manager" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="email_address">Email Address *</label>
                        <input type="email" id="email_address" name="email_address" placeholder="sarah.lim@techinnovate.com.my" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="text" id="pasword" name="password" placeholder="password" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="phone_number">Phone Number *</label>
                        <input type="tel" id="phone_number" name="phone_number" placeholder="+60 3-2123 4567" required>
                    </div>

                    <div class="form-group">
                        <label for="department">Department</label>
                        <input type="text" id="department" name="department" placeholder="Human Resources">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="linkedin_profile">LinkedIn Profile</label>
                        <input type="url" id="linkedin_profile" name="linkedin_profile" placeholder="https://linkedin.com/in/sarah-lim">
                    </div>
                </div>

                <hr class="form-divider">

                <div class="form-group full-width">
                    <label for="hiring_goals">Hiring Goals & Expectations</label>
                    <textarea id="hiring_goals" name="hiring_goals" rows="3" placeholder="Tell us about your hiring needs, what qualities you look for in candidates, and how GradTrackr can help you find the right talent..."></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="expected_monthly_hires">Expected Monthly Hires</label>
                        <select id="expected_monthly_hires" name="expected_monthly_hires">
                            <option value="" disabled selected>Select range</option>
                            <option value="1-5">1-5 candidates</option>
                            <option value="6-20">6-20 candidates</option>
                            <option value="20+">20+ candidates</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="preferred_universities">Preferred Universities</label>
                        <input type="text" id="preferred_universities" name="preferred_universities" placeholder="UM, UKM, USM, UTM (optional)">
                    </div>
                </div>

                <div class="form-group full-width terms-group">
                    <label class="checkbox-item alignment-top">
                        <input type="checkbox" id="terms" required>
                        <span>I agree to the <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>. I confirm that I am authorized to register this company on GradTrackr and commit to providing equal opportunity employment.</span>
                    </label>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Submit Registration</button>
                    <button type="button" class="btn btn-secondary">View Demo</button>
                </div>
            </form>
        </div>
    </main>

    <script>
        document.getElementById('employerForm').addEventListener('submit', async (e) => {
            e.preventDefault();

            const formData = new FormData(document.getElementById('employerForm'));

            try {
                const response = await fetch('reg_employer.php', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();

                if (data.status === 'success') {
                    alert(data.message);
                    document.getElementById('employerForm').reset();
                } else {
                    alert('Submission error handling query: ' + data.message);
                }
            } catch (err) {
                console.error('System packet transmission error:', err);
                alert('Could not synchronize with the local PHP workspace ecosystem.');
            }
        });
    </script>
</body>
</html>