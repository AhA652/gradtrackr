<?php
session_start();
include "database/conn.php";
$email = $_POST['email'];
$password = $_POST['password'];

//CHECK STUDENT
$sql=$conn->prepare("SELECT student_id, email,name,password FROM student_profiles WHERE email=?" );
$sql->bind_param("s",$email);
$sql->execute();
$result=$sql->get_result();

if($result->num_rows>0)
{
    $row=$result->fetch_assoc();
    if(password_verify($password,$row['password']))
    {
        $_SESSION['student_id']   = $row['student_id'];
        $_SESSION['user_email']=$row['email'];
        $_SESSION['user_name']=$row['name'];
        $_SESSION['user_type']="student";
        header("Location: student_dashboard2.php");
        exit();
    }
}

//CHECK EMPLOYER

$sql=$conn->prepare("SELECT email_address, company_name, password FROM employers WHERE email_address=?" );
$sql->bind_param( "s", $email );
$sql->execute();
$result=$sql->get_result();
if($result->num_rows>0)
{
    $row=$result->fetch_assoc();
    if(password_verify($password,$row['password']))
    {
        $_SESSION['user_email']=$row['email_address'];
        $_SESSION['user_name']=$row['company_name'];
        $_SESSION['user_type']="employer";
        header( "Location: employer_dashboard.php" );
        exit();
    }
}

//CHECK INSTITUTION
$sql=$conn->prepare("SELECT email_address, institution_name, password FROM institutions WHERE email_address=?");
$sql->bind_param("s",$email);
$sql->execute();
$result=$sql->get_result();

if($result->num_rows>0)
{
    $row=$result->fetch_assoc();
    if(password_verify($password,$row['password']))
    {
        $_SESSION['user_email']=$row['email_address'];
        $_SESSION['user_name']=$row['institution_name'];
        $_SESSION['user_type']="institution";
        header("Location: institution_dashboard.php");
        exit();
    }
}
echo "
<script>
    alert('Invalid email or password');
    window.location='login.php';
</script>
";
?>