<?php
include "config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = (int)$_GET["id"];
$is_owner = ($_SESSION["user_id"] == $user_id);
$current_logged_in_user = (int)$_SESSION["user_id"];

// --- ΕΠΕΞΕΡΓΑΣΙΑ PROFILE (POST) ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && $is_owner) {
    $username = $_POST["username"];
    $bio = $_POST["bio"];
    $image = $_POST["current_image"];

    if (!empty($_FILES["profile_image"]["name"])) {
        $image = time() . "_" . $_FILES["profile_image"]["name"];
        move_uploaded_file($_FILES["profile_image"]["tmp_name"], "uploads/" . $image);
    }

    $stmt = $conn->prepare("UPDATE users SET username = ?, bio = ?, profile_image = ? WHERE id = ?");
    $stmt->bind_param("sssi", $username, $bio, $image, $user_id);
    $stmt->execute();
    header("Location: profile.php?id=" . $user_id);
    exit();
}

// --- ΣΤΑΤΙΣΤΙΚΑ ΚΑΙ ΔΕΔΟΜΕΝΑ ΧΡΗΣΤΗ ---
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
if (!$user) die("User not found.");
$stmt->close();

// 1. Μέτρηση των Followers αυτού του χρήστη
$stmt = $conn->prepare("SELECT COUNT(*) FROM follows WHERE following_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($followers_count);
$stmt->fetch();
$stmt->close();

// 2. Έλεγχος αν ο συνδεδεμένος χρήστης ακολουθεί ΉΔΗ αυτό το προφίλ
$is_following = false;
if (!$is_owner) {
    $stmt = $conn->prepare("SELECT 1 FROM follows WHERE follower_id = ? AND following_id = ?");
    $stmt->bind_param("ii", $current_logged_in_user, $user_id);
    $stmt->execute();
    if ($stmt->fetch()) {
        $is_following = true;
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile | ProCookbook</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/tsparticles@2.12.0/tsparticles.bundle.min.js"></script>
    <style>
        body { background: #f8f9fa; }
        #tsparticles { position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: -1; }
        .profile-card { background: rgba(255,255,255,0.95); border-radius: 25px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); border: none; }
        .avatar-lg { width: 180px; height: 180px; object-fit: cover; border: 5px solid #fff; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .counter-badge { font-size: 1.1rem; font-weight: 600; color: #495057; }
    </style>
</head>
<body>
<div id="tsparticles"></div>

<nav class="navbar navbar-expand-lg sticky-top bg-dark navbar-dark mb-5">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">👨‍🍳 ProCookbook</a>
        <a href="dashboard.php" class="btn btn-outline-light btn-sm">Back to Dashboard</a>
    </div>
</nav>

<div class="container d-flex justify-content-center">
    <div class="card profile-card p-5 text-center" style="max-width: 500px; width: 100%;">
        
        <!-- Πάνω μέρος: Εικόνα και Μετρητής Followers -->
        <div class="mb-4">
            <img src="uploads/<?= htmlspecialchars($user["profile_image"] ?? 'default.png') ?>" class="rounded-circle avatar-lg mb-3">
            
            <!-- Ο Μετρητής Followers (Εμφανίζεται σε όλους) -->
            <div class="counter-badge mb-2">
                <span class="text-primary fw-bold"><?= $followers_count ?></span> Followers
            </div>

            <?php if($is_owner): ?>
                <form method="POST" enctype="multipart/form-data" class="mt-2">
                    <input type="file" name="profile_image" class="form-control form-control-sm">
                    <input type="hidden" name="current_image" value="<?= htmlspecialchars($user["profile_image"] ?? '') ?>">
            <?php endif; ?>
        </div>

        <!-- Κάτω μέρος: Στοιχεία Χρήστη ή Φόρμα Επεξεργασίας -->
        <?php if($is_owner): ?>
                <input name="username" class="form-control form-control-lg mb-3 text-center fw-bold" value="<?= htmlspecialchars($user["username"]) ?>" required>
                <textarea name="bio" class="form-control mb-4" rows="3" placeholder="Tell us about yourself..."><?= htmlspecialchars($user["bio"] ?? "") ?></textarea>
                <button class="btn btn-primary btn-lg w-100 rounded-pill">Save Changes</button>
            </form>
        <?php else: ?>
            <h2 class="fw-bold text-primary mb-1"><?= htmlspecialchars($user["username"]) ?></h2>
            <p class="text-muted lead mb-4"><?= htmlspecialchars($user["bio"] ?? "No bio yet.") ?></p>
            
            <!-- Κουμπί Follow / Unfollow (Εμφανίζεται μόνο αν βλέπουμε προφίλ άλλου) -->
            <?php if($is_following): ?>
                <form action="unfollow.php" method="POST">
                    <input type="hidden" name="user_id" value="<?= $user_id ?>">
                    <button type="submit" class="btn btn-outline-danger btn-lg w-100 rounded-pill fw-bold">Unfollow</button>
                </form>
            <?php else: ?>
                <form action="follow.php" method="POST">
                    <input type="hidden" name="user_id" value="<?= $user_id ?>">
                    <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill fw-bold">Follow</button>
                </form>
            <?php endif; ?>
        <?php endif; ?>

    </div>
</div>

<script>
tsParticles.load("tsparticles", {
  particles: {
    number: { value: 50 },
    color: { value: "#ff5722" },
    opacity: { value: 0.2 },
    size: { value: 3 },
    move: { enable: true, speed: 0.5 }
  }
});
</script>
</body>
</html>