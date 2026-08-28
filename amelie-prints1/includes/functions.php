<?php
require_once __DIR__ . '/auth.php';

function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): never {
    header('Location: ' . $url);
    exit;
}

function flash(string $type, string $message): void {
    $_SESSION['flash'][] = compact('type', 'message');
}

function get_flashes(): array {
    $items = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $items;
}

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}

function verify_csrf(): void {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(419);
        exit('Invalid CSRF token.');
    }
}

function money($amount): string {
    return 'KES ' . number_format((float)$amount, 2);
}

function next_number(PDO $pdo, string $table, string $column, string $prefix): string {
    $year = date('Y');
    $stmt = $pdo->prepare("SELECT MAX(CAST(SUBSTRING_INDEX($column, '-', -1) AS UNSIGNED))
                           AS n FROM $table WHERE $column LIKE ?");
    $stmt->execute([$prefix . '-' . $year . '-%']);
    $n = (int)($stmt->fetch()['n'] ?? 0) + 1;
    return sprintf('%s-%s-%04d', $prefix, $year, $n);
}

function audit(PDO $pdo, string $action, string $model, int $objectId, string $repr, array $changes=[]): void {
    $u = current_user();
    $stmt = $pdo->prepare("INSERT INTO audit_logs
        (user_id, action, model_name, object_id, object_repr, changes, ip_address)
        VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $u['id'] ?? null, $action, $model, $objectId, $repr,
        json_encode($changes), $_SERVER['REMOTE_ADDR'] ?? ''
    ]);
}

function upload_design(string $field): ?string {
    if (empty($_FILES[$field]['name'])) return null;
    $f = $_FILES[$field];
    if ($f['error'] !== UPLOAD_ERR_OK || $f['size'] > UPLOAD_MAX_SIZE) return null;
    $allowed = ['jpg','jpeg','png','pdf','ai','psd'];
    $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed, true)) return null;
    $name = bin2hex(random_bytes(12)) . '.' . $ext;
    $dir = UPLOAD_DIR . 'designs/';
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    if (!move_uploaded_file($f['tmp_name'], $dir . $name)) return null;
    return 'assets/uploads/designs/' . $name;
}
