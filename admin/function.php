<?php
include 'common/db.php'; // $conn should be a PDO connection

if (isset($_GET['delete_feedback_id'])) {
    $dlt_id = $_GET['delete_feedback_id'];

    // Prepare and execute the delete query safely
    $sql = "DELETE FROM feedback WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(':id', $dlt_id, PDO::PARAM_INT);

    if ($stmt->execute()) {
        echo "<script>alert('Successfully Deleted!'); location.href='feedback.php';</script>";
    } else {
        echo "<script>alert('Error deleting record.'); location.href='feedback.php';</script>";
    }
}
?>
