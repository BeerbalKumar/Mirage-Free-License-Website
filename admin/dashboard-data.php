<?php
require 'common/db.php'; // Include your PDO PostgreSQL connection

header('Content-Type: application/json');

try {
    // 1. Trends in Ratings Over Time
    // PostgreSQL: use TO_CHAR for date formatting
    $query_ratings = "
        SELECT TO_CHAR(submission_date, 'YYYY-MM') AS month, 
               ROUND(AVG(experience)::numeric, 2) AS average_rating
        FROM feedback
        GROUP BY month
        ORDER BY month ASC;
    ";
    $stmt = $conn->query($query_ratings);
    $ratings_trend = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // 2. Number of Forms Completed Over Time
    $query_forms = "
        SELECT TO_CHAR(submission_date, 'YYYY-MM') AS month, COUNT(*) AS form_count
        FROM feedback
        GROUP BY month
        ORDER BY month ASC;
    ";
    $stmt = $conn->query($query_forms);
    $forms_trend = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // 3. Distribution of User Engagement
    // PostgreSQL: use SUM(CASE WHEN ...) instead of MySQL's IF()
    $query_engagement = "
        SELECT 
            SUM(CASE WHEN testing_team = 1 THEN 1 ELSE 0 END) AS test_team_count,
            SUM(CASE WHEN updates = 1 THEN 1 ELSE 0 END) AS updates_count
        FROM feedback;
    ";
    $stmt = $conn->query($query_engagement);
    $engagement_data = $stmt->fetch(PDO::FETCH_ASSOC);

    // 4. Recent Messages
    $query_messages = "
        SELECT id, experience, message, submission_date 
        FROM feedback 
        ORDER BY submission_date DESC 
        LIMIT 5;
    ";
    $stmt = $conn->query($query_messages);
    $recent_messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Combine all data
    $response = [
        'ratingsTrend' => $ratings_trend,
        'formsTrend' => $forms_trend,
        'engagement' => $engagement_data,
        'recentMessages' => $recent_messages
    ];

    echo json_encode($response);

} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>
