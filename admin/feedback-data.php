<?php
require 'common/db.php'; // Include your PDO PostgreSQL connection

header('Content-Type: application/json');

try {
    // 1. Get the average rating (from the 'experience' column)
    $query_avg = "SELECT ROUND(AVG(experience), 1) AS average_rating FROM feedback";
    $stmt_avg = $conn->query($query_avg);
    $average_rating = $stmt_avg->fetch(PDO::FETCH_ASSOC)['average_rating'];

    // 2. Get the breakdown by stars (grouping by 'experience' column)
    $query_breakdown = "
        SELECT experience, COUNT(*) AS count 
        FROM feedback 
        GROUP BY experience 
        ORDER BY experience ASC
    ";
    $stmt_breakdown = $conn->query($query_breakdown);

    $breakdown = [];
    while ($row = $stmt_breakdown->fetch(PDO::FETCH_ASSOC)) {
        $breakdown[$row['experience']] = $row['count'];
    }

    // Fill missing star ratings with 0
    for ($i = 1; $i <= 5; $i++) {
        if (!isset($breakdown[$i])) {
            $breakdown[$i] = 0;
        }
    }

    // Return data as JSON
    echo json_encode([
        'averageRating' => $average_rating,
        'breakdown' => array_values($breakdown),
    ]);

} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>
