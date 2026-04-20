<?php 
require 'database.php';
if(isset($_POST["delete"]) && isset($_POST["deleteId"])){
  foreach($_POST["deleteId"] as $deleteId){
    $delete = "DELETE FROM users WHERE UserID = $deleteId";
    mysqli_query($conn, $delete);
  }
}
?> 


<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
      <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin | Users</title>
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

                    <li class="active-link">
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
                    <div class="col-md-12">
                        <h2>USERS</h2>
                    </div>
                </div>
                <!-- /. ROW  -->
                <hr />
                
<div class="col-lg-6 col-md-6">
           <form class="" action="" method="post">
                        <a href="adnewuser.php" class="btn btn-default">New</a>
                        <button type="submit" name="delete" class="btn btn-danger">Remove</button>
                        <br>
                        <br>

         <!-- /. PAGE WRAPPER  -->

<table class="table table-striped table-radius">

<thead class="thead-dark">

    <tr>
        <th>  </th>
        <th> # </th>
        <th> Name </th>
        <th>  </th>
        <th> Contact Number </th>
        <th> Street </th>
        <th> barangay </th>
        <th> municipality </th>
        <th> Email </th>
</tr>
</thead>
<?php
$rows = mysqli_query($conn, "SELECT * FROM users");
        $i = 1;
        foreach($rows as $row) :
       
?>
            <tr>
                <td align = center> <input type="checkbox" name="deleteId[]" value="<?php echo $row['UserID']; ?>"> </td>
                <td><?php echo $i++; ?></td>
                <td><?php echo $row['lname']; ?></td>
                <td><?php echo $row['fname']; ?></td>
                <td><?php echo $row['ContNo']; ?></td>
                <td><?php echo $row['Street']; ?></td>
                <td><?php echo $row['barangay']; ?></td>
                <td><?php echo $row['municipality']; ?></td>
                <td><?php echo $row['email']; ?></td>    
            </tr>
            <?php endforeach; ?>
            
        </table>
        </form>
        </div>
     <!-- /. WRAPPER  -->
    <script src="assets/js/jquery-1.10.2.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/custom.js"></script>
</body>
</html>