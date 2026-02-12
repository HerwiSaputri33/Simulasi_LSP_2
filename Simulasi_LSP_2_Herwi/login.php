<?php
session_start();

$error = "";

if (isset($_POST['login'])) {
    $username = $_POST['username'] ?? "";
    $password = $_POST['password'] ?? "";

    // akun tetap
    if ($username === "lsp" && $password === "isfi") {
        $_SESSION['user'] = $username;
        header("Location: index.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<div class="container mt-5" style="max-width:400px;">
    <div class="card shadow">
        <div class="card-header bg-primary text-white text-center fw-bold">
            LOGIN
        </div>

        <div class="card-body">
            <form method="post">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control">

                <label class="form-label mt-2">Password</label>
                <input type="password" name="password" class="form-control">

                <?php if ($error): ?>
                    <div class="alert alert-danger mt-2"><?= $error ?></div>
                <?php endif; ?>

                <button name="login" class="btn btn-primary w-100 mt-3">
                </button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
