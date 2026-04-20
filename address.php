<?php 
session_start();
$uid = $_SESSION["uid"];
require 'database.php';
if(isset($_POST["delete"]) && isset($_POST["deleteId"])){
  foreach($_POST["deleteId"] as $deleteId){
    $delete = "UPDATE users SET Street = '0', barangay = '0', municipality = '0' WHERE UserID = $deleteId";
    mysqli_query($conn, $delete);
  }
}
?> 

<!DOCTYPE html>
<html>

<head>
<meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title> Sateasfaction | Address </title>
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400" rel="stylesheet" />
    <link href="css/all.min.css" rel="stylesheet" />
	<link href="css/templatemo-style.css" rel="stylesheet" />
</head>

<style>
     .cart-box {
            border: 1px solid none;
            padding: 5px;
            max-width: 100%;
        
        }

        table {
            margin-left:20%;
            width: 70%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        } input [type=number]{
            padding: 4px;
    }
    





/* Dropdown Button */
.dropbtn {
  background-color: black;
  color: white;
  padding: 5px;
  font-size: 20px;
  border: none;
}

/* The container <div> - needed to position the dropdown content */
.dropdown {
  position: relative;
  display: inline-block;
}

/* Dropdown Content (Hidden by Default) */
.dropdown-content {
  display: none;
  position: absolute;
  background-color: #f1f1f1;
  min-width: 160px;
  box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
  z-index: 1;
}

/* Links inside the dropdown */
.dropdown-content a {
  color: black;
  padding: 12px 16px;
  text-decoration: none;
  display: block;
}

/* Change color of dropdown links on hover */
.dropdown-content a:hover {background-color: #ddd;}

/* Show the dropdown menu on hover */
.dropdown:hover .dropdown-content {display: block;}

/* Change the background color of the dropdown button when the dropdown content is shown */
.dropdown:hover .dropbtn {background-color: #3e8e41;}









    </style>

<body> 

	<div class="container">
	<!-- Top box -->
		<!-- Logo & Site Name -->
		<div class="placeholder">
			<div class="parallax-window" data-parallax="scroll" data-image-src="img/sateasfaction-01.jpg">
				<div class="tm-header">
					<div class="row tm-header-inner">
						<div class="col-md-6 col-12">
							<img src="img/sateasfaction-logo.png" alt="Logo" class="tm-site-logo" />
						</div>
						<nav class="col-md-6 col-12 tm-nav">
							<ul class="tm-nav-ul">
								<li class="tm-nav-li"><a href="index.php" class="tm-nav-link">Home</a></li>
								<li class="tm-nav-li"><a href="about.html" class="tm-nav-link">About</a></li>
								<li class="tm-nav-li"><a href="contact.html" class="tm-nav-link">Contact</a></li>
                                <li class="tm-nav-li"><a href="cart.php" class="tm-nav-link">Your Carts</a></li>
                                <li class="tm-nav-li"><a href="contact.html" class="tm-nav-link">Your Orders</a></li>
                                <li class="tm-nav-li"><a href="cart.php" class="tm-nav-link ">Cart</a></li>
            <div class="dropdown">
                                    <button
                                    class="dropbtn">Profile</button>
                                    <div class="dropdown-content">
                                    <li class="tm-nav-li"><a href="#"class="tm-nav-link active"> Profile </a> </li>
                                        <li class="tm-nav-li"><a href="address.php"class="tm-nav-link"> Addressbook </a> </li>
                                        <li class="tm-nav-li"><a href="logout.php"class="tm-nav-link"> Logout </a> </li>
</div>
</div>
							</ul>
						</nav>	
					</div>
				</div>
			</div>
		</div>

		<div class="col-lg-6 col-md-6">
           <form class="" action="" method="post">
                        <br>
                        <br>

         <!-- /. PAGE WRAPPER  -->


<div class="bg-dark d-flex justify-content-center align-items-center vh-100 w-100">
    <div>
        <table class = "table"> 
            <thead>
                <th>Street</th>
                <th>barangay</th>
                <th>municipality</th>
                <th>Action</th>
            </thead>
            <tbody>
                <?php
                $fetch = mysqli_query($conn, "SELECT * FROM users WHERE UserID = '$uid' ");
                $row = mysqli_num_rows($fetch);
                if($row > 0) {
                    while ($r = mysqli_fetch_array($fetch)) {
                        ?>

                        <tr>
                            <td><?php echo $r['Street'] ?> </td>
                            <td><?php echo $r['barangay'] ?> </td>
                            <td><?php echo $r['municipality'] ?> </td>
                            <td><a href="addressupdate.php?id=<?php echo $r['UserID'] ?>"> Update </a>   </td>
                        </tr>
                        <?php
                    }
                }
                ?>
            </tbody>
        </table>
</div>
</div>




		<footer class="tm-footer text-center">
			<p>Copyright &copy; Sateasfaction Philippines. All Rights Reserved. | Powered by Paschalians</a></p>
		</footer>
	</div>
	<script src="js/jquery.min.js"></script>
	<script src="js/parallax.min.js"></script>
</body>
</html>