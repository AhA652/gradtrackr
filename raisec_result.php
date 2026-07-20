<?php

    session_start();
    include "database/conn.php";

    // Check student session
    if (!isset($_SESSION['student_email'])) {
        die("Student session not found.");
    }

    $email = $_SESSION['student_email'];


    // ===============================
    // Get Student Profile
    // ===============================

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

    $profile = $stmt->get_result()->fetch_assoc();


    if(!$profile){
        die("Student profile not found.");
    }


    // Store profile information

    $student_id = $profile['student_id'];
    $programme = $profile['programme_taken'];
    $student_name = $profile['name'];



    // ===============================
    // Get Latest RIASEC Result
    // ===============================

    $sql = "
    SELECT * 
    FROM riasec_results 
    WHERE student_email = ? 
    ORDER BY id DESC 
    LIMIT 1
    ";


    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "s",
        $email
    );


    $stmt->execute();

    $result = $stmt->get_result();


    if($result->num_rows == 0){
        die("No RIASEC assessment found.");
    }


    $data = $result->fetch_assoc();



    // ===============================
    // Determine Highest Interest
    // ===============================

    $scores = [

        "Realistic"=>$data['realistic'],
        "Investigative"=>$data['investigative'],
        "Artistic"=>$data['artistic'],
        "Social"=>$data['social'],
        "Enterprising"=>$data['enterprising'],
        "Conventional"=>$data['conventional']
    ];


    arsort($scores);

    $primary = array_key_first($scores);



    // ===============================
    // RIASEC Description
    // ===============================

    $description=[

        "Realistic" =>
        "You enjoy practical, technical and hands-on activities.",

        "Investigative" =>
        "You enjoy analysing problems, research and solving complex issues.",

        "Artistic" =>
        "You enjoy creativity, design and expressing new ideas.",

        "Social" =>
        "You enjoy helping, teaching and working with people.",

        "Enterprising" =>
        "You enjoy leadership, business and decision making.",

        "Conventional" =>
        "You enjoy organizing information, systems and structured tasks."

    ];

?>

<!DOCTYPE html>
<html>
<head>

<title>
RIASEC Career Result - GradTrackr
</title>

<style>

    body{
    font-family:Arial;
    background:#f5f7fa;
    }


    .container{
        width:900px;
        margin:40px auto;
        background:white;
        padding:30px;
        border-radius:15px;
        font-size: 0.9rem;
    }


    h1{

    color:#00a8cc;

    }
    
    .profile-card,
    .career-card{
        border:1px solid #ddd;
        padding:20px;
        margin-top:20px;
        border-radius:10px;
    }

    .score{
        display:flex;
        justify-content:space-between;
        padding:8px;
        }

    .badge{
        background:#00a8cc;
        color:white;
        padding:8px 15px;
        border-radius:20px;
    }

</style>


</head>
<body>

<div class="container">
    <h1> RIASEC Career Interest Result </h1>
    <p>  Student:  <b> <?php echo $student_name; ?> </b></p>
    <p>  Programme: <b> <?php echo $programme; ?> </b> </p>

    <div class="profile-card">
        <h2> Your Career Interest Profile </h2>
        <h3> Primary Interest:<span class="badge"> <?php echo $primary; ?> </span> </h3>
        <p>  <?php echo $description[$primary]; ?> </p>

    </div>


    <div class="profile-card">
        <h2> RIASEC Score </h2>
        <?php foreach($scores as $type=>$score): ?>

        <div class="score">
            <span> <?php echo $type; ?> </span>
            <b> <?php echo number_format($score,2); ?>/5 </b>
        </div>

        <?php endforeach; ?>
    </div>

    <h2> Recommended Career Path </h2>

    <?php
        // Career Matching
       /* $career_sql = "
            SELECT * FROM career_profiles WHERE programme_taken = ? AND riasec_code LIKE CONCAT('%', ?, '%')
            LIMIT 5
            ";
        $stmt=$conn->prepare($career_sql);
        $stmt->bind_param(
        "ss",  $programme, $primary[0]
        );

        $stmt->execute();
        $careers=$stmt->get_result();
        if($careers->num_rows > 0){
            while($career=$careers->fetch_assoc()){*/

        // Career Matching

        $riasec_map = [
            "Realistic"=>"R",
            "Investigative"=>"I",
            "Artistic"=>"A",
            "Social"=>"S",
            "Enterprising"=>"E",
            "Conventional"=>"C"
        ];

        $primary_code = $riasec_map[$primary];

        $career_sql = "
            SELECT * 
            FROM career_profiles 
            WHERE programme_taken = ? 
            AND riasec_code LIKE CONCAT('%', ?, '%')
            LIMIT 5
        ";

        $stmt = $conn->prepare($career_sql);

        $stmt->bind_param(
            "ss",
            $programme,
            $primary_code
        );

        $stmt->execute();

        $careers=$stmt->get_result();

        if($careers->num_rows > 0){
            while($career=$careers->fetch_assoc()){
    ?>

    <div class="career-card">
        <h3> <?php echo $career['career_name']; ?> </h3>
        <p>  <?php echo $career['description']; ?> </p>
        <p>  <b>Career Goal:</b> <?php echo $career['career_goal']; ?> </p>
        <p>  <b>Required Skills:</b>  <?php echo $career['required_skill']; ?> </p>
    </div>
   
   <?php
            }
        }
    else{
        echo "
            <div class='career-card'>
                No matching career found.
                Please update your programme or career database.
            </div>
    ";

    }
    ?>

    <br>
    <a href="student_dashboard.php?id=<?php echo $student_id; ?>">
        ← Back to Dashboard
    </a>
</div>
</body>
</html>