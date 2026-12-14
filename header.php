<?php
// includes/header.php
$pageTitle    = $pageTitle ?? 'Dashboard';
$pageSubtitle = $pageSubtitle ?? 'Sistem Informasi Data Darah & Riwayat Diagnosis Anemia';
$namaUser     = $_SESSION['nama'] ?? 'Pengguna';
$roleUser     = $_SESSION['role'] ?? 'tenaga_kesehatan';
$flashSukses  = take_flash('sukses');
$flashError   = take_flash('error');
$searchQuery  = $_GET['q'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?> - SIM ANEMIA</title>
  <link rel="stylesheet" href="<?= e(base_url('assets/css/style.css')) ?>">
</head>
<body class="app-body">
  <div class="app-shell">
    <?php require __DIR__ . '/sidebar.php'; ?>

    <div class="main-area">
      <header class="topbar">
        <div class="topbar-left">
          <button type="button" class="menu-toggle" id="sidebarToggle" aria-label="Buka menu navigasi">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
          </button>
          <div class="topbar-titles">
            <h1 class="page-title"><?= e($pageTitle) ?></h1>
            <p class="page-subtitle"><?= e($pageSubtitle) ?></p>
          </div>
        </div>

        <form class="topbar-search" action="<?= e(base_url('pasien/index.php')) ?>" method="get" role="search">
          <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
          </svg>
          <input type="text" name="q" value="<?= e($searchQuery) ?>" placeholder="Cari nama pasien atau no. RM..." aria-label="Cari pasien">
        </form>

        <div class="topbar-right">
          <div class="user-chip">
            <span class="user-avatar" aria-hidden="true"><?= e(inisial_nama($namaUser)) ?></span>
            <div class="user-meta">
              <span class="user-name"><?= e($namaUser) ?></span>
              <span class="user-role <?= $roleUser === 'admin' ? 'is-admin' : 'is-nakes' ?>"><?= e(role_label($roleUser)) ?></span>
            </div>
          </div>
          <a href="<?= e(base_url('logout.php')) ?>" class="btn btn-outline btn-sm btn-logout-top">Logout</a>
        </div>
      </header>

      <main class="content-wrap">
        <?php if ($flashSukses): ?>
          <div class="alert alert-success" role="status">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            <div>
              <?php foreach ($flashSukses as $msg): ?>
                <div><?= e($msg) ?></div>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>

        <?php if ($flashError): ?>
          <div class="alert alert-danger" role="alert">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <div>
              <?php foreach ($flashError as $msg): ?>
                <div><?= e($msg) ?></div>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>
