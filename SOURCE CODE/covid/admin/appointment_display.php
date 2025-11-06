<?php include('./connection.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="utf-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <title>Appointment List</title>
   <link rel="stylesheet" href="css/bootstrap.min.css" />
   <link rel="stylesheet" href="style.css" />
   <link rel="stylesheet" href="css/responsive.css" />
   <link rel="stylesheet" href="css/colors.css" />
   <link rel="stylesheet" href="css/bootstrap-select.css" />
   <link rel="stylesheet" href="css/perfect-scrollbar.css" />
   <link rel="stylesheet" href="css/custom.css" />
</head>
<body class="dashboard dashboard_1">
   <div class="full_container">
      <div class="inner_container">
         <?php include("./sidebar.php"); ?>
         <div id="content">
            <?php include("./navbar.php"); ?>

            <div class="container-fluid">
               <div class="d-flex justify-content-between align-items-center mb-3">
                  <h4 class="mb-0">Appointment List</h4>
                  <a href="appointment_add.php" class="btn btn-success">+ Add Appointment</a>
               </div>
              


               <table class="table table-bordered">
                  <thead class="thead-dark">
                     <tr>
                        <th>#</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Type</th>
                        <th>Hospital</th>
                        <th>Status</th>
                        <th>Actions</th>
                     </tr>
                  </thead>
                  <tbody>
                     <?php
                     $sql = "SELECT appointment.*, hospital.h_name 
                             FROM appointment 
                             JOIN hospital ON appointment.h_id = hospital.h_id
                             ORDER BY appointment.appointment_date DESC";
                     $result = mysqli_query($conn, $sql);
                     $i = 1;

                     while ($row = mysqli_fetch_assoc($result)) {
                        // Format status display
                        $status = 'Pending';
                        if (isset($row['status'])) {
                           $status = ucfirst($row['status']);
                        }

                        echo "<tr>
                           <td>{$i}</td>
                           <td>{$row['full_name']}</td>
                           <td>{$row['email_address']}</td>
                           <td>{$row['phone_number']}</td>
                           <td>{$row['appointment_date']}</td>
                           <td>{$row['appointment_time']}</td>
                           <td>" . ucfirst($row['appointment_type']) . "</td>
                           <td>{$row['h_name']}</td>
                           <td>{$status}</td>
                           <td>";

                        // Action buttons based on appointment type
                        if ($row['appointment_type'] === 'test') {
                           echo "
                              <a href='test_clear.php?id={$row['appointment_id']}' class='btn btn-primary btn-sm'>Clear</a>
                              <a href='test_covid.php?id={$row['appointment_id']}' class='btn btn-danger btn-sm'>Covid</a>
                           ";
                        } elseif ($row['appointment_type'] === 'vaccine') {
                           echo "
                              <a href='vaccine_done.php?id={$row['appointment_id']}' class='btn btn-primary btn-sm'>Done</a>
                           ";
                        }

                        $i++;
                     }
         

                     ?>
                  </tbody>
               </table>
            </div>

            <?php include("./footer.php"); ?>
         </div>
      </div>
   </div>

   <!-- Scripts -->
   <script src="js/jquery.min.js"></script>
   <script src="js/popper.min.js"></script>
   <script src="js/bootstrap.min.js"></script>
   <script src="js/bootstrap-select.js"></script>
   <script src="js/perfect-scrollbar.min.js"></script>
   <script>
      var ps = new PerfectScrollbar('#sidebar');
   </script>
   <script src="js/custom.js"></script>
</body>
</html>