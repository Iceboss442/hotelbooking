<?php
/**
 * Authentication helper functions.
 */
declare(strict_types=1);

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function is_logged_in(): bool
{
    return isset($_SESSION['user']);
}

function is_admin(): bool
{
    return is_logged_in() && !empty($_SESSION['user']['is_admin']);
}

function require_login(): void
{
    if (!is_logged_in()) {
        flash('info', 'Please sign in to continue.');
        $here = urlencode($_SERVER['REQUEST_URI'] ?? '/');
        redirect('/login.php?redirect=' . $here);
    }
}

function require_admin(): void
{
    if (!is_admin()) {
        http_response_code(403);
        echo 'Forbidden.';
        exit;
    }
}

function attempt_login(string $email, string $password): bool
{
    $stmt = db()->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password_hash'])) {
        return false;
    }
    // Refresh hash if using a legacy algorithm.
    if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
        $new = password_hash($password, PASSWORD_DEFAULT);
        db()->prepare('UPDATE users SET password_hash = :h WHERE id = :id')
            ->execute([':h' => $new, ':id' => $user['id']]);
        $user['password_hash'] = $new;
    }
    // Keep sensitive fields out of the session.
    unset($user['password_hash']);
    $_SESSION['user'] = $user;
    return true;
}

function register_user(string $firstName, string $lastName, string $email, string $password, ?string $phone = null): array
{
    $errors = [];
    if (!filter_var($email, FILTER_VALIDATE_EMAIL))      { $errors[] = 'Please enter a valid email address.'; }
    if (strlen($password) < 8)                            { $errors[] = 'Password must be at least 8 characters.'; }
    $stmt = db()->prepare('SELECT id FROM users WHERE email = :e');
    $stmt->execute([':e' => $email]);
    if ($stmt->fetch())                                  { $errors[] = 'An account with this email already exists.'; }

    if ($errors) { return ['ok' => false, 'errors' => $errors]; }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = db()->prepare('INSERT INTO users (first_name, last_name, email, password_hash, phone)
                           VALUES (:fn, :ln, :e, :phash, :p)');
    $stmt->execute([
        ':fn' => $firstName, ':ln' => $lastName, ':e' => $email,
        ':phash' => $hash, ':p' => $phone,
    ]);
    $id = (int) db()->lastInsertId();
    $_SESSION['user'] = [
        'id' => $id, 'first_name' => $firstName, 'last_name' => $lastName,
        'email' => $email, 'is_admin' => 0, 'phone' => $phone,
    ];
    return ['ok' => true];
}

function logout(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}
