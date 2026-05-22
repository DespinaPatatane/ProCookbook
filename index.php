<?php 
include "config.php"; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Culinary Masterpiece | Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/tsparticles@2.12.0/tsparticles.bundle.min.js"></script>
</head>
<body>

<div id="tsparticles" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: -1;"></div>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold fs-3" href="index.php">👨‍🍳 ProCookbook</a>
        <div class="d-flex">
            <?php if(isset($_SESSION["user_id"])): ?>
                <a href="dashboard.php" class="btn btn-outline-light me-2">Dashboard</a>
                <a href="logout.php" class="btn btn-danger">Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-outline-light me-2">Login</a>
                <a href="register.php" class="btn btn-warning">Sign Up</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<div class="container my-5">
    <div class="row">
        <aside class="col-lg-3">
            <div class="card p-4 shadow-sm mb-4">
                <h5 class="fw-bold mb-3">Categories</h5>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item"><a href="index.php">All Recipes</a></li>
                    <?php
                    $cats = $conn->query("SELECT * FROM categories");
                    while ($c = $cats->fetch_assoc()): ?>
                        <li class="list-group-item"><a href="?cat_id=<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></a></li>
                    <?php endwhile; ?>
                </ul>
            </div>
        </aside>

        <main class="col-lg-9">
            <div class="row row-cols-1 row-cols-md-3 g-4">
                <?php
                $sql = "SELECT recipes.*, users.username, users.profile_image as chef_image, users.id as chef_id, categories.name as cat_name 
                        FROM recipes 
                        JOIN users ON recipes.user_id = users.id
                        JOIN categories ON recipes.category_id = categories.id";

                if(isset($_GET["search"])) {
                    $s = $conn->real_escape_string($_GET["search"]);
                    $sql .= " WHERE recipes.title LIKE '%$s%'";
                } elseif(isset($_GET["cat_id"])) {
                    $cat_id = (int)$_GET["cat_id"];
                    $sql .= " WHERE recipes.category_id = $cat_id";
                }
                $sql .= " ORDER BY recipes.id DESC";
                $res = $conn->query($sql);

                while ($r = $res->fetch_assoc()):
                    $stats = $conn->query("SELECT AVG(rating) as avg_r, COUNT(*) as count_r FROM ratings WHERE recipe_id=".$r["id"])->fetch_assoc();
                    $avg = round($stats['avg_r'] ?? 0, 1);
                    $count = $stats['count_r'] ?? 0;
                ?>
                <div class="col d-flex">
                    <div class="card h-100 shadow-sm w-100">
                        <img src="uploads/<?= htmlspecialchars($r["image"]) ?>" class="card-img-top" style="height:180px; object-fit:cover;">
                        <div class="card-body d-flex flex-column">
                            <span class="badge bg-warning text-dark mb-2 align-self-start"><?= htmlspecialchars($r["cat_name"]) ?></span>
                            <h5 class="fw-bold"><a href="recipe.php?id=<?= $r["id"] ?>" class="text-dark text-decoration-none"><?= htmlspecialchars($r["title"]) ?></a></h5>
                            
                            <a href="profile.php?id=<?= $r['chef_id'] ?>" class="d-flex align-items-center text-decoration-none mb-3">
                                <img src="uploads/<?= htmlspecialchars($r["chef_image"] ?? 'default.png') ?>" class="rounded-circle me-2" style="width:30px; height:30px; object-fit:cover;">
                                <span class="text-muted small">Chef: <?= htmlspecialchars($r["username"]) ?></span>
                            </a>
                            
                            <div class="mt-auto">
                                <div class="mb-2">
                                    <span class="fw-bold text-warning">★ <?= $avg ?>/5</span>
                                    <span class="text-muted small">(<?= $count ?> reviews)</span>
                                </div>
                                <?php if(isset($_SESSION["user_id"])): ?>
                                    <select class="form-select form-select-sm" onchange="rate(<?= $r['id'] ?>, this.value)">
                                        <option value="">Rate this</option>
                                        <option value="1">1 Star</option><option value="2">2 Stars</option>
                                        <option value="3">3 Stars</option><option value="4">4 Stars</option>
                                        <option value="5">5 Stars</option>
                                    </select>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </main>
    </div>
</div>

<script>
function rate(recipeId, rating) {
    fetch("rate.php", {
        method: "POST",
        body: new URLSearchParams({recipe_id: recipeId, rating: rating})
    }).then(() => location.reload());
}

tsParticles.load("tsparticles", {
  particles: {
    number: { value: 50 },
    color: { value: "#ff5722" },
    opacity: { value: 0.3 },
    size: { value: 3 },
    move: { enable: true, speed: 0.8 }
  }
});
</script>
</body>
</html>