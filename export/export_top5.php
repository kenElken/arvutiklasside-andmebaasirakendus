<?php
require_once "../app/db.php";

$outputFile = __DIR__ . "/top5_classes.json";

$sql = "
    SELECT
        c.name AS classroom,
        c.location,
        COUNT(b.id) AS booking_count,
        ROUND(SUM(TIMESTAMPDIFF(MINUTE, b.start_time, b.end_time)) / 60, 2) AS total_hours
    FROM classroom c
    JOIN booking b ON c.id = b.classroom_id
    GROUP BY c.id, c.name, c.location
    ORDER BY total_hours DESC
    LIMIT 5
";

$stmt = $pdo->query($sql);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

file_put_contents(
    $outputFile,
    json_encode($rows, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
);

echo "<pre>";
echo "JSON eksport loodud: export/top5_classes.json\n";
echo "</pre>";