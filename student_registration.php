<?php

session_start();


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include "database/conn.php";

    $matric = $_POST['matric'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $faculty = $_POST['faculty'];
    $programme = $_POST['programme'];
    $level = $_POST['level'];
    $year = $_POST['year'];

    $career = $_POST['career'];
    $industry = $_POST['industry'];



    $sql = "INSERT INTO students
    (
        matric_no,full_name,email,phone,faculty,programme,qualification_level,graduation_year,career_goal,preferred_industry
    )

    VALUES
    (
        '$matric','$name','$email','$phone','$faculty','$programme','$level','$year','$career',
        '$industry'
    )";


    if(mysqli_query($conn,$sql)){

        $_SESSION['student_id'] = mysqli_insert_id($conn);

        header("Location: personality_assessment.php");
        exit();

    }

}

?>


<!DOCTYPE html>
<html>

<head>

<title>Graduate Tracker Registration</title>

<link rel="stylesheet" href="css/style.css">

</head>


<body>


<!-- NAVIGATION -->

<nav class="navbar">

<div class="nav-container">

<div class="logo-area">

<div class="logo-icon"></div>

<div class="logo-text">
Graduate Tracker
</div>

</div>


<a href="index.php" class="back-home">
Back Home
</a>


</div>

</nav>




<!-- FORM AREA -->

<div class="form-wrapper">


<div class="form-card">


<div class="form-header">

<h1>
Student Profile Registration
</h1>

<p>
Complete your academic and career information before starting the RIASEC personality assessment.
</p>

</div>



<form method="POST">


<!-- PERSONAL INFORMATION -->


<h2 class="section-title">
1. Personal Information
</h2>



<div class="form-row">


<div class="form-group">

<label>
Student ID / Matric Number
</label>

<input type="text"
name="matric"
placeholder="Example: DIT2026001"
required>

</div>



<div class="form-group">

<label>
Full Name
</label>

<input type="text"
name="name"
placeholder="Enter full name"
required>

</div>


</div>



<div class="form-row">


<div class="form-group">

<label>
Email
</label>

<input type="email"
name="email"
placeholder="example@email.com">

</div>



<div class="form-group">

<label>
Phone Number
</label>

<input type="tel"
name="phone"
placeholder="0123456789">

</div>


</div>




<hr class="form-divider">



<!-- ACADEMIC BACKGROUND -->


<h2 class="section-title">
2. Academic Background
</h2>



<div class="form-row">


<div class="form-group">

<label>
Faculty
</label>


<select name="faculty">


<option>
Computing
</option>


<option>
Business
</option>


<option>
Social Science
</option>


<option>
Engineering
</option>


<option>
Hospitality
</option>


<option>
Others
</option>


</select>


</div>



<div class="form-group">


<label>
Qualification Level
</label>


<select name="level">


<option>
Certificate
</option>


<option>
Diploma
</option>


<option>
Bachelor Degree
</option>


<option>
Master
</option>


</select>


</div>


</div>





<div class="form-group full-width">


<label>
Programme Name
</label>


<input type="text"
name="programme"
placeholder="Example: Diploma in Information Technology">


</div>





<div class="form-group full-width">


<label>
Graduation Year
</label>


<select name="year">


<?php

for($i=2020;$i<=2030;$i++)
{

echo "<option>$i</option>";

}

?>


</select>


</div>





<hr class="form-divider">





<!-- CAREER INFORMATION -->


<h2 class="section-title">
3. Career Interest
</h2>



<div class="form-row">


<div class="form-group">


<label>
Career Goal
</label>


<select name="career">


<option>
Employment
</option>


<option>
Entrepreneurship
</option>


<option>
Further Study
</option>


<option>
Professional Certification
</option>


</select>


</div>





<div class="form-group">


<label>
Preferred Industry
</label>


<select name="industry">


<option>
Technology
</option>


<option>
Business
</option>


<option>
Finance
</option>


<option>
Education
</option>


<option>
Government
</option>


<option>
Social Services
</option>


<option>
Creative Industry
</option>


</select>


</div>



</div>





<hr class="form-divider">



<div class="form-actions">


<button 
type="reset"
class="btn btn-secondary">

Clear

</button>



<button 
type="submit"
name="submit"
class="btn btn-primary">

Continue to RIASEC Assessment →

</button>



</div>



</form>


</div>


</div>



</body>

</html>