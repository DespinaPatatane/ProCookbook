<?php include "config.php";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"] ?? "";
    $email = $_POST["email"] ?? "";
    $pass = $_POST["password"] ?? "";

    if (empty($username) || empty($email) || empty($pass)) {
        $error = "Please fill all fields!";
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $check = $stmt->get_result();

        if ($check->num_rows > 0) {
            $error = "Email already exists!";
        } else {
            $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $username, $email, $hashed_pass);
            
            if ($stmt->execute()) {
                $success = "Registration successful! You can login now.";
            } else {
                $error = "Error during registration.";
            }
        }
        $stmt->close();
    }
}
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">

<div class="container mt-5 p-4" style="background: rgba(0,0,0,0.3); border-radius: 15px; max-width: 400px;">
    <h3>Sign Up</h3>

    <form method="POST">
        <label>Username</label>
        <input class="form-control mb-2" name="username" placeholder="Enter username" required>

        <label>Email</label>
        <input class="form-control mb-2" name="email" type="email" placeholder="Enter email" required>

        <label>Password</label>
        <input class="form-control mb-2" name="password" type="password" placeholder="Enter password" required>
        
        <button class="btn btn-success w-100">Sign Up</button>
    </form>

    <?php if($error): ?>
        <div class="alert alert-danger mt-2"><?= $error ?></div>
    <?php endif; ?>

    <?php if($success): ?>
        <div class="alert alert-success mt-2"><?= $success ?></div>
    <?php endif; ?>

    <p class="mt-2">
        Already have an account? 
        <a href="login.php">Login</a>
    </p>
</div>