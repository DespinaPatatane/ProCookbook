<?php include "config.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"] ?? "";
    $pass = $_POST["password"] ?? "";

    $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows > 0) {
        $user = $res->fetch_assoc();

        if (password_verify($pass, $user["password"])) {
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["username"] = $user["username"];
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Wrong password!";
        }
    } else {
        $error = "User not found!";
    }
    $stmt->close();
}
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">

<div class="container mt-5 p-4" style="background: rgba(0,0,0,0.3); border-radius: 15px; max-width: 400px;">
    <h3>Login</h3>
    <form method="POST">
        <label>Email</label>
        <input class="form-control mb-2" name="email" type="email" placeholder="Enter your email" required>

        <label>Password</label>
        <input class="form-control mb-2" name="password" type="password" placeholder="Enter your password" required>
        
        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" id="showPass" onclick="togglePassword()">
            <label class="form-check-label" for="showPass">Show Password</label>
        </div>

        <button class="btn btn-primary w-100">Login</button>
    </form>

    <?php if($error): ?>
    <div class="alert alert-danger mt-3">
        <?= $error ?>
    </div>
    <?php endif; ?>
    
    <p class="mt-3">
        Don't have an account? <a href="register.php">Sign up</a>
    </p>
</div>

<script>
function togglePassword() {
    let p = document.querySelector('input[name="password"]');
    p.type = p.type === "password" ? "text" : "password";
}
</script>