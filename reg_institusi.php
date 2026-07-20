<?php
$message = "";
$status = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include "database/conn.php";

    // Capture text fields safely
    $institution_name = $_POST['institution_name'] ?? '';
    $institution_type = $_POST['institution_type'] ?? '';
    $registration_number = $_POST['registration_number'] ?? '';
    $established_year = !empty($_POST['established_year']) ? intval($_POST['established_year']) : null;
    $address = $_POST['address'] ?? '';
    $state = $_POST['state'] ?? '';
    $website = $_POST['website'] ?? null;
    $total_students = $_POST['total_students'] ?? null;
    $annual_graduates = $_POST['annual_graduates'] ?? null;
    $contact_name = $_POST['contact_name'] ?? '';
    $contact_position = $_POST['contact_position'] ?? '';
    $email_address = $_POST['email_address'] ?? '';
    $phone_number = $_POST['phone_number'] ?? '';
    $department = $_POST['department'] ?? null;
    $goals_expectations = $_POST['goals_expectations'] ?? null;

    // Process the Checked Array into a comma-separated string
    $programmes_offered = isset($_POST['programmes']) ? implode(", ", $_POST['programmes']) : '';

    // Password for login
    $password = $_POST['password'] ?? '';
    $password_hash = password_hash($password, PASSWORD_DEFAULT );

    // Prepared Statement for Security
    $sql = "INSERT INTO institutions (
                institution_name, institution_type, registration_number, established_year, 
                address, state, website, total_students, annual_graduates, 
                programmes_offered, contact_name, contact_position, email_address, 
                phone_number, department, goals_expectations, password
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "sssisssssssssssss", 
        $institution_name, $institution_type, $registration_number, $established_year,
        $address, $state, $website, $total_students, $annual_graduates,
        $programmes_offered, $contact_name, $contact_position, $email_address,
        $phone_number, $department, $goals_expectations, $password_hash
    );

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Institution Registered Successfully!"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Execution Error: " . $stmt->error]);
    }

    $stmt->close();
    $conn->close();
    exit; // Stop executing layout when treating an AJAX request
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Institution Registration - GradTrackr</title>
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
                <h1>Institution Registration</h1>
                <p>Join GradTrackr to enhance your graduates' career readiness</p>
            </header>

            <form id="registrationForm">
                <div class="form-row">
                    <div class="form-group">
                        <label for="institution_name">Institution Name *</label>
                        <input type="text" id="institution_name" name="institution_name" placeholder="University of Malaya" required>
                    </div>
                    <div class="form-group">
                        <label for="institution_type">Institution Type *</label>
                        <select id="institution_type" name="institution_type" required>
                            <option value="" disabled selected>Select type</option>
                            <option value="Public University">Public University</option>
                            <option value="Private University">Private University</option>
                            <option value="College">College</option>
                            <option value="Polytechnic">Polytechnic</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="registration_number">Registration Number *</label>
                        <input type="text" id="registration_number" name="registration_number" placeholder="DU001(A)" required>
                    </div>
                    <div class="form-group">
                        <label for="established_year">Established Year</label>
                        <input type="number" id="established_year" name="established_year" placeholder="1962">
                    </div>
                </div>

                <div class="form-group full-width">
                    <label for="address">Address *</label>
                    <textarea id="address" name="address" rows="3" placeholder="50603 Kuala Lumpur, Federal Territory of Kuala Lumpur" required></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="state">State *</label>
                        <select id="state" name="state" required>
                            <option value="" disabled selected>Select state</option>
                            <option value="Kuala Lumpur">Kuala Lumpur</option>
                            <option value="Selangor">Selangor</option>
                            <option value="Johor">Johor</option>
                            <option value="Penang">Penang</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="website">Website</label>
                        <input type="url" id="website" name="website" placeholder="https://www.um.edu.my">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="total_students">Total Students</label>
                        <select id="total_students" name="total_students">
                            <option value="" disabled selected>Select range</option>
                            <option value="< 1,000">&lt; 1,000</option>
                            <option value="1,000 - 5,000">1,000 - 5,000</option>
                            <option value="5,000 - 20,000">5,000 - 20,000</option>
                            <option value="20,000+">20,000+</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="annual_graduates">Annual Graduates</label>
                        <select id="annual_graduates" name="annual_graduates">
                            <option value="" disabled selected>Select range</option>
                            <option value="< 500">&lt; 500</option>
                            <option value="500 - 2,000">500 - 2,000</option>
                            <option value="2,000 - 5,000">2,000 - 5,000</option>
                            <option value="5,000+">5,000+</option>
                        </select>
                    </div>
                </div>

                <div class="form-group full-width">
                    <label class="section-sublabel">Main Programmes Offered</label>
                    <div class="checkbox-grid">
                        <label class="checkbox-item"><input type="checkbox" name="programmes[]" value="Engineering"> Engineering</label>
                        <label class="checkbox-item"><input type="checkbox" name="programmes[]" value="Computer Science"> Computer Science</label>
                        <label class="checkbox-item"><input type="checkbox" name="programmes[]" value="Business"> Business</label>
                        <label class="checkbox-item"><input type="checkbox" name="programmes[]" value="Medicine"> Medicine</label>
                        <label class="checkbox-item"><input type="checkbox" name="programmes[]" value="Arts & Humanities"> Arts & Humanities</label>
                        <label class="checkbox-item"><input type="checkbox" name="programmes[]" value="Science"> Science</label>
                        <label class="checkbox-item"><input type="checkbox" name="programmes[]" value="Education"> Education</label>
                        <label class="checkbox-item"><input type="checkbox" name="programmes[]" value="Law"> Law</label>
                        <label class="checkbox-item"><input type="checkbox" name="programmes[]" value="Others"> Others</label>
                    </div>
                </div>

                <hr class="form-divider">

                <h2 class="section-title">Contact Information</h2>

                <div class="form-row">
                    <div class="form-group">
                        <label for="contact_name">Contact Person Name *</label>
                        <input type="text" id="contact_name" name="contact_name" placeholder="Dr. Ahmad Rahman" required>
                    </div>
                    <div class="form-group">
                        <label for="phone_number">Phone Number *</label>
                        <input type="tel" id="phone_number" name="phone_number" placeholder="+60 3-7967 3000" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="email_address">Email Address *</label>
                        <input type="email" id="email_address" name="email_address" placeholder="ahmad.rahman@um.edu.my" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="text" id="password" name="password" placeholder="password" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="contact_position">Position/Title *</label>
                    <input type="text" id="contact_position" name="contact_position" placeholder="Director of Student Affairs" required>
                </div>
                <div class="form-group full-width">
                    <label for="department">Department</label>
                    <input type="text" id="department" name="department" placeholder="Student Development & Alumni Relations">
                </div>

                <hr class="form-divider">

                <div class="form-group full-width">
                    <label for="goals_expectations">Goals & Expectations</label>
                    <textarea id="goals_expectations" name="goals_expectations" rows="3" placeholder="Tell us about your goals for graduate career readiness and how GradTrackr can help your institution..."></textarea>
                </div>

                <div class="form-group full-width terms-group">
                    <label class="checkbox-item alignment-top">
                        <input type="checkbox" id="terms" required>
                        <span>I agree to the <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>. I confirm that I am authorized to register this institution on GradTrackr.</span>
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
        document.getElementById('registrationForm').addEventListener('submit', async (e) => {
            e.preventDefault();

            // Native form data handler gathers all fields, arrays, and selections
            const formData = new FormData(document.getElementById('registrationForm'));

            try {
                // Post directly to itself (register.php)
                const response = await fetch('reg_institusi.php', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();
                
                if (data.status === 'success') {
                    alert(data.message);
                    document.getElementById('registrationForm').reset();
                } else {
                    alert('Submission Error: ' + data.message);
                }
            } catch (err) {
                console.error('System Network Failure Error:', err);
                alert('Could not submit form data successfully.');
            }
        });
    </script>
</body>
</html>