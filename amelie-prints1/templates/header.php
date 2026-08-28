<?php require_once __DIR__ . '/../includes/functions.php'; require_login(); ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($title ?? APP_NAME) ?> | <?= BUSINESS_NAME ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
<link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="d-flex" id="app">
<?php include __DIR__ . '/sidebar.php'; ?>
<div class="flex-grow-1">
<nav class="navbar navbar-expand-lg bg-white border-bottom px-3">
  <span class="navbar-brand fw-bold text-brand"><?= BUSINESS_NAME ?></span>
  <div class="ms-auto">
    <span class="me-3"><?= e(current_user()['full_name']) ?> (<?= e(current_user()['role']) ?>)</span>
    <a class="btn btn-outline-secondary btn-sm" href="<?= BASE_URL ?>/logout.php">Logout</a>
  </div>
</nav>
<main class="container-fluid p-4">
<?php foreach(get_flashes() as $f): ?>
<div class="alert alert-<?= e($f['type']) ?>"><?= e($f['message']) ?></div>
<?php endforeach; ?>
