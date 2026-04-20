<?php
    include('database.php');
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $id = $_GET['id'];
        $Street = $_POST['street'];
        $barangay = $_POST['barangay'];
        $municipality = $_POST['municipality'];

        $query = mysqli_query($conn, "UPDATE users SET Street = '$Street', barangay = '$barangay', municipality = '$municipality' WHERE UserID = '$id'");
        if($query) {
            echo "<script>alert('success')</script>";
        } else {
            echo "<script>alert('failed')</script>";
        }
    }
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>Sateasfaction | About</title>
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400" rel="stylesheet" />
    <link href="css/all.min.css" rel="stylesheet" />
	<link href="css/templatemo-style.css" rel="stylesheet" />
    <title>Update Address</title>
</head>
<body>
    <div class = "bg-dark d-flex justify-content-center align-items-center w-100 vh-100">
        <div class="bg-white w=25 rounded p-3">
            <h2> Update </h2>
            <form method="POST">
                <?php 
                include ('database.php');
                $id = $_GET['id'];
                $query = mysqli_query($conn, "SELECT * FROM users WHERE UserID = $id");
                while($row = mysqli_fetch_array($query)) {

                
                ?>
                <div class mb-2>
                    <input type="text" class="form-control" value = "<?php echo $row['Street'] ?>" name="street" placeholder= "Enter Street"/>
</div>
<div class mb-2>
                    <input type="text" class="form-control" value = "<?php echo $row['barangay'] ?>"  name="barangay" placeholder= "Enter Barangay"/>
</div>
<div class mb-2>
                    <input type="text" class="form-control" value = "<?php echo $row['municipality'] ?>"  name="municipality" placeholder= "Enter Municipality"/>
</div>
<?php } ?>
<button class="btn btn-success" type="submit"> Update</button>
<a href = "address.php"> Back </a>
</form>
</div>
</div>
</body>
</html>