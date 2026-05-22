<?php
include "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION["user_id"])) {
    $recipe_id = (int)$_POST["recipe_id"];
    $rating = (int)$_POST["rating"];
    $user_id = $_SESSION["user_id"];

    // Update if exists, or insert new
    $conn->query("REPLACE INTO ratings (recipe_id, user_id, rating) VALUES ($recipe_id, $user_id, $rating)");
}
?>