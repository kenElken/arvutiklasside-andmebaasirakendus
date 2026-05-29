<?php
require_once "db.php";

$error = "";

if (!isset($_GET["id"])) {
    die("Broneeringu ID puudub.");
}

$id = $_GET["id"];

$classrooms = $pdo->query("SELECT id, name FROM classroom ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
$users = $pdo->query("SELECT id, name, type FROM user_or_group ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
$lessonTypes = $pdo->query("SELECT id, name FROM lesson_type ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);

$stmt = $pdo->prepare("SELECT * FROM booking WHERE id = :id");
$stmt->execute([":id" => $id]);
$booking = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$booking) {
    die("Broneeringut ei leitud.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $classroom_id = $_POST["classroom_id"];
    $user_or_group_id = $_POST["user_or_group_id"];
    $lesson_type_id = $_POST["lesson_type_id"];
    $booking_date = $_POST["booking_date"];
    $start_time = $_POST["start_time"];
    $end_time = $_POST["end_time"];
    $participant_count = $_POST["participant_count"];
    $comment = $_POST["comment"];

    if ($end_time <= $start_time) {
        $error = "Lõppaeg peab olema hilisem kui algusaeg.";
    } elseif ($participant_count < 0) {
        $error = "Osalejate arv ei tohi olla negatiivne.";
    } else {
        $checkSql = "
            SELECT COUNT(*)
            FROM booking
            WHERE classroom_id = :classroom_id
            AND booking_date = :booking_date
            AND start_time < :end_time
            AND end_time > :start_time
            AND id != :id
        ";

        $checkStmt = $pdo->prepare($checkSql);
        $checkStmt->execute([
            ":classroom_id" => $classroom_id,
            ":booking_date" => $booking_date,
            ":start_time" => $start_time,
            ":end_time" => $end_time,
            ":id" => $id
        ]);

        $overlapCount = $checkStmt->fetchColumn();

        if ($overlapCount > 0) {
            $error = "See arvutiklass on valitud ajal juba broneeritud.";
        } else {
            $sql = "
                UPDATE booking
                SET
                    classroom_id = :classroom_id,
                    user_or_group_id = :user_or_group_id,
                    lesson_type_id = :lesson_type_id,
                    booking_date = :booking_date,
                    start_time = :start_time,
                    end_time = :end_time,
                    participant_count = :participant_count,
                    comment = :comment
                WHERE id = :id
            ";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ":classroom_id" => $classroom_id,
                ":user_or_group_id" => $user_or_group_id,
                ":lesson_type_id" => $lesson_type_id,
                ":booking_date" => $booking_date,
                ":start_time" => $start_time,
                ":end_time" => $end_time,
                ":participant_count" => $participant_count,
                ":comment" => $comment,
                ":id" => $id
            ]);

            header("Location: index.php");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="et">
<head>
    <meta charset="UTF-8">
    <title>Muuda broneeringut</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Muuda broneeringut</h1>

    <nav>
        <a href="index.php">Broneeringud</a>
        <a href="create.php">Lisa broneering</a>
        <a href="statistics.php">Statistika</a>
    </nav>

    <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post">
        <label>Arvutiklass</label>
        <select name="classroom_id" required>
            <?php foreach ($classrooms as $classroom): ?>
                <option value="<?= $classroom["id"] ?>" <?= $classroom["id"] == $booking["classroom_id"] ? "selected" : "" ?>>
                    <?= htmlspecialchars($classroom["name"]) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Õpetaja / grupp</label>
        <select name="user_or_group_id" required>
            <?php foreach ($users as $user): ?>
                <option value="<?= $user["id"] ?>" <?= $user["id"] == $booking["user_or_group_id"] ? "selected" : "" ?>>
                    <?= htmlspecialchars($user["name"]) ?> (<?= htmlspecialchars($user["type"]) ?>)
                </option>
            <?php endforeach; ?>
        </select>

        <label>Tunni tüüp</label>
        <select name="lesson_type_id" required>
            <?php foreach ($lessonTypes as $lessonType): ?>
                <option value="<?= $lessonType["id"] ?>" <?= $lessonType["id"] == $booking["lesson_type_id"] ? "selected" : "" ?>>
                    <?= htmlspecialchars($lessonType["name"]) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Kuupäev</label>
        <input type="date" name="booking_date" value="<?= htmlspecialchars($booking["booking_date"]) ?>" required>

        <label>Algusaeg</label>
        <input type="time" name="start_time" value="<?= htmlspecialchars(substr($booking["start_time"], 0, 5)) ?>" required>

        <label>Lõppaeg</label>
        <input type="time" name="end_time" value="<?= htmlspecialchars(substr($booking["end_time"], 0, 5)) ?>" required>

        <label>Osalejate arv</label>
        <input type="number" name="participant_count" min="0" value="<?= htmlspecialchars($booking["participant_count"]) ?>" required>

        <label>Kommentaar</label>
        <textarea name="comment"><?= htmlspecialchars($booking["comment"]) ?></textarea>

        <button type="submit">Salvesta muudatused</button>
    </form>
</div>

</body>
</html>