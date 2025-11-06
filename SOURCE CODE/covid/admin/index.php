<?php
include("connection.php"); // Update with your actual DB connection path

// Count patients
$patientQuery = "SELECT COUNT(*) as total_patients FROM patient";
$patientResult = mysqli_query($conn, $patientQuery);
$patientRow = mysqli_fetch_assoc($patientResult);
$totalPatients = $patientRow['total_patients'];

// Count doctors
$doctorQuery = "SELECT COUNT(*) as total_doctors FROM doctor";
$doctorResult = mysqli_query($conn, $doctorQuery);
$doctorRow = mysqli_fetch_assoc($doctorResult);
$totalDoctors = $doctorRow['total_doctors'];
?>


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
               <div class="row">
   <div class="col-md-6 col-sm-6 col-6">
      <div class="full counter_section margin_bottom_30">
         <div class="couter_icon">
            <div> 
               <i class="fa fa-user-md yellow_color"></i>
            </div>
         </div>
         <div class="counter_no">
            <div>
               <p class="total_no"><?php echo $totalDoctors; ?></p>
               <p class="head_couter">Total Doctors</p>
            </div>
         </div>
      </div>
   </div>
   <div class="col-md-6 col-sm-6 col-6">
      <div class="full counter_section margin_bottom_30">
         <div class="couter_icon">
            <div> 
               <i class="fa fa-users blue1_color"></i>
            </div>
         </div>
         <div class="counter_no">
            <div>
               <p class="total_no"><?php echo $totalPatients; ?></p>
               <p class="head_couter">Total Patients</p>
            </div>
         </div>
      </div>
   </div>
</div>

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
      <!-- wow animatiodtrap-select.js"></script>
     <script>
  console.log("Page Loaded");
  console.log("Sidebar Loaded");
  console.log("Navbar Loaded");
  console.log("Login Loaded");
  console.log("Footer Loaded");
</script> owl carousel -->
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