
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
                    
                    <li class="active-link">
                        <a href="reportg.php"><i class="fa fa-file-text"></i>Report</a>
                    </li>
                    <li>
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
                     <h2>MONTHLY SALES</h2>   
                    </div>
                </div>              
                 <!-- /. ROW  -->
                  <hr />
                  <!-- /. ROW  --> 
                  <button>
        <a href="genpdf.php" target="_blank" style="text-decoration: none; color: inherit;">
            Generate PDF Report
        </a>
    </button>


                 <!-- /. ROW  --> 


                 <table class="table table-striped table-radius">

<thead class="thead-dark">

    <tr>
        <th> # </th>
        <th> Order_ID </th>
        <th> Last Name </th>
        <th> First Name </th>
        <th> Transaction Date </th>
        <th> Quantity </th>
        <th> Price </th>
        <th> Payment Method </th>
        <th> Contact Number </th>
        <th> barangay </th>
        <th> municipality </th>
        <th> Email </th>
</tr>
</thead>
<tbody>
<?php
$rows = mysqli_query($conn, "SELECT * FROM ordertransaction INNER JOIN users ON ordertransaction.UserID = users.UserID");
        $i = 1;
        foreach($rows as $row) :
       
?>
            <tr>
                <td><?php echo $i++; ?></td>
                <td><?php echo $row['Order_ID']; ?></td>
                <td><?php echo $row['lname']; ?></td>
                <td><?php echo $row['fname']; ?></td>
                <td><?php echo $row['TransactionDate']; ?></td>
                <td><?php echo $row['Quantity']; ?></td>
                <td><?php echo $row['TotalPrice']; ?></td>
                <td><?php echo $row['PaymentMethod']; ?></td>
                <td><?php echo $row['ContNo']; ?></td>
                <td><?php echo $row['Street']; ?></td>
                <td><?php echo $row['barangay']; ?></td>
                <td><?php echo $row['municipality']; ?></td>
                <td><?php echo $row['email']; ?></td>    
            </tr>
            <?php endforeach; ?>
        </tbody>
            </form>
        </table>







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