<?php
require 'php/session.php';
require 'php/config.php';

$failed = false;
if (isset($_POST['submit'])) {
    $row = $con->execute_query('SELECT Id, Password FROM users WHERE Email = ?', [$_POST['email'] ?? ''])->fetch_assoc();
    if ($row && password_verify($_POST['password'] ?? '', $row['Password'])) {
        session_regenerate_id(true);
        $_SESSION['id'] = $row['Id'];
        header('Location: book.php');
        exit;
    }
    $failed = true;
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <link rel="stylesheet" href="style/login.css?v=<?php echo time(); ?>">
        <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Josefin+Sans:wght@100;300&family=Playfair+Display&family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
        <script src="https://kit.fontawesome.com/ff1b5eea17.js" crossorigin="anonymous"></script>
        <title>Login</title>
    </head>

    <body>
        <div class="container">
            <div class="main-box">
                <?php if ($failed) { ?>
                <div class='message'>
                    <p>Wrong email or password</p>
                </div> <br>
                <a href='login.php'><button class='btn'>Go Back</button></a>
                <?php } else { ?>
                <h1>Log In</h1>
                </br>
                <form action="" method="post">
                    <div class="input-box">
                        <span class="icon"><i class='bx bxs-envelope'></i></box-icon></span>
                        <input type="text" name="email" id="email" autocomplete="off" required>
                        <label for="email">Email</label>
                    </div>
                    </br>
                    <div class="input-box">
                        <span class="icon"><i class='bx bxs-lock-alt' ></i></box-icon></span>
                        <input type="password" name="password" id="password" autocomplete="off" required>
                        <label for="password">Password</label>
                    </div>
                    </br>
                    <div class="check">
                        <label for="rm"><input type="checkbox" id="rm">Remember Me</label>
                        <a href="#">Forget Password</a>
                    </div>

                <div class="field">
                
                <input type="submit" class="btn" name="submit" value="Login" required>
                </div>

                    <div class="register">
                        Don't have account? <a href="register.php">Sign Up Now</a>
                    </div>
                </form>
            </div>
            <?php } ?>
        </div>
    </body>
</html>