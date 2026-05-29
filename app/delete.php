<?php
require_once "db.php";

if (!isset($_GET["id"])) {
    die("Broneeringu ID puudub.");
}

$id = $_GET["id"];

$stmt = $pdo->prepare("DELETE FROM booking WHERE id = :id");
$stmt->execute([
    ":id" => $id
]);

header("Location: index.php");
exit;