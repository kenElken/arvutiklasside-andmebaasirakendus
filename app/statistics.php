<?php
require_once "db.php";

$sql = "
    SELECT 
        c.name AS classroom,
        c.location,
        COUNT(b.id) AS booking_count,
        ROUND(SUM(TIMESTAMPDIFF(MINUTE, b.start_time, b.end_time)) / 60, 2) AS total_hours
    FROM classroom c
    LEFT JOIN booking b ON c.id = b.classroom_id
    GROUP BY c.id, c.name, c.location
    ORDER BY total_hours DESC
";

$stmt = $pdo->query($sql);
$statistics = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="et">
<head>
    <meta charset="UTF-8">
    <title>Statistika</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Arvutiklasside kasutuse statistika</h1>

    <nav>
        <a href="index.php">Broneeringud</a>
        <a href="create.php">Lisa broneering</a>
        <a href="statistics.php">Statistika</a>
    </nav>

    <table>
        <thead>
            <tr>
                <th>Arvutiklass</th>
                <th>Asukoht</th>
                <th>Broneeringute arv</th>
                <th>Kasutus tundides</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($statistics as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row["classroom"]) ?></td>
                    <td><?= htmlspecialchars($row["location"]) ?></td>
                    <td><?= htmlspecialchars($row["booking_count"]) ?></td>
                    <td><?= htmlspecialchars($row["total_hours"] ?? 0) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>