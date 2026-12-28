<?php
require 'php/session.php';
require 'php/config.php';

$user = $con->execute_query('SELECT Username, Email, Age FROM users WHERE Id = ?', [$_SESSION['id'] ?? 0])->fetch_assoc();
if (!$user) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/bookStyle.css?v=<?php echo time(); ?>">
    <title>Home</title>
</head>
<body>
    <div class="nav">
        <div class="logo">
            <a href="#" class="logo"> <span style="color:#ffa433;">Indo</span>Journy</a>
        </div>

        <div class="right-links">

            <a href='edit.php' style='color:white;'>Change Profile</a>

            <a href="php/logout.php"> <button class="btn">Log Out</button> </a>

        </div>
    </div>
    <main>

       <div class="main-box top">
          <div class="top">
            <div class="box">
                <p>Hello <b><?= e($user['Username']) ?></b>, Welcome</p>
            </div>
            <div class="box">
                <p>Your email is <b><?= e($user['Email']) ?></b>.</p>
            </div>
          </div>
          <div class="bottom">
            
          </div>
       </div>

    </main>
</body>
</html>