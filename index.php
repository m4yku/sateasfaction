<?php
session_start();
require 'database.php';

$sql = "SELECT * FROM inventory";
$result = $conn->query($sql);

$products = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html>

<head>
	<meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>Sateasfaction | Home</title>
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

.button {
  background-color: #04AA6D; /* Green */
  border: none;
  color: white;
  padding: 10px 10px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  font-size: 10x;
  margin: 2px 1px;
  cursor: pointer;
  -webkit-transition-duration: 0.4s; /* Safari */
  transition-duration: 0.4s;
}

.button:hover {
  box-shadow: 0 12px 16px 0 rgba(0,0,0,0.24),0 17px 50px 0 rgba(0,0,0,0.19);
}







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
							<li class="tm-nav-li"><a href="index.php" class="tm-nav-link active">Home</a></li>
								<li class="tm-nav-li"><a href="about.html" class="tm-nav-link">About</a></li>
								<li class="tm-nav-li"><a href="contact.html" class="tm-nav-link">Contact</a></li>
                                <li class="tm-nav-li"><a href="cart.php" class="tm-nav-link">Cart</a></li>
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
				<h2 class="col-12 text-center tm-section-title">Welcome to Sateasfaction</h2>
				<p class="col-12 text-center">Find the ideal drink and snack to satisfy your cravings and delight your taste buds. Take your time as you browse through our wide range of products, all conveniently laid out for you to explore on our detailed product lineup.</p>
			</header>
			
			<div class="tm-paging-links">
				<nav>
					<ul>
						<li class="tm-paging-item"><a href="#" class="tm-paging-link active">Milktea</a></li>
						<li class="tm-paging-item"><a href="#" class="tm-paging-link">Frappe</a></li>
					</ul>
				</nav>
			</div>

			<!-- Menu -->
			<div class="row tm-gallery">
			<?php foreach ($products as $product) : ?>
    		<article class="col-lg-3 col-md-4 col-sm-6 col-12 tm-gallery-item">
        	<figure>
            <img src="img/gallery/1.png" alt="Image" class="img-fluid tm-gallery-img" />
            <figcaption>
                <h4 class="tm-gallery-title">WinterMelon</h4>
                <p class="tm-gallery-price">₱29. ₱59. ₱99.</p>
                <?php
                // Check if pearl, cup, and tea/powder are available
                $isIngredientsAvailable = $product['Pearl'] > 0 && $product['Cup'] > 0 && $product['Tea/Powder'] > 0;
                if ($isIngredientsAvailable) :
                    ?>
                    <form method="POST" action="addtocart.php">
                        <input type="hidden" name="flavor" value="WinterMelon">
                        <button class="button button" type="submit" name="price" value="29">SMALL</button>
                        <button class="button button" type="submit" name="price" value="59">MEDIUM</button>
                        <button class="button button" type="submit" name="price" value="99">LARGE</button>
                    </form>
                <?php else : ?>
                    <!-- Render a disabled button if ingredients are not available -->
                    <button class="button button" type="button" disabled>Out of Stock</button>
                <?php endif; ?>
            </figcaption>
            <br><br>
        </figure>
    	</article>
	 	<?php endforeach; ?>
				<!-- Indulge -->
			
					<article class="col-lg-3 col-md-4 col-sm-6 col-12 tm-gallery-item">
						<figure>
							<img src="img/gallery/2.png" alt="Image" class="img-fluid tm-gallery-img" />
							<figcaption>
								<h4 class="tm-gallery-title">Taro</h4>
							
								<p class="tm-gallery-price">₱29. ₱59. ₱99.</p>
								<form method="POST" action="addtocart.php">
								<input type="hidden" name="flavor" value="Taro">
								<button class="button button" type="submit" name="price" value="29">SMALL</button>
								<button class="button button"type="submit" name="price" value="59">MEDIUM</button>
								<button class="button button" type="submit" name="price" value="99">LARGE</button>
								</form>
							</figcaption>
							<br><br>
						</figure>
					</article>
					<article class="col-lg-3 col-md-4 col-sm-6 col-12 tm-gallery-item">
						<figure>
							<img src="img/gallery/3.png" alt="Image" class="img-fluid tm-gallery-img" />
							<figcaption>
								<h4 class="tm-gallery-title">Salted Caramel</h4>
								
								<p class="tm-gallery-price">₱29. ₱59. ₱99.</p>
								<form method="POST" action="addtocart.php">
								<input type="hidden" name="flavor" value="SaltedCaramel">
								<button class="button button" type="submit" name="price" value="29">SMALL</button>
								<button class="button button" type="submit" name="price" value="59">MEDIUM</button>
								<button class="button button" type="submit" name="price" value="99">LARGE</button>
								</form>
							</figcaption>
							<br><br>
						</figure>
					</article>
					<article class="col-lg-3 col-md-4 col-sm-6 col-12 tm-gallery-item">
						<figure>
							<img src="img/gallery/4.png" alt="Image" class="img-fluid tm-gallery-img" />
							<figcaption>
								<h4 class="tm-gallery-title">Red Velvet</h4>
							
								<p class="tm-gallery-price">₱29. ₱59. ₱99.</p>
								<form method="POST" action="addtocart.php">
								<input type="hidden" name="flavor" value="RedVelvet">
								<button class="button button" type="submit" name="price" value="29">SMALL</button>
								<button class="button button" type="submit" name="price" value="59">MEDIUM</button>
								<button class="button button" type="submit" name="price" value="99">LARGE</button>
								</form>
							</figcaption>
							<br><br>
						</figure>
					</article>
					<article class="col-lg-3 col-md-4 col-sm-6 col-12 tm-gallery-item">
						<figure>
							<img src="img/gallery/5.png" alt="Image" class="img-fluid tm-gallery-img" />
							<figcaption>
								<h4 class="tm-gallery-title">Okinawa</h4>
							
								<p class="tm-gallery-price">₱29. ₱59. ₱99.</p>
								<form method="POST" action="addtocart.php">
								<input type="hidden" name="flavor" value="Okinawa">
								<button class="button button" type="submit" name="price" value="29">SMALL</button>
								<button class="button button" type="submit" name="price" value="59">MEDIUM</button>
								<button class="button button" type="submit" name="price" value="99">LARGE</button>
								</form>
							</figcaption>
							<br><br>
						</figure>
					</article>
					<article class="col-lg-3 col-md-4 col-sm-6 col-12 tm-gallery-item">
						<figure>
							<img src="img/gallery/6.png" alt="Image" class="img-fluid tm-gallery-img" />
							<figcaption>
								<h4 class="tm-gallery-title">Matcha</h4>
							
								<p class="tm-gallery-price">₱29. ₱59. ₱99.</p>
								<form method="POST" action="addtocart.php">
								<input type="hidden" name="flavor" value="Matcha">
								<button class="button button" type="submit" name="price" value="29">SMALL</button>
								<button class="button button" type="submit" name="price" value="59">MEDIUM</button>
								<button class="button button" type="submit" name="price" value="99">LARGE</button>
								</form>
							</figcaption>
							<br><br>
						</figure>
					</article>
					<article class="col-lg-3 col-md-4 col-sm-6 col-12 tm-gallery-item">
						<figure>
							<img src="img/gallery/7.png" alt="Image" class="img-fluid tm-gallery-img" />
							<figcaption>
								<h4 class="tm-gallery-title">Dark Choco</h4>
							
								<p class="tm-gallery-price">₱29. ₱59. ₱99.</p>
								<form method="POST" action="addtocart.php">
								<input type="hidden" name="flavor" value="DarkChoco">
								<button class="button button" type="submit" name="price" value="29">SMALL</button>
								<button class="button button" type="submit" name="price" value="59">MEDIUM</button>
								<button class="button button" type="submit" name="price" value="99">LARGE</button>
								</form>
							</figcaption>
							<br><br>
						</figure>
					</article>
					<article class="col-lg-3 col-md-4 col-sm-6 col-12 tm-gallery-item">
						<figure>
							<img src="img/gallery/8.png" alt="Image" class="img-fluid tm-gallery-img" />
							<figcaption>
								<h4 class="tm-gallery-title">Cookies and Cream</h4>
								
								<p class="tm-gallery-price">₱29. ₱59. ₱99.</p>
								<form method="POST" action="addtocart.php">
								<input type="hidden" name="flavor" value="Cookies&Cream">
								<button class="button button" type="submit" name="price" value="29">SMALL</button>
								<button class="button button" type="submit" name="price" value="59">MEDIUM</button>
								<button class="button button" type="submit" name="price" value="99">LARGE</button>
								</form>
							</figcaption>
							<br><br>
						</figure>
					</article>
					<article class="col-lg-3 col-md-4 col-sm-6 col-12 tm-gallery-item">
						<figure>
							<img src="img/gallery/9.png" alt="Image" class="img-fluid tm-gallery-img" />
							<figcaption>
								<h4 class="tm-gallery-title">Cheese Cake</h4>
								
								<p class="tm-gallery-price">₱29. ₱59. ₱99.</p>
								<form method="POST" action="addtocart.php">
								<input type="hidden" name="flavor" value="CheeseCake">
								<button class="button button" type="submit" name="price" value="29">SMALL</button>
								<button class="button button" type="submit" name="price" value="59">MEDIUM</button>
								<button class="button button" type="submit" name="price" value="99">LARGE</button>
								</form>
							</figcaption>
							<br><br>
						</figure>
					</article>
				</div>
				<!-- Indulge -->
				
				<!-- Love -->
				<div id="tm-gallery-page-love" class="tm-gallery-page hidden">
				<p>No products were found matching your selection.</p>
				</div>
				<!-- Love -->
				
				<!-- Refresh -->
				<div id="tm-gallery-page-refresh" class="tm-gallery-page hidden">
				<p>No products were found matching your selection.</p>
				</div>
				<!-- Refresh -->

				<!-- Energize -->
					<div id="tm-gallery-page-frappe" class="tm-gallery-page hidden">
					<article class="col-lg-3 col-md-4 col-sm-6 col-12 tm-gallery-item">
						<figure>
							<img src="img/gallery/A.png" alt="Image" class="img-fluid tm-gallery-img" />
							<figcaption>
								<h4 class="tm-gallery-title">Salted Caramel</h4>
							
								<p class="tm-gallery-price">₱29. ₱59. ₱99.</p>
								<form method="POST" action="addtocart.php">
								<input type="hidden" name="flavor" value="SaltedCaramel">
								<button class="button button" type="submit" name="price" value="29">SMALL</button>
								<button class="button button" type="submit" name="price" value="59">MEDIUM</button>
								<button class="button button" type="submit" name="price" value="99">LARGE</button>
								</form>
							</figcaption>
							<br><br>
						</figure>
					</article>
					<article class="col-lg-3 col-md-4 col-sm-6 col-12 tm-gallery-item">
						<figure>
							<img src="img/gallery/B.png" alt="Image" class="img-fluid tm-gallery-img" />
							<figcaption>
								<h4 class="tm-gallery-title">Matcha</h4>
								
								<p class="tm-gallery-price">₱29. ₱59. ₱99.</p>
								<form method="POST" action="addtocart.php">
								<input type="hidden" name="flavor" value="Matcha">
								<button class="button button" type="submit" name="price" value="29">SMALL</button>
								<button class="button button" type="submit" name="price" value="59">MEDIUM</button>
								<button class="button button" type="submit" name="price" value="99">LARGE</button>
								</form>
							</figcaption>
							<br><br>
						</figure>
					</article>
					<article class="col-lg-3 col-md-4 col-sm-6 col-12 tm-gallery-item">
						<figure>
							<img src="img/gallery/C.png" alt="Image" class="img-fluid tm-gallery-img" />
							<figcaption>
								<h4 class="tm-gallery-title">Mango w/ Oreo</h4>
							
								<p class="tm-gallery-price">₱29. ₱59. ₱99.</p>
								<form method="POST" action="addtocart.php">
								<input type="hidden" name="flavor" value="Mango w/ Oreo">
								<button class="button button" type="submit" name="price" value="29">SMALL</button>
								<button class="button button" type="submit" name="price" value="59">MEDIUM</button>
								<button class="button button" type="submit" name="price" value="99">LARGE</button>
								</form>
							</figcaption>
							<br><br>
						</figure>
					</article>
					<article class="col-lg-3 col-md-4 col-sm-6 col-12 tm-gallery-item">
						<figure>
							<img src="img/gallery/D.png" alt="Image" class="img-fluid tm-gallery-img" />
							<figcaption>
								<h4 class="tm-gallery-title">Mango</h4>
								
								<p class="tm-gallery-price">₱29. ₱59. ₱99.</p>
								<form method="POST" action="addtocart.php">
								<input type="hidden" name="flavor" value="Mango">
								<button class="button button" type="submit" name="price" value="29">SMALL</button>
								<button class="button button" type="submit" name="price" value="59">MEDIUM</button>
								<button class="button button" type="submit" name="price" value="99">LARGE</button>
								</form>
							</figcaption>
							<br><br>
						</figure>
					</article>
					<article class="col-lg-3 col-md-4 col-sm-6 col-12 tm-gallery-item">
						<figure>
							<img src="img/gallery/E.png" alt="Image" class="img-fluid tm-gallery-img" />
							<figcaption>
								<h4 class="tm-gallery-title">Dark Choco</h4>
							
								<p class="tm-gallery-price">₱29. ₱59. ₱99.</p>
								<form method="POST" action="addtocart.php">
								<input type="hidden" name="flavor" value="DarkChoco">
								<button class="button button" type="submit" name="price" value="29">SMALL</button>
								<button class="button button" type="submit" name="price" value="59">MEDIUM</button>
								<button class="button button" type="submit" name="price" value="99">LARGE</button>
								</form>
							</figcaption>
							<br><br>
						</figure>
					</article>
					<article class="col-lg-3 col-md-4 col-sm-6 col-12 tm-gallery-item">
						<figure>
							<img src="img/gallery/F.png" alt="Image" class="img-fluid tm-gallery-img" />
							<figcaption>
								<h4 class="tm-gallery-title">Cookies & Cream</h4>
		
								<p class="tm-gallery-price">₱29. ₱59. ₱99.</p>
								<form method="POST" action="addtocart.php">
								<input type="hidden" name="flavor" value="Cookies & Cream">
								<button class="button button" type="submit" name="price" value="29">SMALL</button>
								<button class="button button" type="submit" name="price" value="59">MEDIUM</button>
								<button class="button button" type="submit" name="price" value="99">LARGE</button>
								</form>
							</figcaption>
							<br><br>
						</figure>
					</article>
					<article class="col-lg-3 col-md-4 col-sm-6 col-12 tm-gallery-item">
						<figure>
							<img src="img/gallery/G.png" alt="Image" class="img-fluid tm-gallery-img" />
							<figcaption>
								<h4 class="tm-gallery-title">Cheesecake</h4>
								
								<p class="tm-gallery-price">₱29. ₱59. ₱99.</p>
								<form method="POST" action="addtocart.php">
								<input type="hidden" name="flavor" value="CheeseCake">
								<button class="button button" type="submit" name="price" value="29">SMALL</button>
								<button class="button button" type="submit" name="price" value="59">MEDIUM</button>
								<button class="button button" type="submit" name="price" value="99">LARGE</button>
								</form>
							</figcaption>
							<br><br>
						</figure>
					</article>
					<article class="col-lg-3 col-md-4 col-sm-6 col-12 tm-gallery-item">
						<figure>
							<img src="img/gallery/H.png" alt="Image" class="img-fluid tm-gallery-img" />
							<figcaption>
								<h4 class="tm-gallery-title">Caramel Machiato</h4>
							
								<p class="tm-gallery-price">₱29. ₱59. ₱99.</p>
								<form method="POST" action="addtocart.php">
								<input type="hidden" name="flavor" value="Caramel Machiato">
								<button class="button button" type="submit" name="price" value="29">SMALL</button>
								<button class="button button" type="submit" name="price" value="59">MEDIUM</button>
								<button class="button button" type="submit" name="price" value="99">LARGE</button>
								</form>
							</figcaption>
							<br><br>
						</figure>
					</article>
					<article class="col-lg-3 col-md-4 col-sm-6 col-12 tm-gallery-item">
						<figure>
							<img src="img/gallery/I.png" alt="Image" class="img-fluid tm-gallery-img" />
							<figcaption>
								<h4 class="tm-gallery-title">Avocado</h4>
							
								<p class="tm-gallery-price">₱29. ₱59. ₱99.</p>
								<form method="POST" action="addtocart.php">
								<input type="hidden" name="flavor" value="Avocado">
								<button class="button button" type="submit" name="price" value="29">SMALL</button>
								<button class="button button" type="submit" name="price" value="59">MEDIUM</button>
								<button class="button button" type="submit" name="price" value="99">LARGE</button>
								</form>
							</figcaption>
							<br><br>
						</figure>
					</article>
				</div>
				<!-- Energize -->

				<!-- Satisfy -->
				<div id="tm-gallery-page-satisfy" class="tm-gallery-page hidden">
				<p>No products were found matching your selection.</p>
				</div>
				<!-- Satisfy -->
			</div>
				<!-- Menu -->

			<div class="tm-section tm-container-inner">
				<div class="row">
					<div class="col-md-6">
						<figure class="tm-description-figure">
							<img src="img/img-01.jpg" alt="Image" class="img-fluid" />
						</figure>
					</div>
					<div class="col-md-6">
						<div class="tm-description-box"> 
							<h4 class="tm-gallery-title">Have a Moment of Sateasfaction</h4>
							<p class="tm-mb-45">Discover the Bliss of Satisfaction with Every Sip of Our Milktea - Where Flavor and Quality Unite to Create Moments of Pure Delight, One Cup at a Time.</p>
						</div>
					</div>
				</div>
			</div>
		</main>

		<footer class="tm-footer text-center">
			<p>Copyright &copy; Sateasfaction Philippines. All Rights Reserved. | Powered by Paschalians</a></p>
		</footer>
	</div>
	<script src="js/jquery.min.js"></script>
	<script src="js/parallax.min.js"></script>
	<script>
		

		$(document).ready(function(){
			// Handle click on paging links
			$('.tm-paging-link').click(function(e){
				e.preventDefault();
				
				var page = $(this).text().toLowerCase();
				$('.tm-gallery-page').addClass('hidden');
				$('#tm-gallery-page-' + page).removeClass('hidden');
				$('.tm-paging-link').removeClass('active');
				$(this).addClass("active");
			});
		});
	</script>
        


</div>
</body>
</html>