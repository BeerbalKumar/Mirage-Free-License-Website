<?php
require 'common/db.php'; // Ensure this connects to your PostgreSQL DB via PDO

header('Content-Type: application/json');

try {
    // Fetch all messages
    $query = "SELECT message FROM feedback";
    $stmt = $conn->prepare($query);
    $stmt->execute();

    $words = [];

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $text = strtolower($row['message'] ?? '');

        // Normalize spaces and remove non-alphabetic characters
        $text = preg_replace('/[^a-z\s]/', ' ', $text);
        $text = preg_replace('/\s+/', ' ', $text);

        $wordArray = explode(' ', trim($text));

        foreach ($wordArray as $word) {
            if (strlen($word) > 3) { // Exclude short/common words
                $words[$word] = ($words[$word] ?? 0) + 1;
            }
        }
    }

    // Sort by frequency (highest first)
    arsort($words);

    // Return top 20 words
    echo json_encode(array_slice($words, 0, 20, true));
} catch (PDOException $e) {
    echo json_encode([
        'error' => 'Database query failed',
        'details' => $e->getMessage()
    ]);
}
?>
