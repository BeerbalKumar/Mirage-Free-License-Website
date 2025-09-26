<!-- <?php
// db.php: Database Configuration File
// $host = "ktjfdcebadre.mysql.db";
// $username = "ktjfdcebadre";
// $password = "Mirage2024";
// $dbname = "ktjfdcebadre";

// Establish Connection
// $conn = new mysqli($host, $username, $password, $dbname);

// Check Connection
// if ($conn->connect_error) {
//     die("Connection failed: " . $conn->connect_error);
// }
?> -->

<?php
// db.php for PostgreSQL connection (Scaleway)

// Connection parameters
$host = "195.154.72.109";
$port = "4853";
$dbname = "feedback";
$user = "mirage_admin";
$password = "mirageMusic2025!";

// If TLS/SSL is required
$sslmode = "require";
$sslrootcert = __DIR__ . "/rdb-mirage-core.pem"; // Adjust path if needed

try {
    $conn = new PDO(
        "pgsql:host=$host;port=$port;dbname=$dbname;sslmode=$sslmode;sslrootcert=$sslrootcert",
        $user,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
