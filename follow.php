<?php include "config.php";

if (!isset($_SESSION["user_id"])) {
    die("Unauthorized");
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["user_id"])) {
    $follower = (int)$_SESSION["user_id"];
    $following = (int)$_POST["user_id"];

    if ($follower !== $following) {
        $stmt = $conn->prepare("INSERT IGNORE INTO follows (follower_id, following_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $follower, $following);
        $stmt->execute();
        $stmt->close();
    }
}

header("Location: " . $_SERVER['HTTP_REFERER']);
exit();