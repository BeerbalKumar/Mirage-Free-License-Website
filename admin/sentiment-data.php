<?php
require 'common/db.php'; // $conn should be a PDO connection

header('Content-Type: application/json');

try {
    // Query for positive and negative feedback
    $query = "
        SELECT 
            SUM(CASE WHEN experience >= 3 THEN 1 ELSE 0 END) AS positive_count,
            SUM(CASE WHEN experience < 3 THEN 1 ELSE 0 END) AS negative_count,
            COUNT(*) AS total_feedback
        FROM feedback
    ";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $data = $stmt->fetch(PDO::FETCH_ASSOC);

    // Calculate percentages
    $positive_percentage = $data['total_feedback'] > 0 
        ? round(($data['positive_count'] / $data['total_feedback']) * 100, 2) 
        : 0;
    $negative_percentage = $data['total_feedback'] > 0 
        ? round(($data['negative_count'] / $data['total_feedback']) * 100, 2) 
        : 0;

    // Return JSON
    echo json_encode([
        'positiveCount' => (int)$data['positive_count'],
        'negativeCount' => (int)$data['negative_count'],
        'positivePercentage' => $positive_percentage,
        'negativePercentage' => $negative_percentage
    ]);
} catch (PDOException $e) {
    echo json_encode([
        'error' => 'Database query failed',
        'details' => $e->getMessage()
    ]);
}
?>
