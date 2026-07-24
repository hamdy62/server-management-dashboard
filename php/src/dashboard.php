<?php
require __DIR__ . '/includes/auth.php';
require_login();
require __DIR__ . '/includes/config.php';

$user = current_user();

// Safe: parameterized query (no user input here anyway).
$servers = $pdo->query('SELECT id, name, ip_address, description, status FROM servers ORDER BY name')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Dashboard</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    </head>
    <body>
        <?php include __DIR__ . '/includes/nav.php'; ?>

        <div class="container">
            <h1>Server Fleet</h1>
            <p>Logged in as <strong><?= htmlspecialchars($user['username']) ?></strong> (<?= htmlspecialchars($user['role']) ?>)</p>

            <table class="table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>IP Address</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($servers as $s): ?>
                    <tr>
                        <td><?= htmlspecialchars($s['name']) ?></td>
                        <td><?= htmlspecialchars($s['ip_address']) ?></td>
                        <td><?= htmlspecialchars($s['description']) ?></td>
                        <td><span><?= htmlspecialchars($s['status']) ?></span></td>
                        <td>
                            <a class="btn btn-info" href="network_tool.php?host=<?= urlencode($s['ip_address']) ?>">Ping</a>
                            <a class="btn btn-info" href="log_viewer.php?file=<?= urlencode($s['name'] . '.log') ?>">Logs</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>

            <div class="card mt-5">
                <h2>Quick Network Tool</h2>
                <p">Run a connectivity check against a host.</p>
                <form action="network_tool.php" method="GET">
                    <input type="text" name="host" placeholder="hostname or IP" required>
                    <button type="submit">Ping</button>
                </form>
                </div>

            <div class="card mt-5">
                <h2>Log Viewer</h2>
                <p>View a server log file.</p>
                <form action="log_viewer.php" method="GET">
                    <input type="text" name="file" placeholder="e.g. web-prod-01.log" required>
                    <button type="submit">View</button>
                </form>
            </div>
        </div>
    </body>
</html>
