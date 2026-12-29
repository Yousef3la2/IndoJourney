<?php
require 'php/session.php';
require 'php/config.php';

$user = $con->execute_query('SELECT Username, Email, Age FROM users WHERE Id = ?', [$_SESSION['id'] ?? 0])->fetch_assoc();
if (!$user) {
    header('Location: login.php');
    exit;
}

$message = null;
if (isset($_POST['submit'])) {
    $profile = read_profile();
    if (!$profile) {
        $message = 'Enter a username, a valid email and a valid age.';
    } else {
        try {
            $con->execute_query('UPDATE users SET Username = ?, Email = ?, Age = ? WHERE Id = ?', [...$profile, $_SESSION['id']]);
            $message = 'Profile Updated!';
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
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/bookStyle.css?v=<?php echo time(); ?>">
    <script src="https://kit.fontawesome.com/ff1b5eea17.js" crossorigin="anonymous"></script>
    <title>Change Profile</title>
</head>
<body>
    <div class="nav">
        <div class="logo">
            <a href="#" class="logo"> <span style="color:#ffa433;">Indo</span>Journy</a>
        </div>

        <div class="right-links">
            <a href="php/logout.php"> <button class="btn">Log Out</button> </a>
        </div>
    </div>
    <div class="container">
        <div class="box form-box">
            <?php if ($message) { ?>
            <div class='message'>
                <p><?= $message ?></p>
            </div> <br>
            <a href='book.php'><button class='btn'>Go Home</button></a>
            <?php } else { ?>
            <header>
                <a href='javascript:self.history.back()'><i class="fa-solid fa-arrow-left" style="color: #ffa433;"></i></a>
                Change Profile
            </header>
            <form action="" method="post">
                <div class="field input">
                    <label for="username">Username</label>
                    <input type="text" name="username" id="username" value="<?= e($user['Username']) ?>" autocomplete="off" required>
                </div>

                <div class="field input">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" value="<?= e($user['Email']) ?>" autocomplete="off" required>
                </div>

                <div class="field input">
                    <label for="age">Age</label>
                    <input type="number" name="age" id="age" value="<?= e($user['Age']) ?>" autocomplete="off" required>
                </div>
                
                <div class="field">
                    
                    <input type="submit" class="btn" name="submit" value="Update" required>
                </div>
                
            </form>
        </div>
        <?php } ?>
      </div>
</body>
</html>