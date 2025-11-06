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
      <title>Edit User</title>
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
            <!-- Sidebar -->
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
                   echo "No user ID provided!";
                   exit;
               }

               $user_id = $_GET['id'];

               // Handle form submission
               if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                   $user_id = $_POST['user_id']; // Assuming the user_id is passed through the form
                   $first_name = $_POST['first_name'];
                   $last_name = $_POST['last_name'];
                   $contact = $_POST['contact'];
                   $email = $_POST['email'];
                   $username = $_POST['user_name'];
                   
                   // Only hash the password if the user entered a new one
                   $password = $_POST['user_password']; // Get the new password
                   if (!empty($password)) {
                       $hashed_password = password_hash($password, PASSWORD_BCRYPT); // Hash it
                   } else {
                       // If the password is empty, retain the old password (no update)
                       $hashed_password = $_POST['old_password']; // Assuming the old password is stored in the form
                   }
                   
                   // Use prepared statements to avoid SQL injection
                   $stmt = $conn->prepare("UPDATE user_management SET first_name = ?, last_name = ?, contact = ?, email = ?, user_name = ?, user_password = ? WHERE user_id = ?");
                   $stmt->bind_param("ssssssi", $first_name, $last_name, $contact, $email, $username, $hashed_password, $user_id);

                   if ($stmt->execute()) {
                       echo "<script>alert('User updated successfully!'); window.location.href='user_display.php';</script>";
                   } else {
                       echo "<script>alert('Update failed.');</script>";
                   }

                   $stmt->close();
               }

               // Fetch existing data
               $query = "SELECT * FROM user_management WHERE user_id = '$user_id'";
               $data = mysqli_query($conn, $query);
               $user = mysqli_fetch_assoc($data);

               if (!$user) {
                   echo "User not found.";
                   exit;
               }
               ?>

               <form method="POST" action="">
                   <input type="hidden" name="user_id" value="<?php echo $user['user_id']; ?>">
                   <div class="mb-3">
                       <label for="first_name" class="form-label">First Name</label>
                       <input type="text" class="form-control" name="first_name" id="first_name" value="<?php echo $user['first_name']; ?>" required>
                   </div>
                   <div class="mb-3">
                       <label for="last_name" class="form-label">Last Name</label>
                       <input type="text" class="form-control" name="last_name" id="last_name" value="<?php echo $user['last_name']; ?>" required>
                   </div>
                   <div class="mb-3">
                       <label for="contact" class="form-label">Contact</label>
                       <input type="text" class="form-control" name="contact" id="contact" value="<?php echo $user['contact']; ?>" required>
                   </div>
                   <div class="mb-3">
                       <label for="email" class="form-label">Email</label>
                       <input type="email" class="form-control" name="email" id="email" value="<?php echo $user['email']; ?>" required>
                   </div>
                   <div class="mb-3">
                       <label for="user_name" class="form-label">User Name</label>
                       <input type="text" class="form-control" name="user_name" id="user_name" value="<?php echo $user['user_name']; ?>" required>
                   </div>
                   <div class="mb-3">
                       <label for="user_password" class="form-label">Password (Leave empty if not changing)</label>
                       <input type="password" class="form-control" name="user_password" id="user_password" placeholder="Leave empty if not changing">
                   </div>
                   <input type="hidden" name="old_password" value="<?php echo $user['user_password']; ?>">
                   <button type="submit" class="btn btn-primary">Update User</button>
                   <a href="user_display.php" class="btn btn-secondary">Cancel</a>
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
