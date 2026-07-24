<?php
require __DIR__ . '/includes/auth.php';
require_login();

$file = $_GET['file'] ?? '';
$content = null;
$error = null;

if ($file !== '') {
    /*
     * =====================================================================
     * VULNERABILITY: LOCAL FILE INCLUSION / PATH TRAVERSAL
     * =====================================================================
     * User input is concatenated directly onto a base directory with no
     * basename()/realpath() containment check and no extension whitelist.
     * "../" sequences (or an absolute path) let an attacker escape the
     * logs/ directory entirely.
     *
     * Example payloads (URL: /log_viewer.php?file=...):
     *   ../../../../etc/passwd
     *   ..%2f..%2f..%2f..%2fetc%2fpasswd     (URL-encoded traversal)
     *   ../../../../etc/shadow
     *   ../includes/config.php                (leaks DB credentials)
     *   /etc/passwd                            (absolute path, no base dir)
     *   php://filter/convert.base64-encode/resource=../includes/config.php
     *       (if this were passed to include()/require() instead of
     *        file_get_contents(), php:// wrappers turn this into LFI
     *        that can leak source code or, with log poisoning, RCE)
     *
     * FIX: whitelist filenames against a known set (or store an ID -> path map server-side),
     * reject any input containing "/", "\", or "..",
     * and confirm realpath($fullPath) still starts with realpath($baseDir).
     * =====================================================================
     */
    $baseDir = __DIR__ . '/logs/';
    $path = $baseDir . $file;   // <-- intentionally unsanitized concatenation

    if (is_readable($path)) {
        $content = file_get_contents($path);
    } else {
        $error = "Could not read file: " . $file;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Log Viewer</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    </head>
    <body>
        <?php include __DIR__ . '/includes/nav.php'; ?>

        <div class="container">
            <div class="card mt-5">
                <div class="card-header">
                    <h1>Log Viewer</h1>
                    <p>Enter a log filename to view its contents (relative to the server logs directory).</p>
                </div>
                <div class="card-body">
                    <form action="log_viewer.php" method="GET">
                        <input type="text" name="file" value="<?= htmlspecialchars($file) ?>" placeholder="e.g. web-prod-01.log" required>
                        <button type="submit">View</button>
                    </form>
                </div>

                <div class="card-footer">
                    <p>Available demo logs:
                        <a href="log_viewer.php?file=web-prod-01.log">web-prod-01.log</a>,
                        <a href="log_viewer.php?file=web-prod-02.log">web-prod-02.log</a>,
                        <a href="log_viewer.php?file=db-primary.log">db-primary.log</a>
                    </p>

                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>

                    <?php if ($content !== null): ?>
                        <h2>Contents of <?= htmlspecialchars($file) ?></h2>
                        <pre><?= htmlspecialchars($content) ?></pre>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </body>
</html>
