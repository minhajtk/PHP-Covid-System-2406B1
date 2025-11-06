<?php
include('./connection.php');
include('./navbar.php');
include('./sidebar.php');

$successMsg = '';
$errorMsg = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $department = $_POST['department'];
    $h_id = $_POST['h_id'];

    // Validate fields
    if (empty($fullname) || empty($email) || empty($phone) || empty($date) || empty($time) || empty($department) || empty($h_id)) {
        $errorMsg = "Please fill in all required fields.";
    } else {
        // Use prepared statement to prevent SQL injection
        $sql = "INSERT INTO `appointment`(`full_name`, `email_address`, `phone_number`, `appointment_date`, `appointment_time`, `appointment_type`, `hospital`) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssssssi", $fullname, $email, $phone, $date, $time, $department, $h_id);
        
        if (mysqli_stmt_execute($stmt)) {
            $successMsg = "Appointment booked successfully!";
        
            // Send confirmation email
            $to = $email;
            $subject = "Appointment Confirmation";
            $body = "Dear $fullname,\n\nThank you for booking an appointment with us.\n\nAppointment Details:\nDate: $date\nTime: $time\nType: $department\n\nIf you have any questions, feel free to contact us.\n\nRegards,\nClinic Team";
            $headers = "From: aniqimran05@gmail.com"; // Replace with your clinic email
        
            if (mail($to, $subject, $body, $headers)) {
                $successMsg .= "<br>Confirmation email sent to $email.";
            } else {
                $errorMsg = "Appointment saved, but email could not be sent.";
            }
        
            // Redirect to display page
            header("Location: appointment_display.php");
            exit();
        } else {
            $errorMsg = "Error booking appointment: " . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
   <head>
    <style>
        .appointment-container {
      max-width: 700px;
      margin: 60px auto;
      padding: 64px;
      background: #1C1C1C;
      border-radius: 16px;
      box-shadow: 0 20px 20px rgba(0, 0, 0, 0.6);
      font-family: 'Mulish', sans-serif;
      color: white;
    }

    .appointment-container h2 {
      font-weight: 900;
      color: aliceblue;
      text-align: center;
      margin-bottom: 30px;
      font-size: 40px;
    }

    .form-group {
      margin-bottom: 20px;
    }

    .form-group label {
      font-weight: 700;
      margin-bottom: 6px;
      display: block;
    }

    .form-control {
      border-radius: 12px;
      padding: 12px;
      font-size: 15px;
      border: 1px solid #ccc;
      width: 100%;
      transition: border-color 0.3s ease;
    }

    .form-control:focus {
      border-color: black;
      box-shadow: 0 0 6px rgba(0, 123, 255, 0.2);
      outline: none;
    }

    .btn-appointment {
      background-color: aliceblue;
      border: none;
      padding: 14px;
      font-weight: bold;
      color: black;
      border-radius: 12px;
      width: 50%;
      margin-left: 135px;
      margin-top: 19px;
    }

    .btn-appointment:hover {
      background-color: #0056b3;
      color: white;
    }
    
    .alert {
        padding: 15px;
        margin-bottom: 20px;
        border: 1px solid transparent;
        border-radius: 4px;
    }
    
    .alert-success {
        color: #3c763d;
        background-color: #dff0d8;
        border-color: #d6e9c6;
    }
    
    .alert-danger {
        color: #a94442;
        background-color: #f2dede;
        border-color: #ebccd1;
    }
    </style>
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
            <!-- Sidebar -->
           <?php include("./sidebar.php"); ?>
            <!-- end sidebar -->
            <!-- right content -->
            <div id="content">
               <!-- topbar -->
               <?php include("./navbar.php"); ?>
               <!-- end topbar -->
               <!-- dashboard inner -->
               <form method="POST" action="">
                  <div class="appointment-container">
                     <h2>Book an Appointment</h2>
                     
                     <?php if (!empty($successMsg)): ?>
                        <div class="alert alert-success"><?php echo $successMsg; ?></div>
                     <?php endif; ?>
                     
                     <?php if (!empty($errorMsg)): ?>
                        <div class="alert alert-danger"><?php echo $errorMsg; ?></div>
                     <?php endif; ?>
                     
                     <div class="form-group">
                        <label for="fullname">Full Name</label>
                        <input type="text" name="fullname" id="fullname" class="form-control" placeholder="Your Full Name" required>
                     </div>
                     <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" name="email" id="email" class="form-control" placeholder="Your Email" required>
                     </div>
                     <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" name="phone" id="phone" class="form-control" placeholder="e.g. 09123456789" pattern="[0-9]{11}" required>
                     </div>
                     <div class="form-group">
                        <label for="date">Appointment Date</label>
                        <input type="date" name="date" id="date" class="form-control" required>
                     </div>
                     <div class="form-group">
                        <label for="time">Preferred Time</label>
                        <input type="time" name="time" id="time" class="form-control" required>
                     </div>
                     <div class="form-group">
                        <label for="department">Select Appointment Type</label>
                        <select name="department" id="department" class="form-control" required>
                           <option value="">Select appointment</option>
                           <option value="test">Test</option>
                           <option value="vaccine">Vaccination</option>
                        </select>
                     </div>
                     <div class="mb-3">
                        <label for="city" class="form-label">City</label>
                        <select name="h_id" class="form-control" id="city" required>
                           <?php
                           include('./connection.php');
                           $sql = "SELECT * FROM `hospital`";
                           $data1 = mysqli_query($conn, $sql);
                           while($result = mysqli_fetch_assoc($data1)){
                              echo "<option value='{$result['h_id']}'>{$result['h_name']}</option>";
                           }
                           ?>
                        </select>
                     </div>
                     <button type="submit" class="btn-appointment">Confirm Appointment</button>
                  </div>
               </form>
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
      <!-- custom js -->
      <script src="js/custom.js"></script>
   </body>
</html>