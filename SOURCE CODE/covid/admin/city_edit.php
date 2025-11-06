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
               
               <?php
include('./connection.php');

if (!isset($_GET['id'])) {
    echo "No city ID provided!";
    exit;
}

$city_id = $_GET['id'];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $city_name = $_POST['city_name'];
    $province = $_POST['province'];

    $updateQuery = "UPDATE city SET city_name='$city_name', province='$province' WHERE city_id='$city_id'";
    $result = mysqli_query($conn, $updateQuery);

    if ($result) {
        echo "<script>alert('City updated successfully!'); window.location.href='city_display.php';</script>";
    } else {
        echo "<script>alert('Update failed.');</script>";
    }
}

// Fetch existing data
$query = "SELECT * FROM city WHERE city_id = '$city_id'";
$data = mysqli_query($conn, $query);
$city = mysqli_fetch_assoc($data);

if (!$city) {
    echo "City not found.";
    exit;
}
?>
               <form method="POST" action="">
            <div class="mb-3">
                <label for="city_name" class="form-label">City Name</label>
                <input type="text" class="form-control" name="city_name" id="city_name" value="<?php echo "{$city['city_name']}"; ?>" required>
            </div>
            <div class="mb-3">
                <label for="province" class="form-label">Province</label>
                <input type="text" class="form-control" name="p_name" id="province" value="<?php echo "{$city['province']}"; ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Update City</button>
            <a href="city_display.php" class="btn btn-secondary">Cancel</a>
        </form>

<?php
include('./connection.php');

if($_SERVER['REQUEST_METHOD'] == "POST"){
$city_name = $_POST['city_name'];
$province_name = $_POST['p_name'];

$sql = "INSERT INTO `city`( `city_name`, `province`) VALUES ('$city_name','$province_name')";
$data = mysqli_query($conn,$sql);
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