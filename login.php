<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>Sateasfaction | Home</title>
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:400" rel="stylesheet" />
    <link href="css/all.min.css" rel="stylesheet" />    
    <link href="css/templatemo-style.css" rel="stylesheet" />
    <style>
        body {
            font-family: 'Open Sans', sans-serif;
            background-image: url("img/about-06.jpg");
            color: #fff;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-size:cover;
            -webkit-backdrop-filter: blur(5px);
            backdrop-filter: blur(5px);
        }

        .container {
    width: 350px;
    background-color: rgba(51, 51, 51, 0.5); /* Transparent or semi-transparent background */
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    text-align: center;
    margin: auto; /* Center horizontally */
    backdrop-filter: blur(10px);
}


        form {
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-control {
            width: calc(100% - 20px);
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            margin-bottom: 10px;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            background-color: #006400;
            color: #fff;
            display: block;
            width: 100%;
            text-align: center;
        }

        .btn:hover {
            background-color: #004d00;
        }

        .alert {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
        }

        .alert-danger {
            background-color: #f8d7da;
            border-color: #f5c6cb;
            color: #721c24;
        }

        a {
            color: #b56c3d;
        }

        .logo {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">
        <img src="img/sateasfaction-logo.png" alt="Logo" class="tm-site-logo" />
        </div>
        <?php
        if (isset($_POST["login"])) {
            $email = $_POST["email"];
            $password = $_POST["password"];
            require_once "database.php";
            $sql = "SELECT * FROM users WHERE email = '$email'";
            $result = mysqli_query($conn, $sql);
            $user = mysqli_fetch_array($result, MYSQLI_ASSOC);
            if ($user) {
                if (password_verify($password, $user["password"])) {
                    session_start();
                    $_SESSION["user"] = "yes";
                    $_SESSION["uid"]= $user["UserID"];
                    header("Location: index.php");
                    die();
                } else {
                    echo "<div class='alert alert-danger'>Password does not match</div>";
                }
            } else {
                echo "<div class='alert alert-danger'>Email does not match</div>";
            }
        }
        ?>
        <form action="login.php" method="post">
            <div class="form-group">
                <input type="email" placeholder="Enter Email" name="email" class="form-control">
            </div>
            <div class="form-group">
                <input type="password" placeholder="Enter Password" name="password" class="form-control">
            </div>
            <div class="form-group">
                <label for="remember"><input type="checkbox" id="remember" name="remember"> Remember Me</label>
            </div>
            <div class="form-btn">
                <input type="submit" value="Login" name="login" class="btn">
            </div>
            <div class="forgot-password">
                <a href="forgot_password.html" style="color:white; font-style:italic;" >Forgot Password?</a>
            </div>
        </form>
        <div><p style="color:white;">Not registered yet <a href="registration.php" style="color:white; font-style:italic;">Register Here</a></p></div>
    </div>
</body>
</html>
