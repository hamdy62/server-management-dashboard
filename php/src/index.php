<?php
session_start();
if (!empty($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}
$error = $_GET['error'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Login</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    </head>
    <body>
        <div class="container">
            <div class="card mt-5">
                <div class="card-header">
                    <h1>ServerCtl</h1>
                    <p>Server Management Dashboard</p>
                </div>

                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>

                    <form action="login.php" method="POST">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" autocomplete="username" required>

                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" autocomplete="current-password" required>

                        <button type="submit">Sign in</button>
                    </form>
                </div>

                <div class="card-footer">
                    Demo accounts: admin / admin123 OR operator / operator123
                </div>
            </div>
        </div>
    </body>
</html>
