<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Online Registration Form</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h2>Online Registration Form</h2>
    <form id="regForm" action="submit.php" method="POST">

      <label>Full Name</label>
      <input type="text" name="name" id="name" placeholder="Enter your name">

      <label>Email</label>
      <input type="text" name="email" id="email" placeholder="Enter your email">

      <label>Phone</label>
      <input type="text" name="phone" id="phone" placeholder="10 digit number">

      <label>Date of Birth</label>
      <input type="date" name="dob" id="dob">

      <label>Gender</label>
      <div class="radio-group">
        <input type="radio" name="gender" value="Male"> Male
        <input type="radio" name="gender" value="Female"> Female
        <input type="radio" name="gender" value="Other"> Other
      </div>

      <label>Course</label>
      <select name="course" id="course">
        <option value="">-- Select Course --</option>
        <option value="BCA">BCA</option>
        <option value="BSc">BSc</option>
        <option value="BCom">BCom</option>
        <option value="BA">BA</option>
      </select>

      <label>Address</label>
      <textarea name="address" id="address" rows="3" placeholder="Enter your address"></textarea>

      <p id="error"></p>
      <button type="submit">Submit</button>
    </form>
  </div>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="script.js"></script>
</body>
</html>