<?php 
include('./connection.php');

$search = isset($_GET['search']) ? trim($_GET['search']) : '';

$sql = "SELECT appointment.*, hospital.h_name FROM appointment 
        JOIN hospital ON appointment.h_id = hospital.h_id";

$params = [];
$types = "";

if (!empty($search)) {
    $sql .= " WHERE 
        appointment.full_name LIKE ? OR 
        appointment.email_address LIKE ? OR 
        appointment.phone_number LIKE ? OR 
        hospital.h_name LIKE ?";
    $searchTerm = '%' . $search . '%';
    $params = [$searchTerm, $searchTerm, $searchTerm, $searchTerm];
    $types = "ssss";
}

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);  // remove ... if PHP < 5.6
}


$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <style>
        table {
            margin-top: 60px;
        }
        form {
            margin: 60px auto;
            max-width: 800px;
        }
        .form-control-mr-2 {
            width: 70%;
            display: inline-block;
            margin-right: 10px;
        }
    </style>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Covido</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="main-layout inner_page">

<!-- Header -->
<?php include("./navbar.php"); ?>

<!-- Search Form -->
<form method="GET" class="form-inline mb-3 text-center">
    <input type="text" name="search" class="form-control-mr-2 form-control" placeholder="Search by name, email, phone, or hospital" value="<?php echo htmlspecialchars($search); ?>">
    <button type="submit" class="btn btn-primary">Search</button>
</form>

<!-- Appointments Table -->
<div class="container">
    <table class="table table-striped table-bordered">
        <thead class="thead-dark">
        <tr>
            <th>#</th>
            <th>Full Name</th>
            <th>Email Address</th>
            <th>Phone Number</th>
            <th>Appointment Date</th>
            <th>Appointment Time</th>
            <th>Appointment Type</th>
            <th>Hospital</th>
            <th>Status</th>
        </tr>
        </thead>
        <tbody>
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "
                    <tr>
                        <th scope='row'>{$row['appointment_id']}</th>
                        <td>{$row['full_name']}</td>
                        <td>{$row['email_address']}</td>
                        <td>{$row['phone_number']}</td>
                        <td>{$row['appointment_date']}</td>
                        <td>{$row['appointment_time']}</td>
                        <td>{$row['appointment_type']}</td>
                        <td>{$row['h_name']}</td>
                        <td>{$row['status']}</td>
                    </tr>
                ";
            }
        } else {
            echo "<tr><td colspan='9' class='text-center'>No appointments found.</td></tr>";
        }
        ?>
        </tbody>
    </table>
</div>

<!-- Footer -->
<footer>
    <?php include("./footer.php"); ?>
</footer>

<!-- Scripts -->
<script src="js/jquery.min.js"></script>
<script src="js/bootstrap.bundle.min.js"></script>
<script src="js/custom.js"></script>
</body>
</html>
