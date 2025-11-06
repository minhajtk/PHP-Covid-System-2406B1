<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Hospitals</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include("./navbar.php"); ?>
<div class="container mt-5">
  <div class="row">
    <?php
    include('./connection.php');

    $sql = "SELECT hospital.h_id, hospital.h_name, hospital.contact_num, city.city_name
            FROM hospital
            JOIN city ON hospital.city_id = city.city_id";
    $data = mysqli_query($conn, $sql);

    if (mysqli_num_rows($data) > 0) {
      while ($result = mysqli_fetch_assoc($data)) {
        $modalId = "modal" . $result['h_id'];
        echo "
        <div class='col-md-4 mb-4'>
          <div class='card'>
            <div class='card-body'>
              <h5 class='card-title'>{$result['h_name']}</h5>
              <p class='card-text'>City: {$result['city_name']}<br>Contact: {$result['contact_num']}</p>
              <button type='button' class='btn btn-primary' data-bs-toggle='modal' data-bs-target='#$modalId'>
                More Info
              </button>
            </div>
          </div>
        </div>

        <!-- Modal -->
        <div class='modal fade' id='$modalId' tabindex='-1' aria-labelledby='{$modalId}Label' aria-hidden='true'>
          <div class='modal-dialog'>
            <div class='modal-content'>
              <div class='modal-header'>
                <h5 class='modal-title' id='{$modalId}Label'>Hospital Details</h5>
                <button type='button' class='btn-close' data-bs-dismiss='modal' aria-label='Close'></button>
              </div>
              <div class='modal-body'>
                The <strong>{$result['h_name']}</strong> is located in <strong>{$result['city_name']}</strong>.<br>
                Contact Number: <strong>{$result['contact_num']}</strong>
              </div>
              <div class='modal-footer'>
                <button type='button' class='btn btn-secondary' data-bs-dismiss='modal'>Close</button>
              </div>
            </div>
          </div>
        </div>
        ";
      }
    } else {
      echo "<p>No hospitals found.</p>";
    }
    ?>
  </div>
</div>
<?php include("./footer.php"); ?>
<!-- Bootstrap JS + Popper -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>

</body>
</html>
