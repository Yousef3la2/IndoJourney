<?php
require 'php/config.php';

$message = null;
$registered = false;
if (isset($_POST['submit'])) {
    $profile = read_profile();
    $password = $_POST['password'] ?? '';
    if (!$profile || strlen($password) < 8) {
        $message = 'Enter a valid email and age, and a password of at least 8 characters.';
    } else {
        try {
            $con->execute_query(
                'INSERT INTO users (Username, Email, Age, Password) VALUES (?, ?, ?, ?)',
                [...$profile, password_hash($password, PASSWORD_DEFAULT)]
            );
            $registered = true;
            $message = 'Registration successful!';
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() !== DUPLICATE_EMAIL) throw $e;
            $message = 'This email is used, try another one please!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <link rel="stylesheet" href="style/signup.css?v=<?php echo time(); ?>">
        <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
        <link href="https://fonts.googleapis.com/css2?family=Josefin+Sans:wght@100;300&family=Playfair+Display&family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
        <script src="https://kit.fontawesome.com/ff1b5eea17.js" crossorigin="anonymous"></script>
        <title>Register</title>
    </head>

    <body>
        <div class="container">
            <div class="main-box">
            <?php if ($message) { ?>
                <div class='message'>
                    <p><?= $message ?></p>
                </div> <br>
                <?php if ($registered) { ?>
                <a href='login.php'><button class='btn'>Login Now</button></a>
                <?php } else { ?>
                <a href='register.php'><button class='btn'>Go Back</button></a>
                <?php } ?>
            <?php } else { ?>
                <h2>Sign Up</h2>
                </br>
                <form action="" method="post">
                    <div class="input-box">
                        <span class="icon"><i class="fa-solid fa-user"></i></box-icon></span>
                        <input type="text" name="username" id="username" autocomplete="off" required>
                        <label for="username">Username</label>
                    </div>
                    </br>
                    <div class="input-box">
                        <span class="icon"><i class='bx bxs-envelope'></i></box-icon></span>
                        <input type="email" name="email" id="email" autocomplete="off" required>
                        <label for="email">Email</label>
                    </div>
                    </br>
                    <div class="input-box">
                    <span class="icon"><i class="fa-solid fa-input-numeric"></i></box-icon></span>
                    <input type="number" name="age" id="age" autocomplete="off" required>
                    <label for="age">Age</label>
                    </div>
                    </br>
                    <div class="input-box">
                        <span class="icon"><i class='bx bxs-lock-alt' ></i></box-icon></span>
                        <input type="password" name="password" id="password" minlength="8" autocomplete="new-password" required>
                        <label for="password">Password</label>
                    </div>
                    </br>
                    

                <div class="field">
                <input type="submit" class="btn" name="submit" value="Register" required>
                </div>
                <div class="links">
                    Already a member? <a href="login.php">Sign In</a>
                </div>
                
                </form>
            </div>
            <?php } ?>
        </div>
    </body>
</html>