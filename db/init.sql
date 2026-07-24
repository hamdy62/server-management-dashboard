CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'operator'
);

-- password for both accounts is: admin123 / operator123 (bcrypt hashes below)
INSERT INTO users (username, password, role) VALUES
('admin', '$2y$10$rCd.Hq873DchxwgIGe4R2eCiBhOHwD4M4n5pk9AJriLjIh3yACDwG', 'admin'),
('operator', '$2y$10$DxRsHkyVulwUhC5Wy0Cf/.g1hNu4f5HlL0R3nOTcuIq5rJ1dRp1xy', 'operator');

CREATE TABLE IF NOT EXISTS servers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    ip_address VARCHAR(45) NOT NULL,
    description VARCHAR(255),
    status VARCHAR(20) DEFAULT 'unknown'
);

INSERT INTO servers (name, ip_address, description, status) VALUES
('web-prod-01', '10.0.0.11', 'Primary production web node', 'online'),
('web-prod-02', '10.0.0.12', 'Secondary production web node', 'online'),
('db-primary', '10.0.0.21', 'Primary MySQL cluster node', 'online'),
('cache-redis-01', '10.0.0.31', 'Redis cache node', 'degraded'),
('backup-node', '10.0.0.41', 'Nightly backup target', 'offline');
