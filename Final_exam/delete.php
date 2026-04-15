<?php
require "db.php";
session_start();

// $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($_SESSION['user_id'] == false || $_SESSION['user_id'] <= 0) {
    echo "Invalid Member ID.";
    exit();
}

$sql = "DELETE FROM final_exam_uploads WHERE photo_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$_SESSION['user_id']]);

header("Location: Uploadfiles.php");
?>