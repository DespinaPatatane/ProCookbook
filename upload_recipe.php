<?php include "config.php";
ini_set('display_errors', 1);
error_reporting(E_ALL);

$title = $_POST["title"] ?? "";
$desc = $_POST["description"] ?? "";
$price = $_POST["price"] ?? null;
$category_id = $_POST["category_id"] ?? "";
$ingredients = $_POST["ingredients"] ?? "";
$steps = $_POST["steps"] ?? "";
$time = $_POST["time"] ?? "";
$difficulty = $_POST["difficulty"] ?? "";
$user = $_SESSION["user_id"];

if (!$title || !$category_id || !$ingredients || !$steps) {
    die("Please fill all required fields!");
}

$image = time() . "_" . $_FILES["image"]["name"];
move_uploaded_file($_FILES["image"]["tmp_name"], "uploads/" . $image);

$stmt = $conn->prepare("
INSERT INTO recipes 
(user_id, title, description, image, price, category_id, ingredients, steps, time, difficulty)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");

$stmt->bind_param("isssdsssss", $user, $title, $desc, $image, $price, $category_id, $ingredients, $steps, $time, $difficulty);
$stmt->execute();

header("Location: dashboard.php?success=1");