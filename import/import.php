<?php
require_once "../app/db.php";

echo "<pre>";
echo "Impordi alustamine...\n";

$csvFile = __DIR__ . "/classes.csv";

if (($handle = fopen($csvFile, "r")) !== false) {
    fgetcsv($handle);

    while (($data = fgetcsv($handle)) !== false) {
        $name = $data[0];
        $location = $data[1];
        $computer_count = $data[2];

        $stmt = $pdo->prepare("
            INSERT INTO classroom (name, location, computer_count)
            VALUES (:name, :location, :computer_count)
            ON DUPLICATE KEY UPDATE
                location = VALUES(location),
                computer_count = VALUES(computer_count)
        ");

        $stmt->execute([
            ":name" => $name,
            ":location" => $location,
            ":computer_count" => $computer_count
        ]);
    }

    fclose($handle);
    echo "classes.csv imporditud.\n";
} else {
    echo "classes.csv faili ei leitud.\n";
}

$jsonFile = __DIR__ . "/teachers.json";
$jsonData = json_decode(file_get_contents($jsonFile), true);

foreach ($jsonData as $user) {
    $checkStmt = $pdo->prepare("
        SELECT id 
        FROM user_or_group 
        WHERE name = :name
        LIMIT 1
    ");
    $checkStmt->execute([
        ":name" => $user["name"]
    ]);

    $existingUserId = $checkStmt->fetchColumn();

    if ($existingUserId) {
        $stmt = $pdo->prepare("
            UPDATE user_or_group
            SET type = :type,
                email = :email
            WHERE id = :id
        ");

        $stmt->execute([
            ":type" => $user["type"],
            ":email" => $user["email"],
            ":id" => $existingUserId
        ]);

        echo "Kasutaja/grupp '{$user["name"]}' oli juba olemas, andmed uuendati.\n";
    } else {
        $stmt = $pdo->prepare("
            INSERT INTO user_or_group (name, type, email)
            VALUES (:name, :type, :email)
        ");

        $stmt->execute([
            ":name" => $user["name"],
            ":type" => $user["type"],
            ":email" => $user["email"]
        ]);

        echo "Kasutaja/grupp '{$user["name"]}' lisatud.\n";
    }
}

echo "teachers.json imporditud.\n";

$lessonTypes = [
    "Andmebaasid",
    "Programmeerimine",
    "Kontoritarkvara",
    "Kontrolltöö"
];

foreach ($lessonTypes as $typeName) {
    $stmt = $pdo->prepare("
        INSERT INTO lesson_type (name)
        VALUES (:name)
        ON DUPLICATE KEY UPDATE name = VALUES(name)
    ");
    $stmt->execute([
        ":name" => $typeName
    ]);
}

echo "lesson_type andmed kontrollitud.\n";

$xmlFile = __DIR__ . "/bookings.xml";
$xml = simplexml_load_file($xmlFile);

foreach ($xml->booking as $booking) {
    $classroomName = (string)$booking->classroom;
    $userName = (string)$booking->user_or_group;
    $lessonTypeName = (string)$booking->lesson_type;

    $stmt = $pdo->prepare("SELECT id FROM classroom WHERE name = :name LIMIT 1");
    $stmt->execute([
        ":name" => $classroomName
    ]);
    $classroomId = $stmt->fetchColumn();

    $stmt = $pdo->prepare("SELECT id FROM user_or_group WHERE name = :name LIMIT 1");
    $stmt->execute([
        ":name" => $userName
    ]);
    $userId = $stmt->fetchColumn();

    $stmt = $pdo->prepare("SELECT id FROM lesson_type WHERE name = :name LIMIT 1");
    $stmt->execute([
        ":name" => $lessonTypeName
    ]);
    $lessonTypeId = $stmt->fetchColumn();

    if (!$classroomId || !$userId || !$lessonTypeId) {
        echo "Broneering jäeti vahele, sest seost ei leitud: {$classroomName}, {$userName}, {$lessonTypeName}\n";
        continue;
    }

    $bookingDate = (string)$booking->booking_date;
    $startTime = (string)$booking->start_time;
    $endTime = (string)$booking->end_time;

    $checkStmt = $pdo->prepare("
        SELECT id
        FROM booking
        WHERE classroom_id = :classroom_id
        AND user_or_group_id = :user_or_group_id
        AND booking_date = :booking_date
        AND start_time = :start_time
        AND end_time = :end_time
        LIMIT 1
    ");

    $checkStmt->execute([
        ":classroom_id" => $classroomId,
        ":user_or_group_id" => $userId,
        ":booking_date" => $bookingDate,
        ":start_time" => $startTime,
        ":end_time" => $endTime
    ]);

    $existingBookingId = $checkStmt->fetchColumn();

    if ($existingBookingId) {
        $stmt = $pdo->prepare("
            UPDATE booking
            SET lesson_type_id = :lesson_type_id,
                participant_count = :participant_count,
                comment = :comment
            WHERE id = :id
        ");

        $stmt->execute([
            ":lesson_type_id" => $lessonTypeId,
            ":participant_count" => (int)$booking->participant_count,
            ":comment" => (string)$booking->comment,
            ":id" => $existingBookingId
        ]);

        echo "Broneering {$classroomName} {$bookingDate} {$startTime}-{$endTime} oli juba olemas, andmed uuendati.\n";
    } else {
        $stmt = $pdo->prepare("
            INSERT INTO booking (
                classroom_id,
                user_or_group_id,
                lesson_type_id,
                booking_date,
                start_time,
                end_time,
                participant_count,
                comment
            ) VALUES (
                :classroom_id,
                :user_or_group_id,
                :lesson_type_id,
                :booking_date,
                :start_time,
                :end_time,
                :participant_count,
                :comment
            )
        ");

        $stmt->execute([
            ":classroom_id" => $classroomId,
            ":user_or_group_id" => $userId,
            ":lesson_type_id" => $lessonTypeId,
            ":booking_date" => $bookingDate,
            ":start_time" => $startTime,
            ":end_time" => $endTime,
            ":participant_count" => (int)$booking->participant_count,
            ":comment" => (string)$booking->comment
        ]);

        echo "Broneering {$classroomName} {$bookingDate} {$startTime}-{$endTime} lisatud.\n";
    }
}

echo "bookings.xml imporditud.\n";
echo "Import lõpetatud.\n";
echo "</pre>";