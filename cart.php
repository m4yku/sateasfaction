<?php
                session_start();
                $uid = $_SESSION["uid"];
                include 'database.php';
?>

<!DOCTYPE html>
<html>

<head>
	<meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>Sateasfaction | About</title>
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
                                <li class="tm-nav-li"><a href="cart.php" class="tm-nav-link active">Cart</a></li>
								<li class="tm-nav-li"><a href="order.php" class="tm-nav-link">Orders</a></li>
            <div class="dropdown">
                                    <button
                                    class="dropbtn">Profile</button>
                                    <div class="dropdown-content">
                                    <li class="tm-nav-li"><a href="#"class="tm-nav-link"> profile </a> </li>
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

		<main>
			<header class="row tm-welcome-section">
				<h2 class="col-12 text-center tm-section-title">Your Cart</h2>
                  <!-- button for cart complete , cancelled button -->
                  <p class="col-12 text-center">
               
                <a href='cancarts.php'><img src='img/cancelcart.svg' width='30px'></a></p>
			</header>
            <div class="cart-box">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Flavor</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Checkout/Cancel</th>
                </tr>
            </thead>
            <tbody>
            <?php


            // Fetch data from the cart table
            $sql = "SELECT * FROM carts WHERE UserID = '$uid' && CartStatus='A'";
            $result = mysqli_query($conn, $sql);
            $count = 1;
            $total = 0;
                    // Display data in a table
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>";
                            echo "<td>" . $count . "</td>";
                            echo "<td>" . $row["Flavor"] . "</td>";
                            echo "<td>
                                    <form action='pqupdate.php' method='post'>
                                        <input type='number' name='quantity' value='{$row["Quantity"]}' min='1' max='100'>
                                        <input type='hidden' name='cart_id' value='{$row["CartID"]}'>
                                        <input type='submit' value='Update'>
                                    </form>
                                  </td>";
                            echo "<td>₱" . $row["Price"] . "</td>";
                            echo "<td><a href='checkout.php?id=".$row['CartID']."'><img src='img/checkout.svg' width='25px'></a>&nbsp &nbsp;
                            <a href='cancel.php?id=".$row['CartID']."'><img src='img/cancel.svg' width='25px'></a>&nbsp";
                            echo "</tr>";
                            $count++;
                            $total += $row["Price"] * $row["Quantity"];
                        }
                    } else {
                        echo "<tr><td colspan='3'>No items in the cart, Shop now.</td></tr>";
                    }
                    echo "<tr><td colspan='3'><td><strong>Total:</strong></td><td><strong>₱" . number_format($total) . "</strong></td></tr>";

                    // Close the database connection
                    mysqli_close($conn);
                ?>
            </tbody>
            
        </table>
    </div>
          

		</main>

		<footer class="tm-footer text-center">
			<p>Copyright &copy; Sateasfaction Philippines. All Rights Reserved. | Powered by Paschalians</a></p>
		</footer>
	</div>
	<script src="js/jquery.min.js"></script>
	<script src="js/parallax.min.js"></script>
</body>
</html>