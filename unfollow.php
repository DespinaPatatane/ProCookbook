<?php
include "config.php";

if (!isset($_SESSION["user_id"])) {
    die("Unauthorized");
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["user_id"])) {
    $follower = (int)$_SESSION["user_id"];
    $following = (int)$_POST["user_id"];

    if ($follower !== $following) {
        // Διαγραφή της σχέσης follow από τον πίνακα
        $stmt = $conn->prepare("DELETE FROM follows WHERE follower_id = ? AND following_id = ?");
        $stmt->bind_param("ii", $follower, $following);
        $stmt->execute();
        $stmt->close();
    }
}

// Επιστροφή στο προφίλ
header("Location: " . $_SERVER['HTTP_REFERER']);
exit();