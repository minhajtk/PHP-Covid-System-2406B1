<!DOCTYPE html>
<html lang="en">
   <head>
      <!-- basic -->
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <!-- mobile metas -->
      <meta name="viewport" content="width=device-width, initial-scale=1">
      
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

$h_id = $_GET['id'];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $h_name = $_POST['h_name'];
    $city_id = $_POST['city_id'];
    $contact = $_POST['contact_num'];

    $updateQuery = "UPDATE `hospital` SET `h_name`='$h_name',`city_id`='$city_id',`contact_num`='$contact' WHERE h_id='$h_id'";
    $result = mysqli_query($conn, $updateQuery);

    if ($result) {
        echo "<script>alert('hospital updated successfully!'); window.location.href='doctor_display.php';</script>";
    } else {
        echo "<script>alert('Update failed.');</script>";
    }
}

// Fetch existing data
$query = "SELECT * FROM `hospital` WHERE h_id = '$h_id'";
$data = mysqli_query($conn, $query);
$city = mysqli_fetch_assoc($data);

if (!$city) {
    echo "City not found.";
    exit;
}
?>
               <form method="POST" action="">
            <div class="mb-3">
                <label class="form-label">Hospital Name</label>
                <input type="text" class="form-control" name="h_name" id="city_name" value="<?php echo "{$city['h_name']}"; ?>" required>
            </div>
            <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">city</label>
    <select name='city_id' class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
    <?php
            
            $sql = "SELECT * FROM `city`";
            $data1 = mysqli_query($conn,$sql);
            while($result = mysqli_fetch_assoc($data1)){
                $selected = ($result['city_id'] == $city['city_id']) ? "selected" : "";
                echo "<option value='{$result['city_id']}' $selected>{$result['city_name']}</option>";
            }
         ?>
</select>
  </div>
            <div class="mb-3">
                <label  class="form-label">contact</label>
                <input type="tel" class="form-control" name="contact_num" id="contact" value="<?php echo "{$city['contact_num']}"; ?>" required>
                </div>
            <button type="submit" class="btn btn-primary">Update Hospital Info</button>
            <a href="city_display.php" class="btn btn-secondary">Cancel</a>
        </form>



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