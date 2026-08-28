<?php
require_once __DIR__.'/config/database.php';
require_once __DIR__.'/includes/functions.php';
if (!empty($_SESSION['user'])) redirect(BASE_URL.'/index.php');
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $stmt=$pdo->prepare("SELECT * FROM users WHERE username=? AND is_active=1 LIMIT 1");
    $stmt->execute([trim($_POST['username'] ?? '')]);
    $u=$stmt->fetch();
    if ($u && password_verify($_POST['password'] ?? '', $u['password'])) {
        login_user($u); audit($pdo,'Login','User',(int)$u['id'],$u['username']); redirect(BASE_URL.'/index.php');
    }
    $error='Invalid username or password.';
}
?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Amelie Prints Management System</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="<?=BASE_URL?>/assets/css/style.css" rel="stylesheet"></head>
<body class="d-flex align-items-center justify-content-center min-vh-100">
<div class="card p-4" style="width:390px"><h3 class="text-center text-brand mb-1">Amelie Prints</h3><p class="text-center text-muted">Management System</p>
<?php if($error): ?><div class="alert alert-danger"><?=$error?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>">
<div class="mb-3"><label>Username</label><input class="form-control" name="username" required autofocus></div>
<div class="mb-3"><label>Password</label><input class="form-control" type="password" name="password" required></div>
<button class="btn btn-brand w-100">Sign In</button></form>
</div></body></html>
