<?php include "config.php";

if (!isset($_SESSION["user_id"])) {
    exit("Unauthorized");
}

$user = (int)$_SESSION["user_id"];
$recipe = (int)$_POST["recipe_id"];

$stmt = $conn->prepare("INSERT IGNORE INTO likes (user_id, recipe_id) VALUES (?, ?)");
$stmt->bind_param("ii", $user, $recipe);
$stmt->execute();
$stmt->close();

echo "ok";