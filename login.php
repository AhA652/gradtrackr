<!DOCTYPE html>
<html>
<head>
    <title>GradTrackr Login</title>
    <link rel="stylesheet" href="css/stylelogin.css">
</head>

<body>
    <div class="container">
        <div class="card">
        <h1>GradTrackr</h1>
        <p> Career Guidance & Graduate Tracking System </p>
        <form action="process_login.php" method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button> Login </button>
            <p>Don't have account?

            <a href="profile.html"> Create Account </a>
        </p>
        </form>
        </div>
    </div>
</body>
</html>