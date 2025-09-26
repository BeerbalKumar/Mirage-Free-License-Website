<?php
require 'common/db.php'; // Ensure this connects to your PostgreSQL DB via PDO

header('Content-Type: application/json');

try {
    // Query to fetch the total number of forms submitted
    $query = "SELECT COUNT(*) AS total_forms FROM feedback";
    $stmt = $conn->prepare($query);
    $stmt->execute();

    $data = $stmt->fetch(PDO::FETCH_ASSOC);

    echo json_encode([
        'totalForms' => isset($data['total_forms']) ? (int)$data['total_forms'] : 0
    ]);
} catch (PDOException $e) {
    echo json_encode([
        'error' => 'Database query failed',
        'details' => $e->getMessage()
    ]);
}
?>
