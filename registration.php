<?php
session_start();
if (isset($_SESSION["user"])) {
   header("Location: index.php");
}
?>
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
            color: #000; 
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
    </style>
</head>
<body>
    <div class="container">
    <img src="img/sateasfaction-logo.png" alt="Logo" class="tm-site-logo" />
    <br>
        <?php
        if (isset($_POST["submit"])) {
            $lname = $_POST["lname"];
            $fname = $_POST["fname"];
            $contact = $_POST["contact"];
            $street = $_POST["street"];
            $barangay = $_POST["barangay"];
            $municipality = $_POST['municipality'];
           $email = $_POST["email"];
           $password = $_POST["password"];
           $passwordRepeat = $_POST["repeat_password"];
           
           $passwordHash = password_hash($password, PASSWORD_DEFAULT);

           $errors = array();
           
           if (empty($fname) OR empty($lname) OR empty($street) OR empty($barangay) OR empty($email) OR empty($password) OR empty($passwordRepeat)) {
            array_push($errors,"All fields are required");
           }
           if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            array_push($errors, "Email is not valid");
           }
           if (strlen($password)<8) {
            array_push($errors,"Password must be at least 8 charactes long");
           }
           if ($password!==$passwordRepeat) {
            array_push($errors,"Password does not match");
           }
           require_once "database.php";
           $sql = "SELECT * FROM users WHERE email = '$email'";
           $result = mysqli_query($conn, $sql);
           $rowCount = mysqli_num_rows($result);
           if ($rowCount>0) {
            array_push($errors,"Email already exists!");
           }
           if (count($errors)>0) {
            foreach ($errors as  $error) {
                echo "<div class='alert alert-danger'>$error</div>";
            }
           }else{
            
            $sql = "INSERT INTO users (lname, fname, ContNo, street, barangay, municipality, email, password) VALUES ( ?, ?, ?, ?, ?, ?, ?, ? )";
            $stmt = mysqli_stmt_init($conn);
            $prepareStmt = mysqli_stmt_prepare($stmt,$sql);
            if ($prepareStmt) {
                mysqli_stmt_bind_param($stmt,"ssssssss", $lname, $fname, $contact, $street, $barangay, $municipality, $email, $passwordHash);
                mysqli_stmt_execute($stmt);
                echo "<div class='alert alert-success'>You are registered successfully.</div>";
            }else{
                die("Something went wrong");
            }
           }
        }
        ?>
        <form action="registration.php" method="post">
            <div class="form-group">
                <input type="text" class="form-control" name="fname" placeholder="First Name">
            </div>

            <div class="form-group">
                <input type="text" class="form-control" name="lname" placeholder="Last Name">
            </div>

            <div class="form-group">
                <input type="text" class="form-control" name="contact" placeholder="09XX-XXX-XXXX">
            </div>

            <div class="form-group">
                <input type="text" class="form-control" name="street" placeholder="Street">
            </div>

            <div class="form-group">
                <input type="text" class="form-control" name="barangay" placeholder="Barangay">
            </div>

            <div class="form-group">
            <input type="hidden" name="municipality" value="Obando"> <!-- Hidden field to store the value -->
            <input type="text" class="form-control" name="municipality" placeholder="Municipality" value="Obando" disabled>
            </div>

            <div class="form-group">
                <input type="email" class="form-control" name="email" placeholder="Email">
            </div>

            <div class="form-group">
                <input type="password" class="form-control" name="password" placeholder="Password">
            </div>

            <div class="form-group">
                <input type="password" class="form-control" name="repeat_password" placeholder="Repeat Password">
            </div>
            
            <div class="form-btn">
                <input type="submit" class="btn btn-primary" value="Register" name="submit">
            </div>
        </form>
        <div><p style="color:white;">Already Registered? <a href="login.php" style="color:white; font-style:italic;">Login Here</a></p></div>
    </div>
</body>
</html>
