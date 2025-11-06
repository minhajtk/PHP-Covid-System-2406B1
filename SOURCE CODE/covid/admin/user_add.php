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
   </head>
   <body class="dashboard dashboard_1">
      <div class="full_container">
         <div class="inner_container">
            <!-- Sidebar  -->
            <?php include("./sidebar.php"); ?>
            <!-- end sidebar -->
            <!-- right content -->
            <div id="content">
               <!-- topbar -->
               <?php include("./navbar.php"); ?>
               <!-- end topbar -->
               <!-- dashboard inner -->
               
               <form method="POST" action="">
                  <div class="mb-3">
                     <label class="form-label">First Name</label>
                     <input type="text" name="first_name" class="form-control" required>
                  </div>
                  <div class="mb-3">
                     <label class="form-label">Last Name</label>
                     <input type="text" name="last_name" class="form-control" required>
                  </div>
                  <div class="mb-3">
                     <label class="form-label">Contact</label>
                     <input type="text" name="contact" class="form-control" required>
                  </div>
                  <div class="mb-3">
                     <label class="form-label">Email</label>
                     <input type="email" name="email" class="form-control" required>
                  </div>
                  <div class="mb-3">
                     <label class="form-label">Username</label>
                     <input type="text" name="user_name" class="form-control" required>
                  </div>
                  <div class="mb-3">
                     <label class="form-label">Password</label>
                     <input type="password" name="user_password" class="form-control" required>
                  </div>
                  
                  <button type="submit" class="btn btn-primary">Submit</button>
               </form>

               <?php
               // Include the database connection
               include('./connection.php');

               if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                   // Get form data
                   $first_name = $_POST['first_name'];
                   $last_name = $_POST['last_name'];
                   $contact = $_POST['contact'];
                   $email = $_POST['email'];
                   $username = $_POST['user_name'];
                   $password = $_POST['user_password']; // Get the password

                   // Check for empty fields
                   if (empty($first_name) || empty($last_name) || empty($contact) || empty($email) || empty($username) || empty($password)) {
                       echo "<div class='alert alert-warning'>Please fill in all fields.</div>";
                   } else {
                       // Hash the password before storing it
                       $hashed_password = password_hash($password, PASSWORD_BCRYPT);

                       // Prepare and bind SQL statement
                       $stmt = $conn->prepare("INSERT INTO user_management (first_name, last_name, contact, email, user_name, user_password) VALUES (?, ?, ?, ?, ?, ?)");
                       $stmt->bind_param("ssssss", $first_name, $last_name, $contact, $email, $username, $hashed_password);

                       if ($stmt->execute()) {
                           echo "<div class='alert alert-success'>User added successfully! Redirecting...</div>";
                           echo "<script>setTimeout(() => { window.location.href = 'user_display.php'; }, 1500);</script>";
                       } else {
                           echo "<div class='alert alert-danger'>Insert failed: " . $stmt->error . "</div>";
                       }

                       $stmt->close();
                   }
               }
               ?>

               <!-- footer -->
               <?php include("./footer.php"); ?>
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
