<?php
/**
 * CLI seeder: creates demo users with proper bcrypt password hashes.
 *
 *   php database/seed_users.php
 *
 * Idempotent — runs after database/schema.sql.
 */
declare(strict_types=1);

require __DIR__ . '/../config/database.php';

$users = [
    ['Isabella', 'Marin',   'guest@demo.com',  'password',  '+1 555 0142', 0],
    ['Daniel',   'Okafor',  'daniel@demo.com', 'password',  '+44 20 7946', 0],
    ['Admin',    'Manager', 'admin@demo.com',  'admin123',  null,         1],
];

$pdo = db();
$existing = $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();

if ($existing > 0) {
    // Update passwords/hashes for the standard demo accounts.
    foreach ($users as $u) {
        $hash = password_hash($u[3], PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('UPDATE users SET first_name=:fn, last_name=:ln, password_hash=:h, phone=:p, is_admin=:a WHERE email=:e');
        $stmt->execute([
            ':fn' => $u[0], ':ln' => $u[1], ':h' => $hash, ':p' => $u[4], ':a' => $u[5], ':e' => $u[2],
        ]);
        if ($stmt->rowCount() === 0) {
            $pdo->prepare('INSERT INTO users (first_name,last_name,email,password_hash,phone,is_admin)
                           VALUES (:fn,:ln,:e,:h,:p,:a)')
                ->execute([':fn'=>$u[0],':ln'=>$u[1],':e'=>$u[2],':h'=>$hash,':p'=>$u[4],':a'=>$u[5]]);
        }
    }
    echo "Updated existing demo users with fresh password hashes.\n";
    return;
}

foreach ($users as $u) {
    $hash = password_hash($u[3], PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('INSERT INTO users (first_name,last_name,email,password_hash,phone,is_admin) VALUES (:fn,:ln,:e,:h,:p,:a)');
    $stmt->execute([':fn'=>$u[0],':ln'=>$u[1],':e'=>$u[2],':h'=>$hash,':p'=>$u[4],':a'=>$u[5]]);
    echo "Created user: {$u[2]} (" . ($u[5] ? 'admin' : 'guest') . ")\n";
}
echo "Done.\n";
