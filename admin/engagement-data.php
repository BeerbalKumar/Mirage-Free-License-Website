<?php
require 'common/db.php'; // Include your PDO PostgreSQL connection

header('Content-Type: application/json');

try {
    // Fetch engagement data using PostgreSQL syntax
    $query = "
        SELECT 
            SUM(CASE WHEN testing_team = 1 THEN 1 ELSE 0 END) AS test_team_count,
            SUM(CASE WHEN updates = 1 THEN 1 ELSE 0 END) AS updates_count,
            COUNT(*) AS total_users
        FROM feedback;
    ";
    $stmt = $conn->query($query);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);

    // Calculate percentages
    $test_team_percentage = $data['total_users'] > 0 
        ? round(($data['test_team_count'] / $data['total_users']) * 100, 2) 
        : 0;
    $updates_percentage = $data['total_users'] > 0 
        ? round(($data['updates_count'] / $data['total_users']) * 100, 2) 
        : 0;

    echo json_encode([
        'testTeamPercentage' => $test_team_percentage,
        'updatesPercentage' => $updates_percentage,
    ]);

} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>
