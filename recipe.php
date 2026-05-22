<?php 
include "config.php"; 

$id = (int)($_GET["id"] ?? 0);

$stmt = $conn->prepare("SELECT recipes.*, users.username, categories.name as category_name FROM recipes JOIN users ON recipes.user_id = users.id JOIN categories ON recipes.category_id = categories.id WHERE recipes.id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$r = $stmt->get_result()->fetch_assoc();

if (!$r) { die("Recipe not found!"); }

$likes_stmt = $conn->prepare("SELECT COUNT(*) as total FROM likes WHERE recipe_id = ?");
$likes_stmt->bind_param("i", $id);
$likes_stmt->execute();
$likes = $likes_stmt->get_result()->fetch_assoc()["total"];

$liked = false;
if (isset($_SESSION["user_id"])) {
    $liked_stmt = $conn->prepare("SELECT * FROM likes WHERE recipe_id = ? AND user_id = ?");
    $liked_stmt->bind_param("ii", $id, $_SESSION["user_id"]);
    $liked_stmt->execute();
    $liked = $liked_stmt->get_result()->num_rows > 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($r["title"]) ?> | ProCookbook</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/tsparticles@2.12.0/tsparticles.bundle.min.js"></script>
</head>
<body>
<div id="tsparticles" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: -1;"></div>

<nav class="navbar sticky-top navbar-expand-lg bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold fs-3" href="index.php">👨‍🍳 ProCookbook</a>
        <a href="index.php" class="btn btn-sm btn-outline-secondary">← Back to Kitchen</a>
    </div>
</nav>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card p-4 p-md-5 shadow-lg border-0 rounded-4">
                
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                    <span class="badge bg-secondary px-3 py-2"><?= htmlspecialchars($r["category_name"]) ?></span>
                    <small class="text-muted">By <strong><?= htmlspecialchars($r["username"]) ?></strong></small>
                </div>
                
                <h1 class="fw-bold text-primary display-5 mb-4"><?= htmlspecialchars($r["title"]) ?></h1>
                
                <img src="uploads/<?= htmlspecialchars($r["image"]) ?>" class="img-fluid rounded-4 w-100 object-fit-cover mb-4" style="max-height: 450px;">
                
                <div class="d-flex gap-3 mb-4 text-muted border-top border-bottom py-2">
                    <?php if(!empty($r["time"])): ?>
                        <div>⏱️ <strong>Time:</strong> <?= htmlspecialchars($r["time"]) ?></div>
                    <?php endif; ?>
                    <?php if(!empty($r["difficulty"])): ?>
                        <div>📊 <strong>Difficulty:</strong> <span class="badge bg-info text-dark"><?= htmlspecialchars($r["difficulty"]) ?></span></div>
                    <?php endif; ?>
                    <div>❤️ <span id="like-count"><?= $likes ?></span> Likes</div>
                </div>

                <div class="mb-4">
                    <button class="btn <?= $liked ? 'btn-danger' : 'btn-outline-danger' ?> px-4 shadow-sm" onclick="like(<?= $id ?>)">
                        ❤️ <?= $liked ? 'Liked' : 'Like' ?>
                    </button>
                </div>

                <?php if(!empty($r["description"])): ?>
                    <div class="mb-4 p-3 bg-light rounded-3 border-start border-primary border-4 fs-5 text-secondary italic">
                        "<?= nl2br(htmlspecialchars($r["description"])) ?>"
                    </div>
                <?php endif; ?>

                <div class="row g-4 my-2">
                    <div class="col-md-5">
                        <h4 class="fw-bold text-dark border-bottom pb-2 mb-3">Ingredients</h4>
                        <div class="p-3 bg-light rounded-3 border">
                            <p class="lh-lg mb-0"><?= nl2br(htmlspecialchars($r["ingredients"])) ?></p>
                        </div>
                    </div>
                    
                    <div class="col-md-7">
                        <h4 class="fw-bold text-dark border-bottom pb-2 mb-3">Preparation Steps</h4>
                        <div class="lh-lg fs-6">
                            <?= nl2br(htmlspecialchars($r["steps"])) ?>
                        </div>
                    </div>
                </div>

                <div class="mt-5">
                    <h4 class="fw-bold mb-4">Comments</h4>
                    
                    <?php if(isset($_SESSION["user_id"])): ?>
                        <form onsubmit="comment(event, <?= $id ?>)" class="mb-4 bg-light p-3 rounded-3 border">
                            <input type="hidden" name="recipe_id" value="<?= $id ?>">
                            <div class="mb-3">
                                <textarea class="form-control" name="comment_text" rows="3" placeholder="Share your experience or questions about this recipe..." required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary btn-sm px-3">Post Comment</button>
                        </form>
                    <?php else: ?>
                        <div class="alert alert-light border mb-4">
                            Please <a href="login.php" class="fw-bold">Login</a> to join the conversation.
                        </div>
                    <?php endif; ?>

                    <div id="comment-section" class="d-flex flex-column gap-3">
                        <?php
                        $com_stmt = $conn->prepare("SELECT comments.*, users.username FROM comments JOIN users ON comments.user_id = users.id WHERE recipe_id = ? ORDER BY id DESC");
                        $com_stmt->bind_param("i", $id);
                        $com_stmt->execute();
                        $c = $com_stmt->get_result();
                        
                        while($com = $c->fetch_assoc()): ?>
                            <div class="card bg-white p-3 rounded-3 shadow-sm border">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-dark"><strong><?= htmlspecialchars($com["username"]) ?></strong></span>
                                </div>
                                <div class="text-secondary" id="comment-text-<?= $com['id'] ?>"><?= htmlspecialchars($com["comment"]) ?></div>
                                
                                <?php if(isset($_SESSION["user_id"]) && $_SESSION["user_id"] == $com["user_id"]): ?>
                                    <div class="mt-2 d-flex gap-2">
                                        <button class="btn btn-sm btn-link text-primary p-0 text-decoration-none" onclick="editComment(<?= $com['id'] ?>)">Edit</button>
                                        <button class="btn btn-sm btn-link text-danger p-0 text-decoration-none" onclick="deleteComment(<?= $com['id'] ?>)">Delete</button>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
function like(id) {
    fetch("like.php", { method: "POST", body: "recipe_id=" + id, headers: {"Content-Type": "application/x-www-form-urlencoded"} })
    .then(() => location.reload());
}
function comment(e, id) {
    e.preventDefault();
    let data = new FormData(e.target);
    fetch("comment.php", { method: "POST", body: data })
    .then(() => location.reload());
}
function deleteComment(id) {
    if(confirm("Are you sure you want to delete this comment?")) {
        fetch("comment.php", { method: "POST", body: new URLSearchParams({action: 'delete', id: id}) })
        .then(() => location.reload());
    }
}
function editComment(id) {
    let newText = prompt("Edit comment:", document.getElementById('comment-text-' + id).innerText);
    if(newText) {
        fetch("comment.php", { method: "POST", body: new URLSearchParams({action: 'edit', id: id, new_text: newText}) })
        .then(() => location.reload());
    }
}
tsParticles.load("tsparticles", { particles: { number: { value: 30 }, color: { value: "#ff5722" }, move: { enable: true, speed: 0.5 } } });
</script>
</body>
</html>