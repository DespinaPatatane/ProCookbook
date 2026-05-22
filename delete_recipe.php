<?php include "config.php";

$id = $_GET["id"];

$conn->query("DELETE FROM recipes WHERE id=$id AND user_id=".$_SESSION["user_id"]);

header("Location: index.php");