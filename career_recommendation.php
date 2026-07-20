<?php
session_start();

if (!isset($_SESSION['user_email']) || $_SESSION['user_type'] != "student") {
    header("Location: login.php");
    exit();
}

include "database/conn.php";

$email = $_SESSION['user_email'];


// ======================================================
// 1. GET STUDENT PROFILE
// ======================================================

$stmt = $conn->prepare("
    SELECT 
        student_id,
        name,
        programme_taken,
        skills
    FROM student_profiles
    WHERE email=?
");

$stmt->bind_param("s",$email);
$stmt->execute();

$student = $stmt->get_result()->fetch_assoc();
if(!$student)
{
    die("Student profile not found");
}


$student_id = $student['student_id'];


// ======================================================
// 2. GET LATEST RIASEC RESULT
// ======================================================

$stmt = $conn->prepare("
SELECT 
realistic,
investigative,
artistic,
social,
enterprising,
conventional

FROM riasec_results

WHERE student_email=?

LIMIT 1

");


$stmt->bind_param("i",$student_id);
$stmt->execute();


$riasec = $stmt->get_result()->fetch_assoc();


// Default if no assessment completed

if(!$riasec)
{
    $riasec=[
        "score_r"=>0,
        "score_i"=>0,
        "score_a"=>0,
        "score_s"=>0,
        "score_e"=>0,
        "score_c"=>0
    ];

    $assessment_message=
    "Complete your RIASEC assessment to improve recommendation accuracy.";

}
else
{
    $assessment_message="";
}



// ======================================================
// 3. FIND TOP RIASEC CODE
// ======================================================

$scores = [
    "R" => $riasec['realistic'] ?? 0,
    "I" => $riasec['investigative'] ?? 0,
    "A" => $riasec['artistic'] ?? 0,
    "S" => $riasec['social'] ?? 0,
    "E" => $riasec['enterprising'] ?? 0,
    "C" => $riasec['conventional'] ?? 0
];


arsort($scores);


$top_traits=array_slice(array_keys($scores),0,3);


$student_riasec=implode("",$top_traits);



// ======================================================
// 4. PROCESS STUDENT SKILLS
// ======================================================


$student_skills=[];


if(!empty($student['skills']))
{

$student_skills=array_map(
    'trim',
    explode(",",
    strtolower($student['skills']))
);

}



// ======================================================
// 5. GET CAREER LIST
// ======================================================


$result=$conn->query("
SELECT *
FROM career_profiles
");


$recommendations=[];



while($career=$result->fetch_assoc())
{


    // ------------------------------
    // RIASEC SCORE 60%
    // ------------------------------

    $career_code=
    strtoupper($career['riasec_code']);


    $riasec_match=0;


    for($i=0;$i<strlen($career_code);$i++)
    {

        if(strpos($student_riasec,$career_code[$i])!==false)
        {
            $riasec_match++;
        }

    }


    $riasec_score=
    ($riasec_match/3)*60;



    // ------------------------------
    // SKILL SCORE 40%
    // ------------------------------


    $required_skills=array_map(
        'trim',
        explode(",",
        strtolower($career['required_skill']))
    );


    $skill_match=0;


    foreach($required_skills as $skill)
    {

        if(in_array($skill,$student_skills))
        {
            $skill_match++;
        }

    }



    if(count($required_skills)>0)
    {

        $skill_score=
        ($skill_match/count($required_skills))*40;

    }
    else
    {
        $skill_score=0;
    }



    // FINAL SCORE

    $final_score=
    round($riasec_score+$skill_score);



    $recommendations[]=

    [

        "career_id"=>$career['id'],

        "title"=>$career['career_name'],

        "description"=>$career['description'],

        "industry"=>$career['industry'],

        "riasec"=>$career_code,

        "salary_min"=>$career['salary_min'],

        "salary_max"=>$career['salary_max'],

        "score"=>$final_score,

        "matched_skill"=>$skill_match,

        "total_skill"=>count($required_skills)

    ];


}



// ======================================================
// 6. SORT RESULT
// ======================================================

usort($recommendations,function($a,$b){

return $b['score']-$a['score'];

});


?>


<!DOCTYPE html>
<html>

<head>

<title>
Career Recommendation - GradTrackr
</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">


<style>

body{

background:#f8fafc;

font-family:Arial;

}


.card{

border-radius:15px;

transition:.3s;

}


.card:hover{

transform:translateY(-5px);

box-shadow:0 10px 20px #ddd;

}


.match{

font-size:22px;

font-weight:bold;

color:#02a9cb;

}


</style>


</head>



<body>


<div class="container mt-5">


<h1>
Hello <?=htmlspecialchars($student['name'])?>
</h1>


<p>
Your RIASEC Profile:

<b>
<?=$student_riasec?>
</b>

</p>


<?php if($assessment_message): ?>

<div class="alert alert-warning">

<?=$assessment_message?>

</div>

<?php endif; ?>



<div class="row">


<?php foreach($recommendations as $career): ?>


<div class="col-md-4 mb-4">


<div class="card p-4 h-100">


<h4>

<?=$career['title']?>

</h4>


<span class="badge bg-info">

<?=$career['industry']?>

</span>



<p class="mt-3">

<?=$career['description']?>

</p>



<h5 class="match">

<?=$career['score']?>% Match

</h5>



<p>

RIASEC:

<?=$career['riasec']?>

</p>



<p>

Skills:

<?=$career['matched_skill']?> /

<?=$career['total_skill']?>

matched

</p>



<p>

Salary:

RM<?=number_format($career['salary_min'])?>

-

RM<?=number_format($career['salary_max'])?>

</p>



<a href="career_details.php?id=<?=$career['career_id']?>"
class="btn btn-primary">

View Details

</a>


</div>


</div>


<?php endforeach; ?>


</div>



</div>


</body>

</html>