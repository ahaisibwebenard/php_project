<?php
// 1. Connect to database
include "db.php";

// 2. Get student_id from URL
if (isset($_GET['id'])) {
    $student_id = $_GET['id'];

    // 3. If form submitted, update student record
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $stmt = $conn->prepare("UPDATE students 
            SET name=?, dateOfBirth=?, gender=?, current_address=?, personal_email=?, emergency_contact=?, section=?, class=? 
            WHERE student_id=?");

        // Collect updated values from form
        $name = $_POST['name'];
        $dateOfBirth = $_POST['dateOfBirth'];
        $gender = $_POST['gender'];
        $current_address = $_POST['current_address'];
        $personal_email = $_POST['personal_email'];
        $emergency_contact = $_POST['emergency_contact'];
        $section = $_POST['section'];
        $class = $_POST['class'];

        // Bind parameters
        $stmt->bind_param("sssssssss", $name, $dateOfBirth, $gender, $current_address, $personal_email, $emergency_contact, $section, $class, $student_id);

        // Execute
        if ($stmt->execute()) {
            echo "✅ Student updated successfully! <a href='read.php'>Go Back</a>";
        } else {
            echo " Error: " . $stmt->error;
        }

        $stmt->close();
        $conn->close();
        exit;
    }

    // 4. Fetch current student data
    $stmt = $conn->prepare("SELECT * FROM students WHERE student_id=?");
    $stmt->bind_param("s", $student_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $student = $result->fetch_assoc();

    $stmt->close();
    $conn->close();

} else {
    die(" No student ID provided.");
}
?>

<!DOCTYPE html>
<html>
<head>
   <title>Update Student</title>
</head>
<body>
   <h2>Update Student Information</h2>
   <form method="POST">
      Name: <input type="text" name="name" value="<?= htmlspecialchars($student['name']); ?>" required><br><br>
      DOB: <input type="date" name="dateOfBirth" value="<?= htmlspecialchars($student['dateOfBirth']); ?>" required><br><br>
      Gender: <input type="text" name="gender" value="<?= htmlspecialchars($student['gender']); ?>" required><br><br>
      Address: <input type="text" name="current_address" value="<?= htmlspecialchars($student['current_address']); ?>" required><br><br>
      Email: <input type="email" name="personal_email" value="<?= htmlspecialchars($student['personal_email']); ?>" required><br><br>
      Emergency Contact: <input type="text" name="emergency_contact" value="<?= htmlspecialchars($student['emergency_contact']); ?>" required><br><br>
      Section: <input type="text" name="section" value="<?= htmlspecialchars($student['section']); ?>" required><br><br>
      Class: <input type="text" name="class" value="<?= htmlspecialchars($student['class']); ?>" required><br><br>
      <input type="submit" value="Update">
   </form>
</body>
</html>
