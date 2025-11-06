<?php
include('./connection.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = $_POST['full_name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    if (empty($full_name) || empty($phone) || empty($email) || empty($message)) {
        echo "<div class='alert alert-warning'>Please fill in all fields.</div>";
    } else {
        $stmt = $conn->prepare("INSERT INTO feedback (full_name, phone, email, message) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $full_name, $phone, $email, $message);

        if ($stmt->execute()) {
            echo "<div class='alert alert-success'>Feedback submitted successfully!</div>";
        } else {
            echo "<div class='alert alert-danger'>Failed to submit feedback: " . $stmt->error . "</div>";
        }

        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="utf-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <title>Covido</title>
   <link rel="stylesheet" href="css/bootstrap.min.css">
   <link rel="stylesheet" href="css/style.css">
   <link rel="stylesheet" href="css/responsive.css">
</head>
<body class="main-layout inner_page">
   <div class="loader_bg"><div class="loader"><img src="images/loading.gif" alt="#"/></div></div>
   <?php include("./navbar.php"); ?>

   <div class="contact">
      <div class="container">
         <div class="row">
            <div class="col-md-12"><div class="titlepage text_align_left"><h2>Contact Us</h2></div></div>
         </div>
         <div class="row">
            <div class="col-md-6">
               <form id="request" class="main_form" method="post" action="">
                  <div class="row">
                     <div class="col-md-12">
                        <input class="contactus" placeholder="Full Name" type="text" name="full_name" required>
                     </div>
                     <div class="col-md-12">
                        <input class="contactus" placeholder="Phone" type="text" name="phone" required>
                     </div>
                     <div class="col-md-12">
                        <input class="contactus" placeholder="Email" type="email" name="email" required>
                     </div>
                     <div class="col-md-12">
                        <textarea class="textarea" placeholder="Message" name="message" required></textarea>
                     </div>
                     <div class="col-md-12">
                        <button type="submit" class="send_btn">Send Now</button>
                     </div>
                  </div>
               </form>
            </div>
            <div class="col-md-6">
               <div class="map-responsive">
                  <iframe src="https://www.google.com/maps/embed/v1/place?key=AIzaSyA0s1a7phLN0iaD6-UE7m4qP-z21pH0eSc&amp;q=Eiffel+Tower+Paris+France" width="600" height="540" frameborder="0" style="border:0; width: 100%;" allowfullscreen=""></iframe>
               </div>
            </div>
         </div>
      </div>
   </div>

   <?php include("./footer.php"); ?>

   <script src="js/jquery.min.js"></script>
   <script src="js/bootstrap.bundle.min.js"></script>
   <script src="js/custom.js"></script>
</body>
</html>
