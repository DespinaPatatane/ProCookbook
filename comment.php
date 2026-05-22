<?php
include "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION["user_id"])) {
    $action = $_POST['action'] ?? 'add';
    $user_id = $_SESSION["user_id"];

    if ($action == 'add') {
        $stmt = $conn->prepare("INSERT INTO comments (recipe_id, user_id, comment) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $_POST["recipe_id"], $user_id, $_POST["comment_text"]);
        $stmt->execute();
    } elseif ($action == 'delete') {
        $stmt = $conn->prepare("DELETE FROM comments WHERE id = ? AND user_id = ?");
        $stmt->bind_param("ii", $_POST["id"], $user_id);
        $stmt->execute();
    } elseif ($action == 'edit') {
        $stmt = $conn->prepare("UPDATE comments SET comment = ? WHERE id = ? AND user_id = ?");
        $stmt->bind_param("sii", $_POST["new_text"], $_POST["id"], $user_id);
        $stmt->execute();
    }
}
?>