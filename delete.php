<?php
// 1. Connect to database
include "db.php";

// 2. Check if student_id is passed
if (isset($_GET['id'])) {
    $student_id = $_GET['id'];

    // 3. Prepare delete query
    $stmt = $conn->prepare("DELETE FROM students WHERE student_id=?");
    $stmt->bind_param("s", $student_id);

    // 4. Execute
    if ($stmt->execute()) {
        echo "✅ Student deleted successfully! <a href='read.php'>Go Back</a>";
    } else {
        echo " Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Error:No student ID provided.";
}
?>
