<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Registration Form</title>
   <link rel="stylesheet" href="style.css">
</head>
<body>
   <div class="header">
      <h2> WELCOME TO BENARDO INTERNATIONAL SCHOOL</h2>
      <nav>
         <a href=""></a>
      </nav>
   </div>

   <div class="container">
      <!-- 1. Simple HTML form for entering student details -->
      <form method="POST" action="">
      <h2>STUDENT REGISTRATION FORM</h2>
      <input type="text" name="student_id" required placeholder="Student ID" required>
      <input type="text" name="name" required placeholder="Full Name" required>
      <input type="date" name="dateOfBirth" placeholder="Date Of Birth" required>
      <input type="text" name="gender" required placeholder="Gender" required>
      <input type="text" name="current_address" placeholder="Current address" required>
      <input type="email" name="personal_email" placeholder="Personal Email" required>
      <input type="text" name="emergency_contact" placeholder="Emergency Contact" required>
      <input type="text" name="section" placeholder="Day/Boarding" required>
      <input type="text" name="class" required placeholder="Class" required>
      <input type="password" name="password" placeholder="Password" required>
      <input type="submit" value="Register" id="btn">
   </form>
   </div>
</body>
</html>

<?php
// 2. Connect to the database
include "db.php";

// 3. Check if form has been submitted using POST method
if ($_SERVER["REQUEST_METHOD"] == "POST") {

   // 4. Prepare an SQL statement with placeholders (secure against SQL injection)
   $stmt = $conn->prepare("INSERT INTO students (student_id, name, dateOfBirth, gender, current_address, personal_email, emergency_contact, section, class, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
   $stmt->bind_param("ssssssssss", $student_id, $name,  $dateOfBirth, $gender, $current_address, $personal_email, $emergency_contact, $section , $class , $password);

   // 5. Collect data from the form
   $student_id = $_POST['student_id'];
   $name      = $_POST['name'];
   $dateOfBirth   = $_POST['dateOfBirth'];
   $gender = $_POST['gender'];
   $current_address = $_POST['current_address'];
   $personal_email   = $_POST['personal_email'];
   $emergency_contact     = $_POST['emergency_contact'];
   $section      = $_POST['section'];
   $class   = $_POST['class'];
   $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // hash password securely

   // 6. Execute the query
   if ($stmt->execute()) {
      echo "New student added successfully.";
   } else {
      echo "Error: " . $stmt->error;
   }

   // 7. Close the prepared statement and database connection
   $stmt->close();
   $conn->close();
}
?>
