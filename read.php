<?php
// 1. Connect to the database
include "db.php";

// 2. Prepare SQL query with the same fields as in create.php
$stmt = $conn->prepare("
    SELECT student_id, name, dateOfBirth, gender, current_address, personal_email, emergency_contact, section, class, password 
    FROM students
");

// 3. Execute query
$stmt->execute();

// 4. Get results
$result = $stmt->get_result();

// 5. Display records in a table
if ($result->num_rows > 0) {

   echo "<table border='1.5'>
         <tr>
            <th>Student ID</th>
            <th>Name</th>
            <th>Date of Birth</th>
            <th>Gender</th>
            <th>Address</th>
            <th>Email</th>
            <th>Emergency Contact</th>
            <th>Section</th>
            <th>Class</th>
            <th>Password</th>
            <th>Action</th>
         </tr>";

   while ($row = $result->fetch_assoc()) {
      echo "<tr>
              <td>".htmlspecialchars($row["student_id"])."</td>
              <td>".htmlspecialchars($row["name"])."</td>
              <td>".htmlspecialchars($row["dateOfBirth"])."</td>
              <td>".htmlspecialchars($row["gender"])."</td>
              <td>".htmlspecialchars($row["current_address"])."</td>
              <td>".htmlspecialchars($row["personal_email"])."</td>
              <td>".htmlspecialchars($row["emergency_contact"])."</td>
              <td>".htmlspecialchars($row["section"])."</td>
              <td>".htmlspecialchars($row["class"])."</td>
              <td>******</td> <!-- Mask password -->
              <td>
                 <a href='update.php?id=".urlencode($row["student_id"])."'>Edit</a> | 
                 <a href='delete.php?id=".urlencode($row["student_id"])."' onclick=\"return confirm('Are you sure you want to delete this student?');\">Delete</a>
              </td>
            </tr>";
   }

   echo "</table>";
} else {
   echo "0 results";
}

// 6. Close resources
$stmt->close();
$conn->close();
?>

