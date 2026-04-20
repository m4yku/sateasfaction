
<?php 
require 'database.php';

?>  





<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
      <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin | Report</title>
    <link href="assets/css/bootstrap.css" rel="stylesheet" />
    <link href="assets/css/font-awesome.css" rel="stylesheet" />
    <link href="assets/css/custom.css" rel="stylesheet" />
   <link href='http://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css' />
</head>
<body>
     
           
          
    <div id="wrapper">
         <div class="navbar navbar-inverse navbar-fixed-top">
            <div class="adjust-nav">
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".sidebar-collapse">
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </button>
                    <a class="navbar-brand" href="#">
                        <img src="assets/img/logo.png" />

                    </a>
                    
                </div>
              
                <span class="logout-spn" >
                  <a href="adlogout.php" style="color:#fff;">LOGOUT</a>  

                </span>
            </div>
        </div>
        <!-- /. NAV TOP  -->
        <nav class="navbar-default navbar-side" role="navigation">
            <div class="sidebar-collapse">
                <ul class="nav" id="main-menu">
                 
                    <li>
                        <a href="adindex.php" ><i class="fa fa-desktop "></i>Dashboard</a>
                    </li>
                   
                    <li>
                        <a href="adusers.php"><i class="fa fa-table "></i>Users</a>
                    </li>

                    <li>
                        <a href="admenu.php"><i class="fa fa-edit "></i>Menu</a>
                    </li>

                    <li>
                        <a href="adorders.php"><i class="fa fa-bar-chart-o"></i>Orders</a>
                    </li>
                    
                    <li>
                        <a href="reportg.php"><i class="fa fa-file-text"></i>Report</a>
                    </li>
                    
                    <li class="active-link">
                    <a href="adinventory.php"><i class="fa fa-archive"></i>Inventory</a>
                    </li>

                </ul>
            </div>

        </nav>
        <!-- /. NAV SIDE  -->
        <div id="page-wrapper" >
            <div id="page-inner">
                <div class="row">
                    <div class="col-lg-12">
                     <h2>Inventory</h2>   
                    </div>
                </div>              
                 <!-- /. ROW  -->
                  <hr />
                  <!-- /. ROW  --> 
        


                 <!-- /. ROW  --> 


                 <table class="table table-striped table-radius">

<thead class="thead-dark">

    <tr>
        <th> Pearl </th>
        <th> Cup </th>
        <th> Tea/Powder </th>
        
</tr>
</thead>
<form method="post" action="update_inventory.php">
   
<tbody>
    <?php
    $rows = mysqli_query($conn, "SELECT * FROM inventory");
    foreach ($rows as $row) :
    ?>
        <tr>
            <td>
                <!-- Add input fields for each stock item -->
                <input type="number" name="pearl_stock[]" value="<?php echo $row['Pearl']; ?>">
            </td>
            <td>
                <input type="number" name="cup_stock[]" value="<?php echo $row['Cup']; ?>">
            </td>
            <td>
                <input type="number" name="tea_powder_stock[]" value="<?php echo $row['Tea/Powder']; ?>">
            </td>
        </tr>
    <?php endforeach; ?>
</tbody>
</table>
<input type="submit" name="update_inventory" value="Update Inventory" class="btn btn-primary">
            </form>
    
        







                  </div>
              </div>


    </div>
             <!-- /. PAGE INNER  -->
            </div>
         <!-- /. PAGE WRAPPER  -->
        </div>

     <!-- /. WRAPPER  -->
    <script src="assets/js/jquery-1.10.2.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/custom.js"></script>
</body>
</html>