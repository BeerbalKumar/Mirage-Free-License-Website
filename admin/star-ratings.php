<?php
require 'common/db.php'; // Ensure this connects to your PostgreSQL DB via PDO

header('Content-Type: application/json');

try {
    // Generate the last 6 months dynamically
    $months = [];
    for ($i = 5; $i >= 0; $i--) {
        $months[date('Y-m', strtotime("-$i month"))] = date('F', strtotime("-$i month")); 
    }

    // PostgreSQL query for the last 6 months
    $query = "
        SELECT 
            TO_CHAR(submission_date, 'YYYY-MM') AS month,
            experience,
            COUNT(*) AS count
        FROM feedback
        WHERE submission_date >= (CURRENT_DATE - INTERVAL '6 months')
        GROUP BY month, experience
        ORDER BY month ASC, experience ASC
    ";

    $stmt = $conn->prepare($query);
    $stmt->execute();
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Initialize data with zeros for each month and rating
    $monthlyData = [];
    foreach ($months as $key => $name) {
        $monthlyData[$name] = [
            '1' => 0,
            '2' => 0,
            '3' => 0,
            '4' => 0,
            '5' => 0,
        ];
    }

    // Populate results
    foreach ($rows as $row) {
        if (isset($months[$row['month']])) {
            $monthName = $months[$row['month']];
            $experience = (string)$row['experience'];
            $monthlyData[$monthName][$experience] = (int)$row['count'];
        }
    }

    echo json_encode($monthlyData);
} catch (PDOException $e) {
    echo json_encode([
        'error' => 'Database query failed',
        'details' => $e->getMessage()
    ]);
}
?>
