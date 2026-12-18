<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

function clean($data) {
    return htmlspecialchars(trim($data));
}

$name    = isset($_POST['name'])    ? clean($_POST['name'])    : '';
$email   = isset($_POST['email'])   ? clean($_POST['email'])   : '';
$phone   = isset($_POST['phone'])   ? clean($_POST['phone'])   : '';
$dob     = isset($_POST['dob'])     ? clean($_POST['dob'])     : '';
$gender  = isset($_POST['gender'])  ? clean($_POST['gender'])  : '';
$course  = isset($_POST['course'])  ? clean($_POST['course'])  : '';
$address = isset($_POST['address']) ? clean($_POST['address']) : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registration Details</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h2 class="success">Registration Successful!</h2>

    <table>
      <tr><th>Name</th><td><?php echo $name; ?></td></tr>
      <tr><th>Email</th><td><?php echo $email; ?></td></tr>
      <tr><th>Phone</th><td><?php echo $phone; ?></td></tr>
      <tr><th>Date of Birth</th><td><?php echo $dob; ?></td></tr>
      <tr><th>Gender</th><td><?php echo $gender; ?></td></tr>
      <tr><th>Course</th><td><?php echo $course; ?></td></tr>
      <tr><th>Address</th><td><?php echo nl2br($address); ?></td></tr>
    </table>

    <a href="index.php" class="btn">Go Back</a>
  </div>
</body>
</html>