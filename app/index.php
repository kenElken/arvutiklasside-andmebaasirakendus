<?php
require_once "db.php";

$sql = "
    SELECT 
        b.id,
        c.name AS classroom,
        u.name AS user_or_group,
        lt.name AS lesson_type,
        b.booking_date,
        b.start_time,
        b.end_time,
        b.participant_count,
        b.comment
    FROM booking b
    JOIN classroom c ON b.classroom_id = c.id
    JOIN user_or_group u ON b.user_or_group_id = u.id
    JOIN lesson_type lt ON b.lesson_type_id = lt.id
    ORDER BY b.booking_date, b.start_time
";

$stmt = $pdo->query($sql);
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="et">
<head>
    <meta charset="UTF-8">
    <title>Arvutiklasside broneeringud</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Arvutiklasside broneeringud</h1>

    <nav>
        <a href="index.php">Broneeringud</a>
        <a href="create.php">Lisa broneering</a>
        <a href="statistics.php">Statistika</a>
    </nav>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Klass</th>
                <th>Õpetaja / grupp</th>
                <th>Tunni tüüp</th>
                <th>Kuupäev</th>
                <th>Algus</th>
                <th>Lõpp</th>
                <th>Osalejad</th>
                <th>Kommentaar</th>
                <th>Tegevused</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($bookings as $booking): ?>
                <tr>
                    <td><?= htmlspecialchars($booking["id"]) ?></td>
                    <td><?= htmlspecialchars($booking["classroom"]) ?></td>
                    <td><?= htmlspecialchars($booking["user_or_group"]) ?></td>
                    <td><?= htmlspecialchars($booking["lesson_type"]) ?></td>
                    <td><?= htmlspecialchars($booking["booking_date"]) ?></td>
                    <td><?= htmlspecialchars(substr($booking["start_time"], 0, 5)) ?></td>
                    <td><?= htmlspecialchars(substr($booking["end_time"], 0, 5)) ?></td>
                    <td><?= htmlspecialchars($booking["participant_count"]) ?></td>
                    <td><?= htmlspecialchars($booking["comment"]) ?></td>
                    <td>
                        <a href="edit.php?id=<?= $booking["id"] ?>">Muuda</a>
                        |
                        <a href="delete.php?id=<?= $booking["id"] ?>" onclick="return confirm('Kas oled kindel, et soovid broneeringu kustutada?')">Kustuta</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>