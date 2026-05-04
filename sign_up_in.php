<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="Styles/sign_up_in.css">
    <title>Signup page</title>
    <style>
    .message {
    display: none;
    padding: 10px;
    margin: 20px auto;
    border-radius: 20px;
    text-align: center;
    width: 60%;
}
.message.error {
    display: block;
    color: white;
    background-color: red;
}
.message.success {
    display: block;
    color: white;
    background-color: green;
}
    </style>
</head>

<body>
    <?php
    
    $message = "";
    $message_class = "";

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        session_start();
        
        require 'resources/PHP_Data/db.php';

        if (isset($_POST['signup'])) {
            
            $username = htmlspecialchars(trim($_POST['username']));
            $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
            $password = $_POST['password'];

            if (!$email) {
                $message = "Invalid email format!";
                $message_class = "error";
            } else {
                $password_hash = password_hash($password, PASSWORD_BCRYPT);
                try {
                    $stmt = $conn->prepare("INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)");
                    $stmt->bind_param("sss", $username, $email, $password_hash);
                    $stmt->execute();

                    $message = "Registered successfully! Now login please.";
                    $message_class = "success";
                } catch (mysqli_sql_exception $e) {
                    if ($e->getCode() === 1062) {
                        $message = "This email is already registered.";
                        $message_class = "error";
                    } else {
                        $message = "An error occurred: " . $e->getMessage();
                        $message_class = "error";
                    }
                }
            }
        }

        if (isset($_POST['signin'])) {
            
            $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
            $password = $_POST['password'];

            if (!$email) {
                $message = "Invalid email format!";
                $message_class = "error";
            } else {
                $stmt = $conn->prepare("SELECT username, password_hash FROM users WHERE email = ?");
                $stmt->bind_param("s",$email);
                $stmt->execute();
                $stmt->store_result();

                if ($stmt->num_rows > 0) {
                    $stmt->bind_result($username,$password_hash);
                    $stmt->fetch();
                    if (password_verify($password, $password_hash)) {
                        $_SESSION['username'] = $username;
                        $_SESSION['email'] = $email;
                        header("Location: main.php");
                        exit;
                    } else {
                        $message = "Incorrect password.";
                        $message_class = "error";
                    }
                } else {
                    $message = "No account found with this email.";
                    $message_class = "error";
                }
            }
        }
    }
    ?>

<div class="message <?php echo htmlspecialchars($message_class); ?>" id="message-box">
    <?php echo htmlspecialchars($message); ?>
</div>


    <div class="container" id="container">
        <div class="form-container sign-up">
            <form action="" method="POST">
                <h1>Create Account</h1>
                <div class="social-icons">
                    <a href="#" class="icon"><i class="fa-brands fa-google-plus-g"></i></a>
                    <a href="#" class="icon"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" class="icon"><i class="fa-brands fa-github"></i></a>
                    <a href="#" class="icon"><i class="fa-brands fa-linkedin-in"></i></a>
                </div>
                <span>or use your email for registration</span>
                <input type="text" name="username" placeholder="Name" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" name="signup">Sign Up</button>
            </form>
        </div>

        <div class="form-container sign-in">
            <form action="" method="POST">
                <h1>Sign In</h1>
                <div class="social-icons">
                    <a href="#" class="icon"><i class="fa-brands fa-google-plus-g"></i></a>
                    <a href="#" class="icon"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" class="icon"><i class="fa-brands fa-github"></i></a>
                    <a href="#" class="icon"><i class="fa-brands fa-linkedin-in"></i></a>
                </div>
                <span>or use your email password</span>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <a href="#">Forget Your Password?</a>
                <button type="submit" name="signin">Sign In</button>
            </form>
        </div>

        <div class="toggle-container">
            <div class="toggle">
                <div class="toggle-panel toggle-left">
                    <h1>Welcome Back!</h1>
                    <p>Enter your personal details to use all of site features</p>
                    <button class="hidden" id="login">Sign In</button>
                </div>
                <div class="toggle-panel toggle-right">
                    <h1>Hello to Ca$hFlow</h1>
                    <p>Register with your personal details to use all of site features</p>
                    <button class="hidden" id="register">Sign Up</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const container = document.getElementById('container');
        const registerBtn = document.getElementById('register');
        const loginBtn = document.getElementById('login');

        registerBtn.addEventListener('click', () => {
        container.classList.add("active");
        });

        loginBtn.addEventListener('click', () => {
        container.classList.remove("active");
        });
        const messageBox = document.getElementById('message-box');
        if (messageBox && messageBox.textContent.trim() !== "") {
            setTimeout(() => {
                messageBox.style.display = 'none';
            }, 3000);
        }
    </script>
</body>

</html>
