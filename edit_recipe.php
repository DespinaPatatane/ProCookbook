<?php
include "config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$id = (int)$_GET["id"];
$stmt = $conn->prepare("SELECT * FROM recipes WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $id, $_SESSION["user_id"]);
$stmt->execute();
$recipe = $stmt->get_result()->fetch_assoc();

if (!$recipe) {
    header("Location: dashboard.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST["title"];
    $description = $_POST["description"];
    $ingredients = $_POST["ingredients"];
    $steps = $_POST["steps"];
    $image = $recipe["image"];

    if (!empty($_FILES["image"]["name"])) {
        $image = time() . "_" . $_FILES["image"]["name"];
        move_uploaded_file($_FILES["image"]["tmp_name"], "uploads/" . $image);
    }

    $stmt = $conn->prepare("UPDATE recipes SET title = ?, description = ?, ingredients = ?, steps = ?, image = ? WHERE id = ?");
    $stmt->bind_param("sssssi", $title, $description, $ingredients, $steps, $image, $id);
    $stmt->execute();
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Recipe | ProCookbook</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/tsparticles@2.12.0/tsparticles.bundle.min.js"></script>
    <style>
        .preview-img { cursor: pointer; transition: 0.3s; border-radius: 10px; }
        .preview-img:hover { opacity: 0.7; }
        #tsparticles { position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: -1; }
    </style>
</head>
<body>
<div id="tsparticles"></div>
<div class="container py-5">
    <div class="card shadow-lg p-4 mx-auto" style="max-width: 700px; background: rgba(255,255,255,0.95);">
        <h3 class="fw-bold text-center mb-4 text-primary">✨ Edit Your Masterpiece</h3>
        <form method="POST" enctype="multipart/form-data">
            <div class="text-center mb-3">
                <img src="uploads/<?= htmlspecialchars($recipe["image"]) ?>" 
                     id="imagePreview" 
                     class="img-fluid preview-img shadow-sm" 
                     style="height: 200px; width: 100%; object-fit: cover;" 
                     onclick="document.getElementById('imageInput').click()">
                <input type="file" id="imageInput" name="image" class="d-none" onchange="previewImage(event)">
                <p class="text-muted small mt-1">Click the image to replace it</p>
            </div>
            
            <div class="mb-3">
                <label class="form-label fw-bold">Title</label>
                <input class="form-control" name="title" value="<?= htmlspecialchars($recipe["title"]) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Description</label>
                <textarea class="form-control" name="description" rows="2"><?= htmlspecialchars($recipe["description"]) ?></textarea>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Ingredients</label>
                    <textarea class="form-control" name="ingredients" rows="5" required><?= htmlspecialchars($recipe["ingredients"]) ?></textarea>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Steps</label>
                    <textarea class="form-control" name="steps" rows="5" required><?= htmlspecialchars($recipe["steps"]) ?></textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary w-100 fw-bold">Update Recipe</button>
            <a href="dashboard.php" class="btn btn-outline-secondary w-100 mt-2">Cancel</a>
        </form>
    </div>
</div>

<script>
function previewImage(event) {
    let reader = new FileReader();
    reader.onload = function(){
        document.getElementById('imagePreview').src = reader.result;
    }
    reader.readAsDataURL(event.target.files[0]);
}

tsParticles.load("tsparticles", {
    particles: { number: { value: 30 }, color: { value: "#ff5722" }, opacity: { value: 0.3 }, move: { enable: true, speed: 0.5 } }
});
</script>
</body>
</html>