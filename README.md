# ServerCtl — Vulnerable Server Management Dashboard (Pentest Lab)

A deliberately vulnerable PHP + MySQL web app for practicing **OS command
injection**, **local file inclusion (LFI)**, and **path traversal**. Built
for training only.

> ⚠️ **This app is intentionally insecure.** Run it only in an isolated
> environment (local Docker, an internal VM, a lab network). Never deploy
> it to a public server, shared host, or any network you don't control.

## Stack

- PHP 8.2 + Apache
- MySQL 8.0, accessed via **PDO** with prepared statements
- Plain HTML/CSS/JS front end
- Docker Compose to wire it all together

## Getting started

```bash
docker compose up --build
```

Then open **http://localhost:8080**.

Demo accounts (seeded in `db/init.sql`):

| Username   | Password      | Role     |
|------------|---------------|----------|
| `admin`    | `admin123`    | admin    |
| `operator` | `operator123` | operator |

To tear down and wipe the DB volume: `docker compose down -v`

## Layout

```
docker-compose.yml
php/
  Dockerfile
  src/
    index.php          login page
    login.php          auth handler (PDO, prepared statements)
    dashboard.php       server list (PDO)
    network_tool.php    ** OS command injection **
    log_viewer.php       ** LFI / path traversal **
    includes/
      config.php        PDO connection
      auth.php          session helpers
      nav.php
    logs/               sample log files for the LFI target
db/
  init.sql               schema + seed data
```

## The vulnerabilities

### 1. OS Command Injection — `network_tool.php`

The `host` parameter is dropped straight into a shell string passed to
`shell_exec()`, with no `escapeshellarg()`, no whitelist, nothing:

```php
$cmd = "ping -c 4 " . $host;
$output = shell_exec($cmd . ' 2>&1');
```

**Try it** (after logging in):

```
/network_tool.php?host=127.0.0.1;id
/network_tool.php?host=127.0.0.1%20%26%26%20whoami
/network_tool.php?host=127.0.0.1|cat+/etc/passwd
/network_tool.php?host=$(id)
```

You should see command output (e.g. `uid=... gid=...`) appended below the
ping results.

**Root cause:** untrusted input reaches a shell interpreter unescaped.
**Fix:** use `escapeshellarg()`, validate against a strict IP/hostname
regex, or better — avoid the shell entirely (`proc_open()` with an argv
array, or a library that wraps `getaddrinfo`/ICMP directly).

### 2. LFI / Path Traversal — `log_viewer.php`

The `file` parameter is concatenated onto a base directory with no
containment check:

```php
$baseDir = __DIR__ . '/logs/';
$path = $baseDir . $file;
$content = file_get_contents($path);
```

**Try it:**

```
/log_viewer.php?file=../../../../etc/passwd
/log_viewer.php?file=../includes/config.php      (leaks DB credentials)
/log_viewer.php?file=../../../../etc/hostname
```

URL-encode the slashes if a WAF/proxy is in the way:
`..%2f..%2f..%2f..%2fetc%2fpasswd`.

**Root cause:** no `basename()`/`realpath()` containment, no filename
whitelist.
**Fix:** whitelist known filenames (or map an opaque ID to a path
server-side), reject input containing `/`, `\`, or `..`, and verify
`realpath($fullPath)` still starts with `realpath($baseDir)` before
reading.

*(Note: this endpoint uses `file_get_contents()`, so it reads/discloses
files. If it instead used `include()`/`require()` on user input, and PHP's
`allow_url_include` were enabled, this would escalate to remote code
execution via wrappers like `php://filter` or `data://`. Worth trying as
a follow-up exercise against a modified copy of this file.)*

### 3. (Bonus) Chaining the two bugs

`log_viewer.php` can read `includes/config.php`, which contains the DB
host/user/password passed in via environment variables — a nice example
of how an LFI can pivot into deeper access when secrets live in
readable files.

