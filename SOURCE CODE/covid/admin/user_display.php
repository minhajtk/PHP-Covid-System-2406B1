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
      <title>User List - Admin Panel</title>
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
               <div class="container-fluid">
                  <div class="d-flex justify-content-between align-items-center mb-3">
                     <h4 class="mb-0">User List</h4>
                     <a href="user_add.php" class="btn btn-success">+ Add User</a>
                  </div>
                  <table class="table">
                     <thead>
                        <tr>
                           <th scope="col">#</th>
                           <th scope="col">First Name</th>
                           <th scope="col">Last Name</th>
                           <th scope="col">Contact</th>
                           <th scope="col">Email</th>
                           <th scope="col">Username</th>
                           <th scope="col">Actions</th>
                        </tr>
                     </thead>
                     <tbody>
                        <?php
                           include('./connection.php');
                           // Fetching users from the user_management table
                           $sql = "SELECT * FROM `user_management`";
                           $data = mysqli_query($conn, $sql);

                           while ($result = mysqli_fetch_assoc($data)) {
                              echo "
                                 <tr>
                                    <th scope='row'>{$result['user_id']}</th>
                                    <td>{$result['first_name']}</td>
                                    <td>{$result['last_name']}</td>
                                    <td>{$result['contact']}</td>
                                    <td>{$result['email']}</td>
                                    <td>{$result['user_name']}</td>
                                    <td>{$result['user_password']}</td>
                                    <td>
                                       <a href='user_edit.php?id={$result['user_id']}'><button type='button' class='btn btn-primary'>Edit</button></a>
                                       <a href='user_delete.php?id={$result['user_id']}'><button type='button' class='btn btn-danger'>Delete</button></a>
                                    </td>
                                 </tr>
                              ";
                           }
                        ?>
                     </tbody>
                  </table>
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
