<?php
session_start();

$email = $_SESSION['student_email'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($email)) {
    $host = "localhost";
    $user = "root";
    $pass = "";
    $db   = "gradtrackr_db";

    $conn = new mysqli($host, $user, $pass, $db);
    if ($conn->connect_error) {
        die("Connection error: " . $conn->connect_error);
    }

    // Capture values from the user selection form
    $real = floatval($_POST['q_realistic']);
    $inv  = floatval($_POST['q_investigative']);
    $art  = floatval($_POST['q_artistic']);
    $soc  = floatval($_POST['q_social']);
    
    // Assign balanced defaults for baseline comparison criteria
    $ent  = 3.8; 
    $con  = 2.9;

    // UPDATE query updating your existing student's data block row
    $sql = "UPDATE student_profiles SET 
                score_realistic = ?, 
                score_investigative = ?, 
                score_artistic = ?, 
                score_social = ?, 
                score_enterprising = ?, 
                score_conventional = ? 
            WHERE email = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("dddddds", $real, $inv, $art, $soc, $ent, $con, $email);

    if ($stmt->execute()) {
        // Fetch the user's auto-increment profile ID to pass forward safely
        $id_query = $conn->prepare("SELECT id FROM student_profiles WHERE email = ?");
        $id_query->bind_param("s", $email);
        $id_query->execute();
        $res = $id_query->get_result()->fetch_assoc();
        
        header("Location: career_profile.php?id=" . $res['id']);
        exit();
    } else {
        echo "Error saving assessment scores: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: student_profile.php");
    exit();
}
?>