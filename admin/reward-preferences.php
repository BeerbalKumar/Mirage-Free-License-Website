<?php
require 'common/db.php'; // $conn should be a PDO connection

header('Content-Type: application/json');

// Default counts
$data = [
    'ios' => 0,
    'android' => 0,
];

try {
    // Fetch device data
    $query = "SELECT reward, COUNT(*) AS count FROM feedback GROUP BY reward";
    $stmt = $conn->prepare($query);
    $stmt->execute();

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $rewardType = strtolower(trim($row['reward']));
        if (isset($data[$rewardType])) {
            $data[$rewardType] = (int)$row['count'];
        }
    }

    echo json_encode($data);
} catch (PDOException $e) {
    echo json_encode([
        'error' => 'Database query failed',
        'details' => $e->getMessage()
    ]);
}
?>
