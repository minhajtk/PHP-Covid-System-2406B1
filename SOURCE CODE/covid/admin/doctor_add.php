<!DOCTYPE html>
<html lang="en">
   <head>
      <!-- basic -->
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <!-- mobile metas -->
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <meta name="viewport" content="initial-scale=1, maximum-scale=1">
      <!-- site metas -->
      <title>Pluto - Responsive Bootstrap Admin Panel Templates</title>
      <meta name="keywords" content="">
      <meta name="description" content="">
      <meta name="author" content="">
      <!-- site icon -->
      <link rel="icon" href="images/fevicon.png" type="image/png" />
      <!-- bootstrap css -->
      <link rel="stylesheet" href="css/bootstrap.min.css" />
      <!-- site css -->
      <link rel="stylesheet" href="style.css" />
      <!-- responsive css -->
      <link rel="stylesheet" href="css/responsive.css" />
      <!-- color css -->
      <link rel="stylesheet" href="css/colors.css" />
      <!-- select bootstrap -->
      <link rel="stylesheet" href="css/bootstrap-select.css" />
      <!-- scrollbar css -->
      <link rel="stylesheet" href="css/perfect-scrollbar.css" />
      <!-- custom css -->
      <link rel="stylesheet" href="css/custom.css" />
      <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
      <![endif]-->
   </head>
   <body class="dashboard dashboard_1">
      <div class="full_container">
         <div class="inner_container">
            <!-- Sidebar  -->
           <?php
           include("./sidebar.php");
           ?>
            <!-- end sidebar -->
            <!-- right content -->
            <div id="content">
               <!-- topbar -->
               <?php 
               include("./navbar.php");
                ?>
               <!-- end topbar -->
               <!-- dashboard inner -->
               

               <form method="POST" action="" enctype="multipart/form-data" class="mt-3">
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Hospital name</label>
    <input type="text" name='h_name' class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
  </div>
  
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">city</label>
    <select name='city_id' class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
    <?php
            include('./connection.php');
            $sql = "SELECT * FROM `city`";
            $data1 = mysqli_query($conn,$sql);
            while($result = mysqli_fetch_assoc($data1)){
               echo "
                  <option value='{$result['city_id']}'>{$result['city_name']}</option>

               ";
            }
         ?>
</select>
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">contact</label>
    <input type="number" name='contact' class="form-control" id="exampleInputPassword1">
  </div>
  <button type="submit" class="btn btn-primary">Submit</button>
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] == "POST") {
   $h_name = trim($_POST['h_name']);
   $city_id = trim($_POST['city_id']);
   $contact = trim($_POST['contact']);

   if ($h_name && $city_id && $contact) {
       $sql = "INSERT INTO `hospital` (`h_name`, `city_id`, `contact_num`) VALUES ('$h_name','$city_id','$contact')";
       $data = mysqli_query($conn, $sql);
       if ($data) {
           echo "<div class='alert alert-success'>Hospital info added successfully.</div>";
           echo "<script>setTimeout(() => { window.location.href = 'http://localhost:80/covid/admin/doctor_display.php'; }, 1500);</script>";
       } else {
           echo "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
       }
   } else {
       echo "<div class='alert alert-warning'>All fields are required.</div>";
   }
}

?>



                  <!-- footer -->
                 <?php
                 include("./footer.php");
                 ?>
               <!-- end dashboard inner -->
            </div>
         </div>
      </div>
      <!-- jQuery -->
      <script src="js/jquery.min.js"></script>
      <script src="js/popper.min.js"></script>
      <script src="js/bootstrap.min.js"></script>
      <!-- wow animation -->
      <script src="js/animate.js"></script>
      <!-- select country -->
      <script src="js/bootstrap-select.js"></script>
      <!-- owl carousel -->
      <script src="js/owl.carousel.js"></script> 
      <!-- chart js -->
      <script src="js/Chart.min.js"></script>
      <script src="js/Chart.bundle.min.js"></script>
      <script src="js/utils.js"></script>
      <script src="js/analyser.js"></script>
      <!-- nice scrollbar -->
      <script src="js/perfect-scrollbar.min.js"></script>
      <script>
         var ps = new PerfectScrollbar('#sidebar');
      </script>
      <!-- custom js -->
      <script src="js/custom.js"></script>
      <script src="js/chart_custom_style1.js"></script>
   </body>
</html>