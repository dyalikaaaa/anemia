<?php
// pengaturan/index.php
require __DIR__ . '/../config/koneksi.php';
require __DIR__ . '/../includes/auth.php';
wajib_login();

$idUser = (int)$_SESSION['id_user'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'ubah_nama') {
        $namaBaru = trim($_POST['nama_lengkap'] ?? '');
        if ($namaBaru === '' || mb_strlen($namaBaru) > 100) {
            set_flash('error', 'Nama lengkap wajib diisi (maksimal 100 karakter).');
        } else {
            $pdo->prepare('UPDATE users SET nama_lengkap = ? WHERE id_user = ?')
                ->execute([$namaBaru, $idUser]);
            $_SESSION['nama'] = $namaBaru;
            set_flash('sukses', 'Nama akun berhasil diperbarui.');
        }
        header('Location: ' . base_url('pengaturan/index.php'));
        exit;
    }

    if ($aksi === 'ubah_sandi') {
        $sandiLama = $_POST['sandi_lama'] ?? '';
        $sandiBaru = $_POST['sandi_baru'] ?? '';
        $konfirmasi = $_POST['konfirmasi'] ?? '';

        $stmt = $pdo->prepare('SELECT password FROM users WHERE id_user = ?');
        $stmt->execute([$idUser]);
        $hashSekarang = (string)$stmt->fetchColumn();

        if (!password_verify($sandiLama, $hashSekarang)) {
            set_flash('error', 'Kata sandi lama tidak sesuai.');
        } elseif (strlen($sandiBaru) < 6) {
            set_flash('error', 'Kata sandi baru minimal 6 karakter.');
        } elseif ($sandiBaru !== $konfirmasi) {
            set_flash('error', 'Konfirmasi kata sandi baru tidak cocok.');
        } else {
            $hashBaru = password_hash($sandiBaru, PASSWORD_DEFAULT);
            $pdo->prepare('UPDATE users SET password = ? WHERE id_user = ?')
                ->execute([$hashBaru, $idUser]);
            set_flash('sukses', 'Kata sandi berhasil diperbarui.');
        }
        header('Location: ' . base_url('pengaturan/index.php'));
        exit;
    }
}

$stmtUser = $pdo->prepare('SELECT id_user, nama_lengkap, username, role, status_aktif, created_at FROM users WHERE id_user = ?');
$stmtUser->execute([$idUser]);
$user = $stmtUser->fetch();

$activeMenu   = 'pengaturan';
$pageTitle    = 'Pengaturan Akun';
$pageSubtitle = 'Kelola profil pengguna, kata sandi, dan sesi login Anda';

require __DIR__ . '/../includes/header.php';
?>

<div class="stack-lg">
  <!-- Kartu Profil & Aksi Akun -->
  <div class="card">
    <div class="card-header">
      <div>
        <h2 class="card-title">Profil Pengguna Aktif</h2>
        <p class="card-subtitle">Informasi akun yang sedang digunakan pada sesi ini</p>
      </div>
      <div class="table-actions">
        <?php if (is_admin()): ?>
          <a href="<?= e(base_url('pengaturan/pengguna.php')) ?>" class="btn btn-primary btn-sm">Kelola Akun Pengguna</a>
        <?php endif; ?>
        <a href="<?= e(base_url('logout.php')) ?>" class="btn btn-soft-danger btn-sm">Logout</a>
      </div>
    </div>

    <div class="detail-profile-grid">
      <div class="detail-item">
        <label>Nama Lengkap</label>
        <strong><?= e($user['nama_lengkap']) ?></strong>
      </div>
      <div class="detail-item">
        <label>Username</label>
        <strong><?= e($user['username']) ?></strong>
      </div>
      <div class="detail-item">
        <label>Peran (Role)</label>
        <strong><?= e(role_label($user['role'])) ?></strong>
      </div>
    </div>
  </div>

  <div class="two-col-grid">
    <!-- Form Ubah Nama -->
    <div class="card">
      <div class="card-header">
        <div>
          <h2 class="card-title">Ubah Nama Tampilan</h2>
          <p class="card-subtitle">Nama ditampilkan di bilah navigasi dan jejak input data</p>
        </div>
      </div>

      <form method="post" action="">
        <input type="hidden" name="aksi" value="ubah_nama">
        <div class="form-group">
          <label class="form-label" for="nama_lengkap">Nama Lengkap <span class="req">*</span></label>
          <input
            type="text"
            id="nama_lengkap"
            name="nama_lengkap"
            class="form-control"
            maxlength="100"
            value="<?= e($user['nama_lengkap']) ?>"
            required
          >
        </div>
        <div class="form-actions">
          <button type="submit" class="btn btn-primary">Simpan Nama</button>
        </div>
      </form>
    </div>

    <!-- Form Ubah Kata Sandi -->
    <div class="card">
      <div class="card-header">
        <div>
          <h2 class="card-title">Ubah Kata Sandi</h2>
          <p class="card-subtitle">Gunakan kata sandi minimal 6 karakter</p>
        </div>
      </div>

      <form method="post" action="">
        <input type="hidden" name="aksi" value="ubah_sandi">
        <div class="stack-lg" style="gap:12px;">
          <div class="form-group">
            <label class="form-label" for="sandi_lama">Kata Sandi Lama <span class="req">*</span></label>
            <input type="password" id="sandi_lama" name="sandi_lama" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label" for="sandi_baru">Kata Sandi Baru <span class="req">*</span></label>
            <input type="password" id="sandi_baru" name="sandi_baru" class="form-control" minlength="6" required>
          </div>
          <div class="form-group">
            <label class="form-label" for="konfirmasi">Konfirmasi Kata Sandi Baru <span class="req">*</span></label>
            <input type="password" id="konfirmasi" name="konfirmasi" class="form-control" minlength="6" required>
          </div>
        </div>
        <div class="form-actions">
          <button type="submit" class="btn btn-primary">Ubah Kata Sandi</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
