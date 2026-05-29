<?php
require_once "../app/db.php";

$outputFile = __DIR__ . "/bookings_summary.csv";

$sql = "
    SELECT
        DATE_FORMAT(b.booking_date, '%Y-%m') AS month,
        c.name AS classroom,
        COUNT(b.id) AS booking_count,
        ROUND(SUM(TIMESTAMPDIFF(MINUTE, b.start_time, b.end_time)) / 60, 2) AS total_hours
    FROM booking b
    JOIN classroom c ON b.classroom_id = c.id
    GROUP BY DATE_FORMAT(b.booking_date, '%Y-%m'), c.name
    ORDER BY month, c.name
";

$stmt = $pdo->query($sql);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

$file = fopen($outputFile, "w");

fputcsv($file, ["month", "classroom", "booking_count", "total_hours"]);

foreach ($rows as $row) {
    fputcsv($file, [
        $row["month"],
        $row["classroom"],
        $row["booking_count"],
        $row["total_hours"]
    ]);
}

fclose($file);

echo "<pre>";
echo "CSV eksport loodud: export/bookings_summary.csv\n";
echo "</pre>";