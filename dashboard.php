<?php
session_start();

if(!isset($_SESSION['student_email']))
{
    header("Location: login.php");
    exit();
}

?>

<h1> Welcome <?php echo $_SESSION['user_name']; ?> </h1>
<p> You are logged into GradTrackr </p>

<a href="logout.php"> Logout </a>