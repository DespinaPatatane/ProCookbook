<?php 
include "config.php"; 

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chef Dashboard | ProCookbook</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/tsparticles@2.12.0/tsparticles.bundle.min.js"></script>
</head>
<body>

<div id="tsparticles" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: -1;"></div>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold fs-3" href="index.php">👨‍🍳 ProCookbook</a>
        <div class="d-flex align-items-center">
            <span class="text-white me-3">
                Welcome, 
                <a href="profile.php?id=<?= $user_id ?>" class="text-warning text-decoration-none fw-bold" style="text-shadow: 0 0 5px rgba(0,0,0,0.5); transition: 0.3s;">
                    <?= htmlspecialchars($_SESSION["username"]) ?>
                </a>
            </span>
            <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container my-4">
    <div class="row">
        <aside class="col-lg-3">
            <div class="card p-3 shadow-sm mb-3">
                <h6 class="fw-bold mb-2">My Filters</h6>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item p-1"><a href="dashboard.php">All My Recipes</a></li>
                    <?php
                    $cats = $conn->query("SELECT * FROM categories");
                    while ($c = $cats->fetch_assoc()): ?>
                        <li class="list-group-item p-1"><a href="?cat_id=<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></a></li>
                    <?php endwhile; ?>
                </ul>
            </div>
            <form method="GET">
                <input class="form-control border-0 shadow-sm" name="search" placeholder="Search my recipes...">
            </form>
        </aside>

        <main class="col-lg-9">
            <div class="card p-3 shadow-sm mb-3">
                <h5 class="fw-bold mb-2">Create New Recipe</h5>
                <form action="upload_recipe.php" method="POST" enctype="multipart/form-data">
                    <div class="row g-2">
                        <div class="col-md-6"><input class="form-control form-control-sm" name="title" placeholder="Title" required></div>
                        <div class="col-md-6">
                            <select class="form-select form-select-sm" name="category_id" required>
                                <option value="">Category</option>
                                <?php 
                                $cats = $conn->query("SELECT * FROM categories");
                                while ($c = $cats->fetch_assoc()): ?>
                                    <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>
                    <textarea class="form-control form-control-sm my-2" name="description" placeholder="Description"></textarea>
                    <div class="row g-2">
                        <div class="col-md-6"><textarea class="form-control form-control-sm" name="ingredients" placeholder="Ingredients" required></textarea></div>
                        <div class="col-md-6"><textarea class="form-control form-control-sm" name="steps" placeholder="Steps" required></textarea></div>
                    </div>
                    <div class="row g-2 mt-1">
                        <div class="col-md-4"><input class="form-control form-control-sm" name="time" placeholder="Time"></div>
                        <div class="col-md-4">
                            <select class="form-select form-select-sm" name="difficulty">
                                <option value="">Difficulty</option>
                                <option>Easy</option><option>Medium</option><option>Hard</option>
                            </select>
                        </div>
                        <div class="col-md-4"><input type="file" class="form-control form-control-sm" name="image" required></div>
                    </div>
                    <button class="btn btn-sm w-100 mt-2">Publish Recipe</button>
                </form>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-2">
                <h5 class="fw-bold m-0">My Collection</h5>
            </div>

            <div class="row row-cols-1 row-cols-md-3 g-3">
                <?php
                $sql = "SELECT recipes.*, categories.name as category_name 
                        FROM recipes 
                        JOIN categories ON recipes.category_id = categories.id 
                        WHERE recipes.user_id = $user_id";
                
                if(isset($_GET["search"]) && !empty($_GET["search"])) {
                    $s = $conn->real_escape_string($_GET["search"]);
                    $sql .= " AND recipes.title LIKE '%$s%'";
                } elseif(isset($_GET["cat_id"])) {
                    $cid = (int)$_GET["cat_id"];
                    $sql .= " AND recipes.category_id = $cid";
                }
                $sql .= " ORDER BY recipes.id DESC";
                $res = $conn->query($sql);
                while ($r = $res->fetch_assoc()):
                ?>
                <div class="col d-flex">
                    <div class="card h-100 w-100 shadow-sm d-flex flex-column">
                        <img src="uploads/<?= htmlspecialchars($r["image"]) ?>" class="card-img-top" style="height:120px; object-fit:cover;">
                        <div class="card-body p-2 d-flex flex-column">
                            <h6 class="fw-bold mb-1"><a href="recipe.php?id=<?= $r["id"] ?>" class="text-dark"><?= htmlspecialchars($r["title"]) ?></a></h6>
                            <p class="text-muted small mb-1"><?= htmlspecialchars($r["category_name"]) ?></p>
                            <div class="mt-auto d-flex gap-1">
                                <a href="edit_recipe.php?id=<?= $r['id'] ?>" class="btn btn-sm flex-fill py-0">Edit</a>
                                <a href="delete_recipe.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-danger flex-fill py-0" onclick="return confirm('Delete this?')">Delete</a>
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
tsParticles.load("tsparticles", {
  particles: {
    number: { value: 40 },
    color: { value: "#ff5722" },
    opacity: { value: 0.3 },
    size: { value: 2 },
    move: { enable: true, speed: 0.8 }
  }
});
</script>
</body>
</html>